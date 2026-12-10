<?php
/**
 * dashboard.php
 * Το dashboard είναι η πρώτη σελίδα που βλέπει ο χρήστης μετά το login.
 * Είναι κοινό για μέλη και βιβλιοθηκονόμους· αυτό που αλλάζει είναι το μενού ανάλογα με τον ρόλο.
 */

// Φωνάζω το bootstrap.php, ώστε να φορτωθούν οι κλάσεις και να ξεκινήσει το session
require_once __DIR__ . '/includes/bootstrap.php';

// Αν ο χρήστης δεν έχει κάνει login, τον στέλνω στη σελίδα σύνδεσης και η σελίδα σταματάει εδώ
Auth::requireLogin();

// Βάζω τον τίτλο της σελίδας πριν φωνάξω το header.php, γιατί το header τον χρειάζεται
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>
        <!-- Δείχνω το όνομα του χρήστη με htmlspecialchars, γιατί το έγραψε ο ίδιος (προστασία από XSS) -->
        <p>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <p>Διάλεξε μια επιλογή από το μενού.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>