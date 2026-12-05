<?php
/**
 * auth.php
 * Το auth.php είναι υπεύθυνο για τους ελέγχους της ιστοσελίδας.
 * Χρησιμοποιείται με require_once στην αρχή κάθε προστατευμένης σελίδας.
 */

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
