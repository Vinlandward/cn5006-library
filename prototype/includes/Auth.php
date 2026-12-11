<?php
/**
 * Auth.php
 * Η κλάση Auth είναι υπεύθυνη για τους χρήστες: εγγραφή, σύνδεση, αποσύνδεση,
 * έλεγχο δικαιωμάτων σε κάθε σελίδα (RBAC) και το CSRF token των φορμών.
 */

require_once __DIR__ . '/Database.php';

class Auth
{
    /** Οι ρόλοι, όπως είναι στον πίνακα roles της βάσης */
    public const ROLE_MEMBER = 1;
    public const ROLE_LIBRARIAN = 2;

    /**
     * Ξεκινά το session. Το cookie είναι httponly (δεν το διαβάζει η JavaScript)
     * και samesite (δεν στέλνεται από ξένα sites).
     *
     * @return void
     */
    public static function startSession(): void
    {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    /**
     * Αποθηκεύει νέο χρήστη. Το συνθηματικό γίνεται hash, ώστε στη βάση να μη φαίνεται ποτέ το πραγματικό.
     *
     * @param string $username το όνομα χρήστη
     * @param string $email    το email
     * @param string $password το συνθηματικό (όπως το έγραψε ο χρήστης)
     * @param string $role     ο ρόλος (member ή librarian)
     * @return string το λάθος, ή κενό αν η εγγραφή πέτυχε
     */
    public static function register(string $username, string $email, string $password, string $role): string
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Prepared statement για προστασία από SQL injection·
        // το role_id το βρίσκω από τον πίνακα roles με βάση το όνομα του ρόλου
        $stmt = Database::connect()->prepare(
            'INSERT INTO users (username, email, password_hash, role_id)
             SELECT ?, ?, ?, role_id
             FROM roles
             WHERE role_name = ?'
        );
        $stmt->bind_param('ssss', $username, $email, $passwordHash, $role);

        try {
            $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            // 1062 = το username ή το email υπάρχει ήδη (UNIQUE στη βάση)
            if ($e->getCode() === 1062) {
                return 'Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.';
            }
            return 'Η εγγραφή δεν ολοκληρώθηκε λόγω σφάλματος στη βάση.';
        }

        // Αν δεν μπήκε 1 γραμμή, ο ρόλος δεν υπάρχει στη βάση
        if ($stmt->affected_rows !== 1) {
            return 'Δεν βρέθηκε ο επιλεγμένος ρόλος στη βάση.';
        }

        return '';
    }

    /**
     * Συνδέει τον χρήστη αν το email και το συνθηματικό είναι σωστά.
     * Βάζει στο session τα user_id, username και role_id.
     *
     * @param string $email    το email
     * @param string $password το συνθηματικό
     * @return bool true αν η σύνδεση πέτυχε
     */
    public static function login(string $email, string $password): bool
    {
        $stmt = Database::connect()->prepare(
            'SELECT user_id, username, password_hash, role_id
             FROM users
             WHERE email = ?'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // password_verify συγκρίνει με το hash της βάσης (ποτέ με ==)
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        // Νέο αναγνωριστικό session μετά το login, για προστασία από session fixation
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = (int) $user['role_id'];

        return true;
    }

    /**
     * Αποσυνδέει τον χρήστη: αδειάζει το session, λήγει το cookie και καταστρέφει το session.
     *
     * @return void
     */
    public static function logout(): void
    {
        $_SESSION = [];

        // Λήγω το cookie του session στον browser (ημερομηνία στο παρελθόν)
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);

        session_destroy();
    }

    /**
     * Ελέγχει αν ο χρήστης έχει συνδεθεί. Αν όχι, τον στέλνει στη σελίδα σύνδεσης.
     *
     * @return void
     */
    public static function requireLogin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit; // σταματάει τη σελίδα, για να μη σταλεί τίποτα στον επισκέπτη
        }
    }

    /**
     * Ελέγχει αν ο συνδεδεμένος χρήστης έχει τον ρόλο που ζητάει η σελίδα.
     * Αν όχι, δείχνει «Forbidden Action» (403) μέσα στο κανονικό layout (με το μενού του) και σταματά τη σελίδα.
     *
     * @param int $roleId ο ρόλος που επιτρέπεται (Auth::ROLE_MEMBER ή Auth::ROLE_LIBRARIAN)
     * @return void
     */
    public static function requireRole(int $roleId): void
    {
        self::requireLogin();

        if ($_SESSION['role_id'] !== $roleId) {
            http_response_code(403); // 403 = Forbidden

            // Ο τίτλος για το header.php, που φτιάχνει το πάνω μέρος και το μενού του χρήστη
            $pageTitle = 'Forbidden Action';
            require __DIR__ . '/header.php';
            echo '<p class="error">Forbidden Action: δεν έχεις δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>';
            require __DIR__ . '/footer.php';

            exit; // σταματάει τη σελίδα, για να μην εκτελεστεί τίποτα από αυτή
        }
    }

    /**
     * Δίνει το CSRF token του session (το φτιάχνει την πρώτη φορά).
     * Μπαίνει σε κρυφό πεδίο σε κάθε φόρμα, ώστε να δέχομαι φόρμες μόνο από τις δικές μας σελίδες.
     *
     * @return string το token
     */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Ελέγχει ότι η φόρμα έστειλε το σωστό CSRF token. Αν λείπει ή είναι λάθος, απαντά 400 και σταματά.
     *
     * @return void
     */
    public static function checkCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) || !hash_equals(self::csrfToken(), $token)) {
            self::errorPage(400, 'Bad Request', 'Η φόρμα δεν είναι έγκυρη. Άνοιξε ξανά τη σελίδα και δοκίμασε πάλι.', 'index.php', 'Επιστροφή στην αρχική');
        }
    }

    /**
     * Δείχνει μια απλή σελίδα σφάλματος και σταματά (τη χρησιμοποιεί το 400 του CSRF,
     * όπου ο χρήστης μπορεί να μην έχει συνδεθεί, άρα δεν υπάρχει μενού να δείξω).
     *
     * @param int    $code     ο κωδικός HTTP (π.χ. 400)
     * @param string $title    ο τίτλος της σελίδας
     * @param string $message  το μήνυμα για τον χρήστη
     * @param string $link     πού οδηγεί το link επιστροφής
     * @param string $linkText το κείμενο του link
     * @return never
     */
    private static function errorPage(int $code, string $title, string $message, string $link, string $linkText): never
    {
        http_response_code($code);
        echo '<!DOCTYPE html><html lang="el"><head><meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1.0">'
            . '<title>' . $title . '</title><link rel="stylesheet" href="styles.css"></head>'
            . '<body><main><h1 class="error">' . $title . '</h1>'
            . '<p>' . $message . '</p>'
            . '<p><a href="' . $link . '">' . $linkText . '</a></p>'
            . '</main></body></html>';
        exit;
    }
}
