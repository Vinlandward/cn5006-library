<?php
/**
 * login.php
 * Σύνδεση χρήστη με email και συνθηματικό.
 * Αν τα στοιχεία είναι σωστά, φτιάχνει session με user_id, username, role_id
 * και στέλνει τον χρήστη στο dashboard.
 */

session_start();

// Εδώ κρατάμε το μήνυμα λάθους για να το δείξουμε πάνω από τη φόρμα
$error = '';

// Ο κώδικας τρέχει μόνο όταν πατηθεί το κουμπί (η φόρμα στέλνει με POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Παίρνουμε τα πεδία της φόρμας (το ?? δίνει '' αν λείπει το πεδίο)
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Έλεγχος στον server: σωστό email και όχι κενό συνθηματικό
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Συμπλήρωσε έγκυρο email και συνθηματικό.';
    } else {
        require_once __DIR__ . '/db.php';

        // Βρίσκουμε τον χρήστη με αυτό το email (prepared statement = προστασία από SQL injection)
        $stmt = $db->prepare(
            'SELECT user_id, username, password_hash, role_id
             FROM users
             WHERE email = ?'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // Ελέγχουμε το συνθηματικό με password_verify (ποτέ με ==)
        if ($user && password_verify($password, $user['password_hash'])) {
            // Νέο κλειδί session μετά τη σύνδεση (προστασία από session fixation)
            session_regenerate_id(true);

            // Τα 3 στοιχεία που ζητάει η εκφώνηση
            $_SESSION['user_id'] = (int) $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = (int) $user['role_id'];

            header('Location: dashboard.php');
            exit;
        }

        // Ίδιο μήνυμα είτε λάθος email είτε λάθος συνθηματικό
        $error = 'Λάθος email ή συνθηματικό.';
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Σύνδεση χρήστη</h1>
    </header>

    <main>
        <?php if ($error !== ''): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form method="post" action="login.php">
            <p>
                <label for="email">Email</label><br>
                <input type="email" id="email" name="email" required>
            </p>

            <p>
                <label for="password">Συνθηματικό</label><br>
                <input type="password" id="password" name="password" required>
            </p>

            <button type="submit">Σύνδεση</button>
        </form>

        <p><a href="register.php">Δεν έχεις λογαριασμό; Εγγραφή</a></p>
        <p><a href="index.php">Επιστροφή στην αρχική</a></p>
    </main>
</body>
</html>