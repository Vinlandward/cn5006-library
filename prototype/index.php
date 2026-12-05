<?php
/**
 * index.php
 * Είναι η αρχική σελίδα, δημόσια (τη βλέπει ο καθένας χωρίς login).
 * Έχει τις 2 φωτογραφίες, τον χάρτη και τα links για Εγγραφή και Σύνδεση.
 */
?>
<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">

    <!-- Αυτή η γραμμή είναι απαραίτητη για το scale σε μικρές οθόνες -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Αρχική | Δημοτική Βιβλιοθήκη</title>

    <!-- Αυτή η γραμμή φέρνει το στυλ (CSS) του χάρτη που βλέπουμε -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header>
        <h1>Δημοτική Βιβλιοθήκη</h1>
    </header>

    <main>
        <section>
            <h2>Η βιβλιοθήκη μας</h2>
            <p>Η Δημοτική Βιβλιοθήκη είναι ένας χώρος ανάγνωσης και μελέτης για όλους τους κατοίκους της πόλης.</p>
            <p>Τα μέλη μπορούν να ψάξουν βιβλία στον κατάλογο, να κάνουν κράτηση online και να τα παραλάβουν από τον βιβλιοθηκονόμο.</p>

            <!-- Αυτά είναι τα links για Εγγραφή και Σύνδεση -->
            <a href="register.php">Εγγραφή</a>
            <a href="login.php">Σύνδεση</a>
        </section>

        <hr>

        <!-- Δύο φωτογραφίες της βιβλιοθήκης από το Pexels (άδεια Pexels License), φωτογράφοι: tom analogicus και neyse -->
        <section class="gallery">
            <img src="pictures/library1.jpg" alt="Παλιά βιβλία σε ράφι">
            <img src="pictures/library2.jpg" alt="Αναγνωστήριο με ξύλινα ράφια βιβλίων">
            <p class="credits">Φωτογραφίες: tom analogicus και neyse (Pexels)</p>
        </section>

        <hr>

        <!-- Εδώ είναι ο χώρος που θα εμφανιστεί ο χάρτης -->
        <section>
            <h2>Πού θα μας βρείτε</h2>
            <div id="map"></div>
        </section>
    </main>

    <!-- Το link φέρνει τον κώδικα JavaScript του Leaflet, δηλαδή το πρόγραμμα που ζωγραφίζει τον χάρτη -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        // Εδώ βάζουμε τις ακριβείς συντεταγμένες του χάρτη ώστε να μας δείξει ένα σημείο και να έχει zoom 16
        const map = L.map('map').setView([35.155165, 33.395805], 16);

        // Εδώ φέρνουμε τις εικόνες του χάρτη από το OpenStreetMap μαζί με το © που ζητάει η άδεια
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Αυτή η γραμμή είναι η πινέζα στον χάρτη
        L.marker([35.155165, 33.395805]).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη');
    </script>
</body>
</html>
