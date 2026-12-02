<?php
/**
 * auth.php
 * Ο «φύλακας» της εφαρμογής: ξεκινάει το session και έχει τις συναρτήσεις
 * που ελέγχουν αν ο χρήστης έχει συνδεθεί.
 * Μπαίνει με require_once στην αρχή κάθε προστατευμένης σελίδας.
 */

// Ξεκινάμε το session μόνο αν δεν έχει ξεκινήσει ήδη
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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