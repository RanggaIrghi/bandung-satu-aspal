document.addEventListener('DOMContentLoaded', function () {
    initDashboardCharts();
});

function initDashboardCharts() {
    const chartBarEl = document.querySelector("#chartBar");
    const chartDonutEl = document.querySelector("#chartDonut");

    if (!chartBarEl || !chartDonutEl || !window.dashboardData) return;

    const data = window.dashboardData; 

    var optionsBar = {
        series: [{
            name: 'Jumlah Halte',
            data: data.barData 
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: { show: false },
            background: 'transparent',
            fontFamily: 'inherit'
        },
        plotOptions: {
            bar: {
                borderRadius: 6,
                horizontal: true,
                barHeight: '60%',
            }
        },
        colors: ['#34d399'], 
        dataLabels: { enabled: true, style: { fontSize: '12px' } },
        xaxis: {
            categories: data.barLabels, 
            labels: { style: { colors: '#d1d5db', fontSize: '12px' } },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: { style: { colors: '#f3f4f6', fontSize: '13px' }, maxWidth: 200 }
        },
        grid: {
            borderColor: 'rgba(255,255,255,0.1)',
            strokeDashArray: 4,
        },
        tooltip: { theme: 'dark' }
    };

    var chartBar = new ApexCharts(chartBarEl, optionsBar);
    chartBar.render();


    var optionsDonut = {
        series: data.pieData, 
        chart: {
            type: 'donut',
            height: 320,
            background: 'transparent',
            fontFamily: 'inherit'
        },
        labels: data.pieLabels,
        colors: ['#eab308', '#6366f1', '#f87171'],
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        name: { color: '#9ca3af' },
                        value: { color: '#fff', fontSize: '24px', fontWeight: 600 },
                        total: {
                            show: true,
                            label: 'Total Armada',
                            color: '#9ca3af',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                            }
                        }
                    }
                }
            }
        },
        stroke: { show: false },
        legend: {
            position: 'bottom',
            labels: { colors: '#d1d5db' },
            itemMargin: { horizontal: 10, vertical: 5 }
        },
        dataLabels: { enabled: false },
        tooltip: { theme: 'dark' }
    };

    var chartDonut = new ApexCharts(chartDonutEl, optionsDonut);
    chartDonut.render();
}

function toggleDetail(elementId) {
    const detail = document.getElementById(elementId);
    if (detail) detail.classList.toggle('open');
}

function editMode(data) {
    const formEl = document.getElementById('transportForm');
    if (!formEl) return;

    formEl.scrollIntoView({ behavior: 'smooth', block: 'center' });

    formEl.action = '/transport/' + data.id_transportasi;
    document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';

    document.getElementById('inputNama').value = data.nama;
    document.getElementById('inputWarna').value = data.kode_warna;
    
    document.getElementById('inputJam').value = data.jam_operasional;
    document.getElementById('inputPembayaran').value = data.pembayaran;
    document.getElementById('inputTarifUmum').value = data.tarif_umum;
    document.getElementById('inputTarifKhusus').value = data.tarif_khusus;
    
    const tipeSelect = document.getElementById('inputTipe');
    if(tipeSelect) {
        tipeSelect.value = data.tipe; 
    }

    document.getElementById('formTitle').innerText = 'Edit: ' + data.nama;
    document.getElementById('btnText').innerText = 'Simpan Perubahan';
    
    const btnSubmit = document.getElementById('btnSubmit');
    btnSubmit.className = "w-full bg-[#bef264] hover:bg-[#a3d674] text-white font-bold py-3 rounded-lg shadow-md transition-all flex items-center justify-center gap-2 hover:scale-[1.02] active:scale-95 duration-200";

    document.getElementById('btnCancel').classList.remove('hidden');
}

