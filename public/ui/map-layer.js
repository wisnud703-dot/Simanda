window.addDesaMapLayer = function (map, points) {
    const status = document.createElement('span');
    status.className = 'map-status';
    status.setAttribute('role', 'status');
    status.textContent = 'Memuat peta…';
    map.getContainer().append(status);

    let loaded = 0;
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap',
    }).on('tileload', () => {
        loaded++;
        status.hidden = true;
    }).on('load', () => {
        if (!loaded) status.textContent = 'Peta dasar belum tersedia.';
    }).addTo(map);

    points.forEach(point => {
        const content = document.createElement('div');
        for (const [tag, value] of [['strong', point.nama_lokasi], ['div', point.banjar], ['p', point.deskripsi]]) {
            if (!value) continue;
            const line = document.createElement(tag);
            line.textContent = value;
            content.append(line);
        }
        L.marker([point.latitude, point.longitude]).addTo(map).bindPopup(content);
    });
};
