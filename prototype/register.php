<?php
/**
 * register.php
 * Το register.php είναι η σελίδα εγγραφής νέου χρήστη (μέλος ή βιβλιοθηκονόμος).
 * Ελέγχει τα στοιχεία στον server, κάνει hash το συνθηματικό και τα αποθηκεύει στη βάση.
 */

// Φωνάζω το bootstrap.php, ώστε να φορτωθούν οι κλάσεις και να ξεκινήσει το session
require_once __DIR__ . '/includes/bootstrap.php';

// Εδώ κρατάω το μήνυμα λάθους και το μήνυμα επιτυχίας, για να τα δείξω πάνω από τη φόρμα
$error = '';
$success = '';

// Κρατάω ό,τι έγραψε ο χρήστης, ώστε μετά από λάθος να μη χρειάζεται να τα ξαναγράψει (όχι τα συνθηματικά)
$username = '';
$email = '';
$role = '';

// Ο κώδικας τρέχει μόνο όταν πατηθεί το κουμπί Εγγραφή (η φόρμα στέλνει με POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Πρώτα ελέγχω το CSRF token (αν λείπει ή είναι λάθος, η σελίδα σταματά με 400)
    Auth::checkCsrf();

    // Παίρνω τα πεδία της φόρμας (το ?? δίνει κενό αν λείπει κάποιο πεδίο, το trim σβήνει τα κενά στις άκρες)
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? '';
    $registrationCode = trim($_POST['registration_code'] ?? '');

    // Πρώτα οι έλεγχοι της φόρμας (Validator), μετά η αποθήκευση στη βάση (Auth)
    $error = Validator::registration($username, $email, $password, $passwordConfirm, $role, $registrationCode);

    if ($error === '') {
        $error = Auth::register($username, $email, $password, $role);
    }

    if ($error === '') {
        $success = 'Η εγγραφή ολοκληρώθηκε επιτυχώς!';
        // Η εγγραφή πέτυχε, οπότε αδειάζω τη φόρμα
        $username = '';
        $email = '';
        $role = '';
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Εγγραφή χρήστη</h1>
    </header>

    <main>
        <!-- Τα μηνύματα της PHP: λάθος με κόκκινο ή επιτυχία με link για Σύνδεση -->
        <?php if ($error !== ''): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
            <p><?php echo htmlspecialchars($success); ?> <a href="login.php">Σύνδεση</a></p>
        <?php endif; ?>

        <!-- Εδώ το validation.js γράφει τα λάθη που βρίσκει στον browser -->
        <p id="formError" class="error"></p>

        <!-- novalidate: κλείνει τα μηνύματα του browser, ώστε να φαίνονται τα δικά μας από το validation.js -->
        <form id="registerForm" method="post" action="register.php" novalidate>
            <!-- Κρυφό πεδίο με το CSRF token -->
            <input type="hidden" name="csrf_token" value="<?php echo Auth::csrfToken(); ?>">
            <p>
                <label for="username">Όνομα χρήστη</label><br>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            </p>

            <p>
                <label for="email">Email</label><br>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </p>

            <p>
                <label for="password">Συνθηματικό</label><br>
                <input type="password" id="password" name="password" required>
            </p>

            <p>
                <label for="password_confirm">Επιβεβαίωση συνθηματικού</label><br>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </p>

            <p>
                <label for="role">Ρόλος</label><br>
                <select id="role" name="role" required>
                    <option value="">Επίλεξε ρόλο</option>
                    <option value="member" <?php echo $role === 'member' ? 'selected' : ''; ?>>Μέλος</option>
                    <option value="librarian" <?php echo $role === 'librarian' ? 'selected' : ''; ?>>Βιβλιοθηκονόμος</option>
                </select>
            </p>

            <p>
                <label for="registration_code">Ειδικός κωδικός εγγραφής</label><br>
                <input type="password" id="registration_code" name="registration_code" required>
            </p>

            <button type="submit">Εγγραφή</button>
        </form>

        <p><a href="index.php">Επιστροφή στην αρχική</a></p>
    </main>
    <!-- Ο έλεγχος της φόρμας στον browser (JavaScript) -->
    <script src="js/validation.js"></script>
</body>
</html>