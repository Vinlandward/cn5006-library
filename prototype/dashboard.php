<?php
/**
 * dashboard.php
 * Το κοινό dashboard για μέλη και βιβλιοθηκονόμους.
 * Το βλέπουν μόνο συνδεδεμένοι χρήστες.
 */

require_once __DIR__ . '/includes/auth.php';

// Αν δεν έχει συνδεθεί, πηγαίνει στο login και η σελίδα σταματάει εδώ
require_login();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Dashboard</h1>
    </header>

    <main>
        <!-- htmlspecialchars: το username το έγραψε ο χρήστης, άρα προστασία από XSS -->
        <p>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

        <!-- Εδώ θα μπει το μενού ανά ρόλο (κομμάτι #6) -->

        <p><a href="logout.php">Αποσύνδεση</a></p>
    </main>
</body>
</html>