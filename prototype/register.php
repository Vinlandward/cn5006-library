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
	    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit('Πληκτρολόγησε μια έγκυρη διεύθυνση email.');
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
	<form method="post" action="register.php">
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
</body>
</html>