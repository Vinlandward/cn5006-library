<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $registrationCode = $_POST['registration_code'] ?? '';

		if ($username === '' || $password === '') {
        exit('Συμπλήρωσε το όνομα χρήστη και το συνθηματικό.');
		}
		
		// Μήκος username 3–20 (το mb_strlen μετράει σωστά και τα ελληνικά γράμματα)
		if (mb_strlen($username) < 3 || mb_strlen($username) > 20) {
        exit('Το όνομα χρήστη πρέπει να έχει από 3 έως 20 χαρακτήρες.');
		}

		// Συνθηματικό τουλάχιστον 8 χαρακτήρες (όπως στο ebook της ενότητας 4)
		if (strlen($password) < 8) {
        exit('Το συνθηματικό πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
		}

		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit('Πληκτρολόγησε μια έγκυρη διεύθυνση email.');
		}

		$validMember = ($role === 'member' && $registrationCode === 'MEMB2026');
		$validLibrarian = ($role === 'librarian' && $registrationCode === 'LIBR2026');

		if (!$validMember && !$validLibrarian) {
        exit('Ο ειδικός κωδικός εγγραφής δεν αντιστοιχεί στον ρόλο που επέλεξες.');
		}
		require_once __DIR__ . '/db.php';
		    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

		$stmt = $db->prepare(
        'INSERT INTO users (username, email, password_hash, role_id)
         SELECT ?, ?, ?, role_id
         FROM roles
         WHERE role_name = ?'
		);
		$stmt->bind_param('ssss', $username, $email, $passwordHash, $role);

		try {
        $stmt->execute();
		} catch (mysqli_sql_exception $error) {
        if ($error->getCode() === 1062) {
            exit('Το όνομα χρήστη ή το email χρησιμοποιείται ήδη.');
        }
        exit('Η εγγραφή δεν ολοκληρώθηκε λόγω σφάλματος στη βάση.');
		}

		if ($stmt->affected_rows === 1) {
        exit('Η εγγραφή ολοκληρώθηκε επιτυχώς.');
		}

		exit('Δεν βρέθηκε ο επιλεγμένος ρόλος στη βάση.');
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
		<p id="formError" class="error"></p>
		<form id="registerForm" method="post" action="register.php">
    <p>
        <label for="username">Όνομα χρήστη</label><br>
        <input type="text" id="username" name="username" required>
    </p>

    <p>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" required>
    </p>

    <p>
        <label for="password">Συνθηματικό</label><br>
        <input type="password" id="password" name="password" required>
    </p>

    <p>
        <label for="role">Ρόλος</label><br>
        <select id="role" name="role" required>
            <option value="">Επίλεξε ρόλο</option>
            <option value="member">Μέλος</option>
            <option value="librarian">Βιβλιοθηκονόμος</option>
        </select>
    </p>

    <p>
        <label for="registration_code">Ειδικός κωδικός εγγραφής</label><br>
        <input type="password" id="registration_code" name="registration_code" required>
    </p>

    <button type="submit">Εγγραφή</button>
	</form>
        <a href="index.php">Επιστροφή στην αρχική</a>
    </main>
	    <script src="js/validation.js"></script>
</body>
</html>