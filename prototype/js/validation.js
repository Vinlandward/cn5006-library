/**
 * validation.js
 * Έλεγχος της φόρμας εγγραφής στον browser (πριν σταλεί στον server).
 * Ο ίδιος έλεγχος γίνεται ξανά στην PHP, γιατί το JS μπορεί να παρακαμφθεί.
 */

// Όταν πατηθεί το κουμπί «Εγγραφή», τρέχει αυτή η συνάρτηση (όπως στο βίντεο 11.2)
document.getElementById('registerForm').addEventListener('submit', function (e) {
    // Παίρνουμε τις τιμές των πεδίων (trim = χωρίς κενά στην αρχή και στο τέλος)
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const role = document.getElementById('role').value;
    const code = document.getElementById('registration_code').value.trim();

    // Εδώ μαζεύουμε όλα τα λάθη
    const errors = [];

    if (username.length < 3 || username.length > 21) {
        errors.push('Το όνομα χρήστη πρέπει να έχει από 3 έως 20 χαρακτήρες.');
    }
    // Απλός έλεγχος email: κάτι@κάτι.κάτι χωρίς κενά
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.push('Το email δεν είναι έγκυρο.');
    }
    if (password.length < 8) {
        errors.push('Το συνθηματικό πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
    }
    if (role !== 'member' && role !== 'librarian') {
        errors.push('Επίλεξε ρόλο.');
    }
    if (code === '') {
        errors.push('Συμπλήρωσε τον ειδικό κωδικό εγγραφής.');
    }

    // Αν υπάρχουν λάθη: η φόρμα δεν στέλνεται και δείχνουμε τα μηνύματα
    if (errors.length > 0) {
        e.preventDefault();
        document.getElementById('formError').innerText = errors.join('\n');
    }
});