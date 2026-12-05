<?php
/**
 * login.php
 * Το login.php είναι η σελίδα σύνδεσης με email και συνθηματικό.
 * Αν τα στοιχεία είναι σωστά, βάζει στο session τα user_id, username, role_id
 * και στέλνει τον χρήστη στο dashboard.
 */

// Ξεκινάω το session, για να μπορώ να αποθηκεύσω τα στοιχεία του χρήστη μετά το login
session_start();

// Εδώ κρατάω το μήνυμα λάθους, για να το δείξω πάνω από τη φόρμα
$error = '';

// Ο κώδικας τρέχει μόνο όταν πατηθεί το κουμπί Σύνδεση (η φόρμα στέλνει με POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Παίρνω το email και το συνθηματικό από τη φόρμα (το ?? δίνει κενό αν λείπει κάποιο πεδίο)
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Έλεγχος στον server: το email πρέπει να είναι σωστό και το συνθηματικό όχι κενό
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Συμπλήρωσε έγκυρο email και συνθηματικό.';
    } else {
        require_once __DIR__ . '/db.php';

        // Βρίσκω τον χρήστη με αυτό το email· με prepared statement για προστασία από SQL injection
        $stmt = $db->prepare(
            'SELECT user_id, username, password_hash, role_id
             FROM users
             WHERE email = ?'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // Ελέγχω το συνθηματικό με password_verify (συγκρίνει με το hash της βάσης, ποτέ με ==)
        if ($user && password_verify($password, $user['password_hash'])) {
            // Νέο αναγνωριστικό session μετά το login, για προστασία από session fixation
            session_regenerate_id(true);

            // Βάζω στο session τα 3 στοιχεία που ζητάει η εκφώνηση: user_id, username, role_id
            $_SESSION['user_id'] = (int) $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = (int) $user['role_id'];

            header('Location: dashboard.php');
            exit;
        }

        // Ίδιο μήνυμα είτε είναι λάθος το email είτε το συνθηματικό, για να μη μαθαίνει κάποιος ποια email υπάρχουν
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
        <!-- Αν υπάρχει λάθος, το δείχνω με κόκκινο πάνω από τη φόρμα -->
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