function resetForm() {
    const form = document.getElementById('transportForm');
    if (!form) return;
    
    form.action = "/transport"; 

    document.getElementById('methodField').innerHTML = '';

    form.reset();
    
    document.getElementById('formTitle').innerText = 'Tambah Transportasi Baru';
    document.getElementById('btnText').innerText = 'Tambah Data';
    
    const btnSubmit = document.getElementById('btnSubmit');
    btnSubmit.className = "w-full bg-[#a3d674] hover:bg-[#8ec260] text-white font-bold py-3 rounded-lg shadow-md transition-all flex items-center justify-center gap-2";

    document.getElementById('btnCancel').classList.add('hidden');
}

window.openDeleteModal = function(id) {
    const modal = document.getElementById('deleteModal');
    const content = document.getElementById('deleteModalContent');
    const form = document.getElementById('formDelete');

    if (modal && form) {
        if (document.getElementById('ruteForm')) {
             form.action = '/route/' + id;
        } else {
             form.action = '/transport/' + id;
        }

        modal.classList.remove('invisible', 'opacity-0', 'pointer-events-none');
        setTimeout(() => {
            content.classList.remove('scale-90', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
};

window.closeDeleteModal = function() {
    const modal = document.getElementById('deleteModal');
    const content = document.getElementById('deleteModalContent');

    if (modal && content) {
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-90', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('invisible', 'opacity-0', 'pointer-events-none');
        }, 300);
    }
};


window.openSuccessModal = function(message) {
    const modal = document.getElementById('successModal');
    const content = document.getElementById('successModalContent');
    const textElement = document.getElementById('successMessageText');

    if (modal && content) {
        if (message && textElement) {
            textElement.innerText = message;
        }

        modal.classList.remove('invisible', 'opacity-0', 'pointer-events-none');
        setTimeout(() => {
            content.classList.remove('scale-90', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
};

window.closeSuccessModal = function() {
    const modal = document.getElementById('successModal');
    const content = document.getElementById('successModalContent');

    if (modal && content) {
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-90', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('invisible', 'opacity-0', 'pointer-events-none');
        }, 300);
    }
};

function openErrorModal(message) {
    const modal = document.getElementById('errorModal');
    const content = document.getElementById('errorModalContent');
    const msgList = document.getElementById('errorMessageList');

    if (modal && content) {
        if(message) msgList.innerText = message;

        modal.classList.remove('invisible', 'opacity-0', 'pointer-events-none');
        setTimeout(() => {
            content.classList.remove('scale-90', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
}

function closeErrorModal() {
    const modal = document.getElementById('errorModal');
    const content = document.getElementById('errorModalContent');

    if (modal && content) {
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-90', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('invisible', 'opacity-0', 'pointer-events-none');
        }, 300);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const successFlash = document.getElementById('flash-success-message');
    if (successFlash) {
        openSuccessModal(successFlash.getAttribute('data-message'));
    }

    const errorFlash = document.getElementById('flash-error-message');
    if (errorFlash) {
        openErrorModal(errorFlash.getAttribute('data-message'));
    }
});

window.openLogoutModal = function() {
    const modal = document.getElementById('logoutModal');
    const content = document.getElementById('modalContent');

    if (modal && content) {
        modal.classList.remove('invisible', 'opacity-0', 'pointer-events-none');
        setTimeout(() => {
            content.classList.remove('scale-90', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }
};

window.closeLogoutModal = function() {
    const modal = document.getElementById('logoutModal');
    const content = document.getElementById('modalContent');

    if (modal && content) {
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-90', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('invisible', 'opacity-0', 'pointer-events-none');
        }, 300);
    }
};

let map;
let polyline;
let markers = [];
let latlngs = [];
let isHalteMode = false;

document.addEventListener('DOMContentLoaded', function () {
    if(document.getElementById('map')) {
        initAdminMap();
        const form = document.getElementById('ruteForm');
        if(form) form.addEventListener('submit', validateMapBeforeSubmit);
    }
});

function initAdminMap() {
    const mapElement = document.getElementById('map');
    if (!mapElement) return; 

    if (mapElement._leaflet_id) {
        mapElement._leaflet_id = null;
    }

    map = L.map('map', { zoomControl: false }).setView([-6.9175, 107.6191], 13);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map);
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    map.on('click', function(e) {
        if (isHalteMode) addHalteMarker(e.latlng);
        else addRoutePoint(e.latlng);
    });
}

function addRoutePoint(latlng) {
    if (!map) return;
    
    latlngs.push(latlng);
    
    if (polyline) {
        polyline.setLatLngs(latlngs);
    } else {
        polyline = L.polyline(latlngs, {color: '#3b82f6', weight: 6, opacity: 0.9}).addTo(map);
    }
    updateInputs();
}

window.toggleHalteMode = function() {
    if (!map) return;

    isHalteMode = !isHalteMode;
    const btn = document.getElementById('btnModeHalte');
    const text = document.getElementById('textMode');
    
    if (isHalteMode) {
        if(btn) btn.classList.replace('bg-gray-700', 'bg-emerald-600');
        if(text) text.innerText = "Mode: Tambah Halte (Klik Peta)";
        if(map) map.getContainer().style.cursor = 'crosshair'; 
    } else {
        if(btn) btn.classList.replace('bg-emerald-600', 'bg-gray-700');
        if(text) text.innerText = "Mode: Gambar Jalur";
        if(map) map.getContainer().style.cursor = ''; 
    }
};

function addHalteMarker(latlng, nama = "") {
    if (!map) return;

    let lat = parseFloat(latlng.lat || latlng[0]);
    let lng = parseFloat(latlng.lng || latlng[1]);

    const marker = L.marker([lat, lng], {draggable: true}).addTo(map);
    
    const popupContent = document.createElement('div');
    popupContent.innerHTML = `
        <div class="text-black p-1 min-w-[200px]">
            <label class="block text-xs font-bold mb-1">Nama Halte:</label>
            <input type="text" class="border border-gray-300 p-1.5 rounded w-full text-xs mb-2 input-nama-halte outline-none" 
                   value="${nama}" placeholder="Nama Halte">
            <button type="button" class="btn-hapus-marker bg-red-500 hover:bg-red-600 text-white text-[10px] px-2 py-1.5 rounded w-full">Hapus</button>
        </div>
    `;

    const inputNama = popupContent.querySelector('.input-nama-halte');
    inputNama.onkeyup = function() { marker.nama_halte = this.value; updateInputs(); };

    const btnHapus = popupContent.querySelector('.btn-hapus-marker');
    btnHapus.onclick = function() { 
        if (map) map.removeLayer(marker); 
        markers = markers.filter(m => m !== marker); 
        updateInputs(); 
    };

    marker.bindPopup(popupContent);
    marker.nama_halte = nama; 
    
    marker.on('dragend', function() { updateInputs(); });

    markers.push(marker);
    updateInputs();
}

function updateInputs() {
    const inputGeo = document.getElementById('inputGeojson');
    if (inputGeo) {
        if(polyline && latlngs.length > 0) {
            inputGeo.value = JSON.stringify(polyline.toGeoJSON().geometry);
        } else {
            inputGeo.value = '';
        }
    }

    const inputHalte = document.getElementById('inputDataHalte');
    if(inputHalte) {
        const dataHalte = markers.map((m, index) => ({
            nama: m.nama_halte || "",
            lat: m.getLatLng().lat,
            lng: m.getLatLng().lng,
            urutan: index + 1
        }));
        inputHalte.value = JSON.stringify(dataHalte);
    }
}

window.clearMap = function() {
    if (typeof map === 'undefined' || map === null) return;
    
    if (polyline) {
        map.removeLayer(polyline);
        polyline = null;
    }
    
    latlngs = [];
    
    if (markers.length > 0) {
        markers.forEach(function(m) {
            map.removeLayer(m);
        });
        markers = [];
    }
    
    updateInputs();
};

window.resetAll = function() {
    window.clearMap();
    
    if(isHalteMode) toggleHalteMode();

    const form = document.getElementById('ruteForm');
    if(form) {
        form.reset();
        form.action = '/route';
    }
    
    const formMethod = document.getElementById('formMethod');
    if(formMethod) formMethod.value = 'POST';
    
    const formTitle = document.getElementById('formTitle');
    if(formTitle) formTitle.innerHTML = '<span>📍</span> Gambar Rute Baru';
    
    updateInputs();

    const selectTrans = document.getElementById('inputTransportasi');
    if(selectTrans) {
        for (let i = 0; i < selectTrans.options.length; i++) {
            if (selectTrans.options[i].text.includes("(Saat Ini)")) {
                selectTrans.remove(i);
                break; 
            }
        }
        selectTrans.selectedIndex = 0; 
    }

    const msgError = document.getElementById('msgErrorTransportasi');
    if (msgError) {
        msgError.style.display = 'block';
    }
};

window.toggleForm = function(action) {
    const formSec = document.getElementById('formSection');
    if (!formSec) return;
    
    if (action === 'create') {
        resetAll();
        formSec.classList.remove('hidden', 'max-h-0', 'opacity-0');
        formSec.classList.add('max-h-[2000px]', 'opacity-100');
        setTimeout(() => { if (map) map.invalidateSize(); }, 500);

    } else if (action === 'open') { 
        formSec.classList.remove('hidden', 'max-h-0', 'opacity-0');
        formSec.classList.add('max-h-[2000px]', 'opacity-100');
        setTimeout(() => { if (map) map.invalidateSize(); }, 500);

    } else { 
        resetAll(); 
        formSec.classList.remove('max-h-[2000px]', 'opacity-100');
        formSec.classList.add('max-h-0', 'opacity-0');
    }
};

window.editRute = function (data) {
    resetAll();
    
    window.toggleForm('open');
    document.getElementById('formSection').scrollIntoView({ behavior: 'smooth', block: 'center' });

    document.getElementById('ruteForm').action = '/route/' + data.id_rute;
    document.getElementById('formTitle').innerHTML = `<span>✏️</span> Edit Rute: ${data.nama_rute}`;
    document.getElementById('formMethod').value = 'PUT';

    document.getElementById('inputNama').value = data.nama_rute;
    document.getElementById('inputDeskripsi').value = data.deskripsi || '';

    const selectTrans = document.getElementById('inputTransportasi');
    const msgError = document.getElementById('msgErrorTransportasi');

    if (msgError) msgError.style.display = 'none';

    if (selectTrans) {
        let exists = Array.from(selectTrans.options).some(opt => opt.value == data.id_transportasi);
        
        if (!exists && data.transportasi) {
            const option = document.createElement("option");
            option.value = data.id_transportasi;
            option.text = data.transportasi.nama + " (Saat Ini)"; 
            option.selected = true;
            selectTrans.add(option);
        } else {
            selectTrans.value = data.id_transportasi;
        }
    }
    
    setTimeout(() => {
        loadDataToMap(data.jalur_geojson, data.halte);
    }, 100);
};

function loadDataToMap(geojsonString, dataHalte) {
    if (!map) return;

    if (geojsonString) {
        try {
            const geometry = JSON.parse(geojsonString);
            const layer = L.geoJSON(geometry).getLayers()[0];
            if (layer) {
                latlngs = layer.getLatLngs(); 
                polyline = L.polyline(latlngs, {color: '#3b82f6', weight: 6, opacity: 0.9}).addTo(map);
                map.fitBounds(polyline.getBounds());
            }
        } catch (e) { console.error(e); }
    }

    if (dataHalte && Array.isArray(dataHalte)) {
        dataHalte.forEach((h, index) => {
            let rawLat = h.latitude || h.lat;
            let rawLng = h.longitude || h.longtitude || h.lng; 
            let lat = parseFloat(rawLat);
            let lng = parseFloat(rawLng);

            if (!isNaN(lat) && !isNaN(lng)) {
                addHalteMarker([lat, lng], h.nama_halte);
            }
        });
    }

    updateInputs();
}

function validateMapBeforeSubmit(e) {
    const geojsonInput = document.getElementById('inputGeojson').value;
    if (!geojsonInput) {
        e.preventDefault();
        openErrorModal("⚠️ Jalur rute belum digambar di peta!");
    }
}