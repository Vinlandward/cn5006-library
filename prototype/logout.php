<?php
/**
 * logout.php
 * Το logout.php είναι αρμόδιο για τη σωστή αποσύνδεση: καταστρέφει το session
 * και γυρίζει τον χρήστη στην αρχική σελίδα.
 */

// Χρησιμοποιώντας το includes/auth.php φωνάζουμε το auth.php, ώστε να ανοίξει (session_start) το session και μετά να μπορούμε να το διαγράψουμε
require_once __DIR__ . '/includes/auth.php';

// Αυτή η γραμμή αδειάζει το session, δηλαδή σβήνει τα user_id, username και role_id
$_SESSION = [];

// Λήγω και το cookie του session στον browser (ημερομηνία στο παρελθόν), ώστε να μη μείνει ούτε εκεί
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);

// Εδώ καταστρέφω τελείως το session στον server, ώστε να μη μείνει τίποτα πίσω
session_destroy();

// Στέλνω τον χρήστη πίσω στην αρχική σελίδα και σταματάω το αρχείο με το exit
header('Location: index.php');
exit;