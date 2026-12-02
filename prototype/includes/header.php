<?php
/**
 * header.php
 * Το πάνω μέρος κάθε σελίδας μετά το login: τίτλος και μενού ανά ρόλο.
 * Πριν το φορτώσεις, όρισε τη μεταβλητή $pageTitle.
 * Το μενού μόνο «δείχνει» links· την πρόσβαση την ελέγχει το require_role() σε κάθε σελίδα.
 */
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
        <p>Συνδεδεμένος: <?php echo htmlspecialchars($_SESSION['username']); ?></p>
    </header>

    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
<?php
// Διαφορετικό μενού ανάλογα με τον ρόλο (switch με break, όπως στο ebook της ενότητας 2)
switch ($_SESSION['role_id']) {
    case ROLE_MEMBER:
        echo '<li><a href="member_catalog.php">Κατάλογος βιβλίων</a></li>';
        echo '<li><a href="member_reservations.php">Οι κρατήσεις μου</a></li>';
        echo '<li><a href="member_loans.php">Οι δανεισμοί μου</a></li>';
        echo '<li><a href="member_history.php">Ιστορικό</a></li>';
        break;
    case ROLE_LIBRARIAN:
        echo '<li><a href="librarian_books.php">Διαχείριση βιβλίων</a></li>';
        echo '<li><a href="librarian_reservations.php">Κρατήσεις μελών</a></li>';
        echo '<li><a href="librarian_loans.php">Δανεισμοί</a></li>';
        echo '<li><a href="librarian_returns.php">Επιστροφές</a></li>';
        break;
    default:
        echo '<li>Άγνωστος ρόλος</li>';
}
?>
            <li><a href="logout.php">Αποσύνδεση</a></li>
        </ul>
    </nav>

    <main>