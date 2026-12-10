<?php
/**
 * logout.php
 * Το logout.php είναι αρμόδιο για τη σωστή αποσύνδεση: καταστρέφει το session
 * και γυρίζει τον χρήστη στην αρχική σελίδα.
 */

// Φωνάζω το bootstrap.php, ώστε να ανοίξει το session και μετά να μπορώ να το καταστρέψω
require_once __DIR__ . '/includes/bootstrap.php';

// Η αποσύνδεση: αδειάζει το session, λήγει το cookie και καταστρέφει το session
Auth::logout();

// Στέλνω τον χρήστη πίσω στην αρχική σελίδα και σταματάω το αρχείο με το exit
header('Location: index.php');
exit;