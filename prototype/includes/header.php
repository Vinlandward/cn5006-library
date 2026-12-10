<?php
/**
 * header.php
 * Το header.php είναι αρμόδιο για πολλά πράγματα: φέρνει το πάνω μέρος κάθε σελίδας
 * μετά το login, τον τίτλο της σελίδας (από το $pageTitle) και τα links του μενού ανά ρόλο.
 */
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <!-- Αυτή η γραμμή είναι απαραίτητη για το scale σε μικρές οθόνες -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Εδώ δείχνω τον τίτλο της σελίδας και ποιος είναι συνδεδεμένος· με htmlspecialchars για προστασία από XSS -->
    <header>
        <h1><?php echo htmlspecialchars($pageTitle); ?></h1>
        <p>Συνδεδεμένος: <?php echo htmlspecialchars($_SESSION['username']); ?></p>
    </header>

    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
<?php
// Εδώ φτιάχνω το μενού ανάλογα με τον ρόλο: το μέλος βλέπει τα δικά του links, ο βιβλιοθηκονόμος τα δικά του
switch ($_SESSION['role_id']) {
    case Auth::ROLE_MEMBER:
        echo '<li><a href="member_catalog.php">Κατάλογος βιβλίων</a></li>';
        echo '<li><a href="member_reservations.php">Οι κρατήσεις μου</a></li>';
        echo '<li><a href="member_loans.php">Οι δανεισμοί μου</a></li>';
        echo '<li><a href="member_history.php">Ιστορικό</a></li>';
        break;
    case Auth::ROLE_LIBRARIAN:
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

    <!-- Εδώ ανοίγει το main, που το κλείνει το footer.php -->
    <main>