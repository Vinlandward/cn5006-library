/**
 * map.js
 * Το map.js ζωγραφίζει τον χάρτη της αρχικής σελίδας με το Leaflet.
 * Τις συντεταγμένες τις παίρνει από τον server, από τα data-lat και data-lng του #map.
 */

const mapBox = document.getElementById('map');

// Οι συντεταγμένες έρχονται ως κείμενο, οπότε τις κάνω αριθμούς
const position = [parseFloat(mapBox.dataset.lat), parseFloat(mapBox.dataset.lng)];

// Ο χάρτης ξεκινάει πάνω στη βιβλιοθήκη, με zoom 16
const map = L.map('map').setView(position, 16);

// Εδώ φέρνουμε τις εικόνες του χάρτη από το OpenStreetMap μαζί με το © που ζητάει η άδεια
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Αυτή η γραμμή είναι η πινέζα στον χάρτη
L.marker(position).addTo(map).bindPopup('Δημοτική Βιβλιοθήκη');
