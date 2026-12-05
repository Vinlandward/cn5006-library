/**
 * validation.js
 * Το validation.js ελέγχει τη φόρμα εγγραφής στον browser, πριν σταλεί στον server.
 * Ο ίδιος έλεγχος γίνεται ξανά στην PHP, γιατί τη JavaScript μπορεί κάποιος να την παρακάμψει.
 */

// Όταν πατηθεί το κουμπί Εγγραφή, τρέχει αυτή η συνάρτηση πριν σταλεί η φόρμα
document.getElementById('registerForm').addEventListener('submit', function (e) {
    // Παίρνω τις τιμές των πεδίων (το trim σβήνει τα κενά στην αρχή και στο τέλος)
    const username = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const role = document.getElementById('role').value;
    const code = document.getElementById('registration_code').value.trim();

    // Εδώ μαζεύω όλα τα λάθη, για να τα δείξω μαζί
    const errors = [];

    if (username.length < 3 || username.length > 20) {
        errors.push('Το όνομα χρήστη πρέπει να έχει από 3 έως 20 χαρακτήρες.');
    }
    // Απλός έλεγχος email: πρέπει να έχει μέσα @ (όπως στο βίντεο 11.2)
    if (!email.includes('@')) {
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

    // Αν βρήκα λάθη, σταματάω την αποστολή (preventDefault) και τα γράφω πάνω από τη φόρμα
    if (errors.length > 0) {
        e.preventDefault();
        document.getElementById('formError').innerText = errors.join('\n');
    }
});