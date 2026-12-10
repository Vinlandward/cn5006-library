<?php
/**
 * config.php
 * Το config.php κρατάει τις ρυθμίσεις της εφαρμογής σε ένα σημείο:
 * τα στοιχεία της βάσης και τους ειδικούς κωδικούς εγγραφής.
 * Τους κωδικούς εγγραφής τους ξέρει μόνο ο server, ποτέ ο browser.
 */

// Τα στοιχεία σύνδεσης με τη βάση (οι ρυθμίσεις του XAMPP)
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'cn5006_library';

// Ο ειδικός κωδικός εγγραφής για κάθε ρόλο (το όνομα του ρόλου όπως είναι στον πίνακα roles)
const REGISTRATION_CODES = [
    'member' => 'MEMB2026',
    'librarian' => 'LIBR2026',
];
