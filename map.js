// 1. ορισμός συντεταγμένων

const coords = [37.9838, 23.7275];
const zoomlevel = 13;

const map = L.map('map').setView(coords, zoomlevel);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
	attribution: '&copy; OpenStreetMap contributors'
}) .addTo(map);

const marker = L.marker(coords).addTo(map);
marker.bindPopup("<b>Αθήνα</b><br>Βρίσκεστε εδώ").openPopup();
