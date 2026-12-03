<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Αρχική | Δημοτική Βιβλιοθήκη</title>
	    <!-- Leaflet: το στυλ του χάρτη -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
	<link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <h1><?php echo 'Δημοτική Βιβλιοθήκη'; ?></h1>
</header>

<main>
        <section>
        <h2>Η βιβλιοθήκη μας</h2>
        <p>Η Δημοτική Βιβλιοθήκη είναι ένας χώρος ανάγνωσης και μελέτης για όλους τους κατοίκους της πόλης.</p>
        <p>Τα μέλη μπορούν να ψάξουν βιβλία στον κατάλογο, να κάνουν κράτηση online και να τα παραλάβουν από τον βιβλιοθηκονόμο.</p>
        <a href="register.php">Εγγραφή</a>
        <a href="login.php">Σύνδεση</a>
    </section>
	<hr>
    <!-- Δύο φωτογραφίες της βιβλιοθήκης (πηγή: Pexels) -->
    <section class="gallery">
        <img src="pictures/library1.jpg" alt="Παλιά βιβλία σε ράφι">
        <img src="pictures/library2.jpg" alt="Αναγνωστήριο με ξύλινα ράφια βιβλίων">
        <p class="credits">Φωτογραφίες: tom analogicus και neyse (Pexels)</p>
    </section>
	<hr>
    <!-- Ο χάρτης: πού βρίσκεται η βιβλιοθήκη -->
    <section>
        <h2>Πού θα μας βρείτε</h2>
        <div id="map"></div>
    </section>
</main>
	<!-- Leaflet: η βιβλιοθήκη JavaScript που ζωγραφίζει τον χάρτη -->
	<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
			integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
	<script>
		// Φτιάχνουμε τον χάρτη μέσα στο div "map", με κέντρο τη βιβλιοθήκη και zoom 16
		const map = L.map('map').setView([35.155165, 33.395805], 16);

		// Τα «πλακάκια» του χάρτη από το OpenStreetMap, με την υποχρεωτική αναφορά
		L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
			maxZoom: 19,
			attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
		}).addTo(map);

		// Η πινέζα πάνω στη βιβλιοθήκη, με μήνυμα όταν την πατάς
		L.marker([35.155165, 33.395805]).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη');
</script>
</body>
</html>
