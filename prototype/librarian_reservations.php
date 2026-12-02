<?php
/**
 * librarian_reservations.php
 * Κρατήσεις μελών (μόνο για βιβλιοθηκονόμους).
 * Κενή σελίδα (placeholder) στο Μέρος Α· η λειτουργία θα γίνει στο Μέρος Β.
 */

require_once __DIR__ . '/includes/auth.php';

// Μόνο ο σωστός ρόλος περνάει· αλλιώς login ή «Forbidden Action»
require_role(ROLE_LIBRARIAN);

$pageTitle = 'Κρατήσεις μελών';
require_once __DIR__ . '/includes/header.php';
?>
        <p>Η σελίδα θα υλοποιηθεί στο Μέρος Β της εργασίας.</p>
<?php require_once __DIR__ . '/includes/footer.php'; ?>