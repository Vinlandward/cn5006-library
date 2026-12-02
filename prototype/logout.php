<?php
/**
 * logout.php
 * Αποσύνδεση: αδειάζει και καταστρέφει το session
 * και γυρίζει τον χρήστη στη δημόσια σελίδα.
 */

require_once __DIR__ . '/includes/auth.php';

// Σβήνει όλες τις μεταβλητές του session (user_id, username, role_id)
session_unset();

// Καταστρέφει το ίδιο το session στον server
session_destroy();

// Επιστροφή στη δημόσια σελίδα, όπως ζητάει η εκφώνηση
header('Location: index.php');
exit;