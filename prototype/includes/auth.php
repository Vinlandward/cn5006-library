<?php
/**
 * auth.php
 * Το auth.php είναι υπεύθυνο για τους ελέγχους της ιστοσελίδας.
 * Χρησιμοποιείται με require_once στην αρχή κάθε προστατευμένης σελίδας.
 */

// Το cookie του session: httponly = δεν το διαβάζει η JavaScript, samesite = δεν στέλνεται από ξένα sites
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);

// Ξεκινάμε το session
session_start();

// Οι ρόλοι, όπως είναι στον πίνακα roles της βάσης
const ROLE_MEMBER = 1;
const ROLE_LIBRARIAN = 2;

/**
 * Ελέγχει αν ο χρήστης έχει συνδεθεί.
 * Αν δεν υπάρχει user_id στο session, τον στέλνει στη σελίδα σύνδεσης.
 */
function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit; // σταματάει τη σελίδα, για να μη σταλεί τίποτα στον επισκέπτη
    }
}

/**
 * Ελέγχει αν ο συνδεδεμένος χρήστης έχει τα δικαιώματα που ζητάει η σελίδα
 * (βιβλιοθηκονόμου ή μέλους). Αν όχι, δείχνει «Forbidden Action» και σταματά τη σελίδα.
 *
 * @param int $roleId ο ρόλος που επιτρέπεται (ROLE_MEMBER ή ROLE_LIBRARIAN)
 */
function require_role(int $roleId): void
{
    require_login();

    if ($_SESSION['role_id'] !== $roleId) {
        http_response_code(403); // 403 = Forbidden
        echo '<!DOCTYPE html><html lang="el"><head><meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
            . '<title>Forbidden Action</title><link rel="stylesheet" href="styles.css"></head>'
            . '<body><main><h1 class="error">Forbidden Action</h1>'
            . '<p>Δεν έχεις δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>'
            . '<p><a href="dashboard.php">Επιστροφή στο dashboard</a></p>'
            . '</main></body></html>';
        exit;
    }
}

/**
 * Δίνει το CSRF token του session (το φτιάχνει την πρώτη φορά).
 * Μπαίνει σε κρυφό πεδίο σε κάθε φόρμα, ώστε να δέχομαι φόρμες μόνο από τις δικές μας σελίδες.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Ελέγχει ότι η φόρμα έστειλε το σωστό CSRF token.
 * Αν λείπει ή είναι λάθος, απαντά 400 και σταματά τη σελίδα.
 */
function csrf_check(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(400); // 400 = Bad Request
        echo '<!DOCTYPE html><html lang="el"><head><meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
            . '<title>Bad Request</title><link rel="stylesheet" href="styles.css"></head>'
            . '<body><main><h1 class="error">Bad Request</h1>'
            . '<p>Η φόρμα δεν είναι έγκυρη. Άνοιξε ξανά τη σελίδα και δοκίμασε πάλι.</p>'
            . '<p><a href="index.php">Επιστροφή στην αρχική</a></p>'
            . '</main></body></html>';
        exit;
    }
}
