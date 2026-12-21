/**
 * Mapa de ubicacion (Leaflet sobre OpenStreetMap).
 *
 * Vive en un archivo porque la politica de contenido (CSP) no permite
 * scripts en linea: escrito dentro de la plantilla, el navegador lo
 * bloqueaba y el mapa nunca se dibujaba.
 */
(function () {
    'use strict';

    function iniciar() {
        const contenedor = document.getElementById('mapa');
        if (!contenedor || typeof L === 'undefined') return;

        const lat  = parseFloat(contenedor.dataset.lat);
        const lng  = parseFloat(contenedor.dataset.lng);
        const zoom = parseInt(contenedor.dataset.zoom, 10);

        const mapa = L.map('mapa').setView([lat, lng], zoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; colaboradores de OpenStreetMap',
            maxZoom: 19,
        }).addTo(mapa);

        L.marker([lat, lng]).addTo(mapa).bindPopup(contenedor.dataset.etiqueta);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar);
    } else {
        iniciar();
    }
})();
