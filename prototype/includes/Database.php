<?php
/**
 * Database.php
 * Η κλάση Database ανοίγει τη σύνδεση της PHP με τη βάση δεδομένων.
 * Κρατάει μία σύνδεση για όλη τη σελίδα, ώστε να μην ανοίγει καινούργια κάθε φορά.
 */

require_once __DIR__ . '/config.php';

class Database
{
    /** @var mysqli|null Η σύνδεση με τη βάση (null μέχρι να ανοίξει την πρώτη φορά) */
    private static ?mysqli $connection = null;

    /**
     * Δίνει τη σύνδεση με τη βάση. Την πρώτη φορά την ανοίγει, μετά δίνει την ίδια.
     *
     * @return mysqli η σύνδεση με τη βάση cn5006_library
     */
    public static function connect(): mysqli
    {
        if (self::$connection === null) {
            try {
                self::$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            } catch (mysqli_sql_exception $e) {
                // Δεν δείχνω λεπτομέρειες του σφάλματος στον χρήστη, για ασφάλεια
                die('Σφάλμα σύνδεσης με τη βάση.');
            }

            // Το σωστό charset για τα ελληνικά
            self::$connection->set_charset('utf8mb4');
        }

        return self::$connection;
    }
}
