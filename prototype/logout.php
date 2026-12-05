<?php
/**
 * logout.php
 * Το logout.php είναι αρμόδιο για τη σωστή αποσύνδεση: καταστρέφει το session
 * και γυρίζει τον χρήστη στην αρχική σελίδα.
 */

// Χρησιμοποιώντας το includes/auth.php φωνάζουμε το auth.php, ώστε να ανοίξει (session_start) το session και μετά να μπορούμε να το διαγράψουμε
require_once __DIR__ . '/includes/auth.php';

// Αυτή η γραμμή αδειάζει το session, δηλαδή σβήνει τα user_id, username και role_id
session_unset();

// Εδώ καταστρέφω τελείως το session στον server, ώστε να μη μείνει τίποτα πίσω
session_destroy();

// Στέλνω τον χρήστη πίσω στην αρχική σελίδα και σταματάω το αρχείο με το exit
header('Location: index.php');
exit;