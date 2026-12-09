/**
 * validation.js
 * Το validation.js ελέγχει τις φόρμες εγγραφής και σύνδεσης στον browser, πριν σταλούν στον server.
 * Ο ίδιος έλεγχος γίνεται ξανά στην PHP, γιατί τη JavaScript μπορεί κάποιος να την παρακάμψει.
 */

// Έλεγχος email: κείμενο χωρίς κενά, ένα @, και μετά τελεία (π.χ. maria@mail.com)
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

/**
 * Δείχνει τα λάθη πάνω από τη φόρμα και σταματάει την αποστολή της.
 */
function showErrors(e, errors) {
    if (errors.length > 0) {
        e.preventDefault();
        document.getElementById('formError').innerText = errors.join('\n');
    }
}

const registerForm = document.getElementById('registerForm');
const loginForm = document.getElementById('loginForm');

// Φόρμα εγγραφής: τρέχει όταν πατηθεί το κουμπί Εγγραφή, πριν σταλεί η φόρμα
if (registerForm) {
    registerForm.addEventListener('submit', function (e) {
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
        if (!emailPattern.test(email)) {
            errors.push('Το email δεν είναι έγκυρο.');
        }
        if (password.length < 8) {
            errors.push('Το συνθηματικό πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
        }
        if (document.getElementById('password_confirm').value !== password) {
            errors.push('Τα δύο συνθηματικά δεν είναι ίδια.');
        }
        if (role !== 'member' && role !== 'librarian') {
            errors.push('Επίλεξε ρόλο.');
        }
        if (code === '') {
            errors.push('Συμπλήρωσε τον ειδικό κωδικό εγγραφής.');
        }

        showErrors(e, errors);
    });
}

// Φόρμα σύνδεσης: σωστό email και συνθηματικό όχι κενό
if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const errors = [];

        if (!emailPattern.test(email)) {
            errors.push('Το email δεν είναι έγκυρο.');
        }
        if (password === '') {
            errors.push('Συμπλήρωσε το συνθηματικό.');
        }

        showErrors(e, errors);
    });
}
