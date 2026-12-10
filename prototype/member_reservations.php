<?php
/**
 * member_reservations.php
 * Το member_reservations.php είναι οι κρατήσεις του μέλους.
 * Τώρα είναι κενή σελίδα, αλλά θα χρησιμοποιηθεί στη συνέχεια της εργασίας (Μέρος Β).
 */

// Φωνάζω το bootstrap.php, ώστε να φορτωθούν οι κλάσεις και να ξεκινήσει το session
require_once __DIR__ . '/includes/bootstrap.php';

// Εδώ μπαίνει μόνο ο σωστός ρόλος· αν δεν έχει κάνει login πάει στη σύνδεση, αν έχει άλλο ρόλο βλέπει «Forbidden Action»
Auth::requireRole(Auth::ROLE_MEMBER);

// Βάζω τον τίτλο της σελίδας πριν φωνάξω το header.php, γιατί το header τον χρειάζεται
$pageTitle = 'Οι κρατήσεις μου';
require_once __DIR__ . '/includes/header.php';
?>
        <p>Η σελίδα θα υλοποιηθεί στο Μέρος Β της εργασίας.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>