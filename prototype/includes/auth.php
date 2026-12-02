<?php
/**
 * auth.php
 * Ο «φύλακας» της εφαρμογής: ξεκινάει το session και έχει τις συναρτήσεις
 * που ελέγχουν αν ο χρήστης έχει συνδεθεί.
 * Μπαίνει με require_once στην αρχή κάθε προστατευμένης σελίδας.
 */

// Ξεκινάμε το session (όπως στο auth.php του βίντεο 8.4)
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
 * Ελέγχει αν ο συνδεδεμένος χρήστης έχει τον ρόλο που χρειάζεται η σελίδα.
 * Αν όχι, δείχνει «Forbidden Action» και σταματάει τη σελίδα.
 *
 * @param int $roleId ο ρόλος που επιτρέπεται (ROLE_MEMBER ή ROLE_LIBRARIAN)
 */
function require_role(int $roleId): void
{
    // Πρώτα: έχει συνδεθεί;
    require_login();

    // Μετά: έχει τον σωστό ρόλο; (=== γιατί συγκρίνουμε ρόλους)
    if ($_SESSION['role_id'] !== $roleId) {
        http_response_code(403); // 403 = Forbidden
        echo '<!DOCTYPE html><html lang="el"><head><meta charset="UTF-8">'
            . '<title>Forbidden Action</title><link rel="stylesheet" href="styles.css"></head>'
            . '<body><main><h1 class="error">Forbidden Action</h1>'
            . '<p>Δεν έχεις δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>'
            . '<p><a href="dashboard.php">Επιστροφή στο dashboard</a></p>'
            . '</main></body></html>';
        exit;
    }
}
