<?php
/**
 * Validator.php
 * Η κλάση Validator κάνει τους ελέγχους των φορμών στον server.
 * Οι ίδιοι έλεγχοι γίνονται και στον browser (js/validation.js), αλλά εδώ είναι αυτοί που μετράνε,
 * γιατί τη JavaScript μπορεί κάποιος να την παρακάμψει.
 */

require_once __DIR__ . '/config.php';

class Validator
{
    /**
     * Ελέγχει τη φόρμα εγγραφής, έναν-έναν τους κανόνες.
     *
     * @param string $username         το όνομα χρήστη
     * @param string $email            το email
     * @param string $password         το συνθηματικό
     * @param string $passwordConfirm  η επιβεβαίωση του συνθηματικού
     * @param string $role             ο ρόλος (member ή librarian)
     * @param string $registrationCode ο ειδικός κωδικός εγγραφής
     * @return string το πρώτο λάθος που βρέθηκε, ή κενό αν όλα είναι σωστά
     */
    public static function registration(
        string $username,
        string $email,
        string $password,
        string $passwordConfirm,
        string $role,
        string $registrationCode
    ): string {
        if ($username === '' || $password === '') {
            return 'Συμπλήρωσε το όνομα χρήστη και το συνθηματικό.';
        }
        // mb_strlen γιατί μετράει σωστά και τα ελληνικά γράμματα (το strlen μετράει bytes)
        if (mb_strlen($username) < 3 || mb_strlen($username) > 20) {
            return 'Το όνομα χρήστη πρέπει να έχει από 3 έως 20 χαρακτήρες.';
        }
        if (mb_strlen($password) < 8) {
            return 'Το συνθηματικό πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
        }
        if ($password !== $passwordConfirm) {
            return 'Τα δύο συνθηματικά δεν είναι ίδια.';
        }
        if (!self::isEmail($email)) {
            return 'Πληκτρολόγησε μια έγκυρη διεύθυνση email.';
        }
        if (!self::isRegistrationCode($role, $registrationCode)) {
            return 'Ο ειδικός κωδικός εγγραφής δεν αντιστοιχεί στον ρόλο που επέλεξες.';
        }

        return '';
    }

    /**
     * Ελέγχει τη φόρμα σύνδεσης: σωστό email και συνθηματικό όχι κενό.
     *
     * @param string $email    το email
     * @param string $password το συνθηματικό
     * @return string το λάθος, ή κενό αν είναι σωστά
     */
    public static function login(string $email, string $password): string
    {
        if (!self::isEmail($email) || $password === '') {
            return 'Συμπλήρωσε έγκυρο email και συνθηματικό.';
        }

        return '';
    }

    /**
     * Ελέγχει αν το κείμενο είναι έγκυρο email.
     *
     * @param string $email το email
     * @return bool true αν είναι έγκυρο
     */
    public static function isEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Ελέγχει αν ο ειδικός κωδικός εγγραφής ταιριάζει με τον ρόλο.
     * Το hash_equals συγκρίνει μυστικούς κωδικούς με ασφάλεια.
     *
     * @param string $role ο ρόλος (member ή librarian)
     * @param string $code ο κωδικός που έγραψε ο χρήστης
     * @return bool true αν ο κωδικός είναι σωστός για αυτόν τον ρόλο
     */
    public static function isRegistrationCode(string $role, string $code): bool
    {
        if (!isset(REGISTRATION_CODES[$role])) {
            return false;
        }

        return hash_equals(REGISTRATION_CODES[$role], $code);
    }
}
