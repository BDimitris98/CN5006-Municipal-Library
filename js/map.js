const latitude = 37.99322175;
const longitude = 23.72138655;

const map = L.map('map').setView(
    [latitude, longitude], 16
);

L.tileLayer(
    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap contributors'
    }
).addTo(map);

L.marker([latitude, longitude])
    .addTo(map)
    .bindPopup('Athens Municipal Library')
    .openPopup();