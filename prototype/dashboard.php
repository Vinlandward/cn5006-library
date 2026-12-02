<?php
/**
 * dashboard.php
 * Το κοινό dashboard για μέλη και βιβλιοθηκονόμους.
 * Το βλέπουν μόνο συνδεδεμένοι χρήστες· το μενού αλλάζει ανάλογα με τον ρόλο.
 */

require_once __DIR__ . '/includes/auth.php';

// Αν δεν έχει συνδεθεί, πηγαίνει στο login και η σελίδα σταματάει εδώ
require_login();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
?>
        <!-- htmlspecialchars: το username το έγραψε ο χρήστης, άρα προστασία από XSS -->
        <p>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <p>Διάλεξε μια επιλογή από το μενού.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>