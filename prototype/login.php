<?php
/**
 * login.php
 * Το login.php είναι η σελίδα σύνδεσης με email και συνθηματικό.
 * Αν τα στοιχεία είναι σωστά, βάζει στο session τα user_id, username, role_id
 * και στέλνει τον χρήστη στο dashboard.
 */

// Φωνάζω το bootstrap.php, ώστε να φορτωθούν οι κλάσεις και να ξεκινήσει το session
require_once __DIR__ . '/includes/bootstrap.php';

// Εδώ κρατάω το μήνυμα λάθους, για να το δείξω πάνω από τη φόρμα
$error = '';

// Κρατάω το email, ώστε μετά από λάθος να μη χρειάζεται να το ξαναγράψει ο χρήστης
$email = '';

// Ο κώδικας τρέχει μόνο όταν πατηθεί το κουμπί Σύνδεση (η φόρμα στέλνει με POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Πρώτα ελέγχω το CSRF token (αν λείπει ή είναι λάθος, η σελίδα σταματά με 400)
    Auth::checkCsrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Πρώτα ο έλεγχος της φόρμας, μετά η σύνδεση
    $error = Validator::login($email, $password);

    if ($error === '') {
        if (Auth::login($email, $password)) {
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

        <!-- Εδώ το validation.js γράφει τα λάθη που βρίσκει στον browser -->
        <p id="formError" class="error"></p>

        <!-- novalidate: κλείνει τα μηνύματα του browser, ώστε να φαίνονται τα δικά μας από το validation.js -->
        <form id="loginForm" method="post" action="login.php" novalidate>
            <!-- Κρυφό πεδίο με το CSRF token -->
            <input type="hidden" name="csrf_token" value="<?php echo Auth::csrfToken(); ?>">
            <p>
                <label for="email">Email</label><br>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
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
    <!-- Ο έλεγχος της φόρμας στον browser (JavaScript) -->
    <script src="js/validation.js"></script>
</body>
</html>