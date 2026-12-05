<?php
/**
 * librarian_reservations.php
 * Το librarian_reservations.php είναι οι κρατήσεις των μελών για τον βιβλιοθηκονόμο.
 * Τώρα είναι κενή σελίδα, αλλά θα χρησιμοποιηθεί στη συνέχεια της εργασίας (Μέρος Β).
 */

// Καλώ το auth.php ώστε να ξεκινήσει το session και να μπορώ να χρησιμοποιήσω το require_role()
require_once __DIR__ . '/includes/auth.php';

// Εδώ μπαίνει μόνο ο σωστός ρόλος· αν δεν έχει κάνει login πάει στη σύνδεση, αν έχει άλλο ρόλο βλέπει «Forbidden Action»
require_role(ROLE_LIBRARIAN);

// Βάζω τον τίτλο της σελίδας πριν φωνάξω το header.php, γιατί το header τον χρειάζεται
$pageTitle = 'Κρατήσεις μελών';
require_once __DIR__ . '/includes/header.php';
?>
        <p>Η σελίδα θα υλοποιηθεί στο Μέρος Β της εργασίας.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>