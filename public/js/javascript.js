function startApp() {
    const welcomeScreen = document.getElementById('welcomeScreen');
    welcomeScreen.classList.add('welcome-fade-out');

    setTimeout(() => {
        const topBar = document.getElementById('topBar');
        const bottomSheet = document.getElementById('bottomSheet');

        topBar.classList.remove('ui-hidden');
        topBar.classList.add('ui-active');
        
        bottomSheet.classList.remove('ui-hidden');
        bottomSheet.classList.add('ui-active');
    }, 300);

    setTimeout(() => {
        welcomeScreen.remove();
    }, 800);
}

document.addEventListener('DOMContentLoaded', () => {
    
    const map = L.map('map', { zoomControl: false }).setView([-6.9175, 107.6191], 13);
    
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { 
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const routeLayers = L.layerGroup().addTo(map); 
    const stopLayers = L.layerGroup().addTo(map);  
    
    let selectedRouteId = null;
    
    const routesById = {}; 

    const Sheet = setupBottomSheet();

    const searchInput = document.getElementById('searchInput');
    const defaultContent = document.getElementById('defaultContent');
    const searchContent = document.getElementById('searchContent');
    const searchResultsList = document.getElementById('searchResultsList'); 

    let currentMode = 'default';
    let animationTimeout;
    let debounceTimeout;

    function loadMapRoutes() {
        console.log("Loading routes...");
        fetch('/api/routes')
            .then(res => res.json())
            .then(data => {
                if (!Array.isArray(data)) return;

                data.forEach(route => {
                    if (route.path && route.path.length > 0) {
                        
                        const polyline = L.polyline(route.path, {
                            color: route.color || '#3b82f6',
                            weight: 5,
                            opacity: 0.8,
                            lineCap: 'round'
                        }).addTo(routeLayers);

                        routesById[route.id] = {
                            data: route,
                            polyline: polyline
                        };

                        polyline.on('click', (e) => {
                            L.DomEvent.stopPropagation(e);
                            if (selectedRouteId === route.id) {
                                resetMapSelection();
                            } else {
                                selectRoute(route, polyline);
                            }
                        });
                    }
                });
            })
            .catch(err => console.error("Gagal load rute peta:", err));
    }

    function selectRoute(route, polylineLayer) {
        selectedRouteId = route.id;

        routeLayers.eachLayer(layer => {
            if (layer === polylineLayer) {
                layer.setStyle({ opacity: 1.0, weight: 9, interactive: true });
                layer.bringToFront(); 
            } else {
                layer.setStyle({ opacity: 0, interactive: false });
            }
        });

        map.fitBounds(polylineLayer.getBounds(), { padding: [50, 50] });
        fetchRouteAndShowInSheet(route.id, route.color);
    }

    function resetMapSelection() {
        selectedRouteId = null;

        routeLayers.eachLayer(layer => {
            layer.setStyle({ opacity: 0.8, weight: 5, interactive: true });
        });

        stopLayers.clearLayers();
        searchInput.value = '';
        currentMode = 'default';
        switchContent(false);
        Sheet.collapse();
        map.flyTo([-6.9175, 107.6191], 13);
    }

    function fetchRouteAndShowInSheet(id, color) {
        fetch(`/api/route-detail/${id}`)
            .then(res => res.json())
            .then(data => {
                stopLayers.clearLayers();
                if (data.stops && data.stops.length > 0) {
                    data.stops.forEach(stop => {
                        const marker = L.circleMarker([stop.lat, stop.lng], {
                            radius: 8, fillColor: '#ffffff', color: color, weight: 3, opacity: 1, fillOpacity: 1
                        }).addTo(stopLayers);
                        marker.bindPopup(`<b>${stop.name}</b>`);
                    });
                }

                let imageSrc = 'img/menu-transport.svg';
                if(data.transport_type && (data.transport_type.toLowerCase().includes('bus') || data.transport_type.toLowerCase().includes('damri'))) {
                    imageSrc = 'img/menu-tutorial.svg';
                }

                const singleResult = [{
                    id: data.id,
                    name: data.name,
                    desc: data.desc, 
                    transport_name: data.transport_type,
                    price: data.price,
                    image: imageSrc 
                }];

                renderResults(singleResult);
                
                currentMode = 'search';
                switchContent(true); 
                Sheet.expand(); 
            })
            .catch(err => console.error("Error detail rute:", err));
    }

    loadMapRoutes();

    function renderResults(results) {
        searchResultsList.innerHTML = '';

        if (!Array.isArray(results) || results.length === 0) {
            searchResultsList.innerHTML = `
                <div class="flex flex-col items-center justify-center pt-10 text-gray-400">
                    <p class="text-sm">Rute tidak ditemukan</p>
                </div>`;
            return;
        }

        results.forEach(item => {
            const img = item.image ? item.image : 'img/menu-transport.svg';
            const itemEl = document.createElement('div');
            
            let streetListHtml = '';
            if (item.desc && item.desc.length > 0) {
                const streets = item.desc.split(/[\-\,]+/).map(s => s.trim()).filter(s => s.length > 0);
                
                if (streets.length > 0) {
                    streetListHtml += `
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Rincian Jalan</h4>
                            <div class="relative pl-2">
                                <div class="absolute left-[5px] top-2 bottom-2 w-0.5 bg-gray-200"></div>
                                <div class="space-y-3">`;
                                
                    streets.forEach(street => {
                        streetListHtml += `
                            <div class="flex items-start relative">
                                <div class="w-3 h-3 rounded-full bg-gray-300 border-2 border-white relative z-10 shrink-0 mt-0.5"></div>
                                <p class="ml-3 text-sm text-gray-600 leading-tight">${street}</p>
                            </div>
                        `;
                    });

                    streetListHtml += `
                                </div>
                            </div>
                        </div>
                    `;
                }
            }

            itemEl.className = "relative z-10 flex flex-col p-4 border-b border-gray-100 bg-white hover:bg-gray-50 transition-colors group";
            
            itemEl.innerHTML = `
                <div class="flex items-start gap-4 cursor-pointer" id="card-click-${item.id}">
                    <div class="relative z-10 bg-white p-1 rounded-2xl shrink-0">
                        <img src="${img}" class="w-[70px] h-[70px] rounded-xl object-cover shadow-sm group-hover:scale-105 transition-transform">
                    </div>
                    <div class="flex flex-col justify-center min-h-[80px] w-full">
                        <h3 class="font-bold text-gray-900 text-[15px] leading-tight mb-1">${item.name}</h3>
                        <div class="flex justify-between items-end w-full">
                            <p class="text-xs text-[#749B95] font-bold">${item.transport_name}</p>
                            <span class="text-[10px] bg-gray-50 px-2 py-1 rounded border border-gray-200 font-medium text-gray-600 shrink-0">${item.price}</span>
                        </div>
                    </div>
                </div>

                ${streetListHtml}
                
                <a href="/route-view/${item.id}" class="mt-4 w-full bg-[#749B95] text-white text-center py-2 rounded-lg text-sm font-medium shadow-sm hover:bg-[#638781] transition-colors">
                    Lihat Detail Lengkap
                </a>
            `;

            const cardArea = itemEl.querySelector(`#card-click-${item.id}`);
            cardArea.addEventListener('click', () => {
                const target = routesById[item.id];
                if (target) {
                    selectRoute(target.data, target.polyline);
                } else {
                    fetchRouteAndShowInSheet(item.id, item.color);
                }
            });

            searchResultsList.appendChild(itemEl);
        });
    }

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.trim();
        clearTimeout(debounceTimeout);

        if (query.length > 0) {
            debounceTimeout = setTimeout(() => {
                fetch(`/api/search?q=${query}`)
                    .then(res => res.json())
                    .then(data => renderResults(data))
                    .catch(err => {
                        console.error(err);
                        renderResults([]);
                    });
            }, 300);

            if (currentMode === 'default') {
                currentMode = 'search';
                switchContent(true); 
                Sheet.expand();
            }

        } else if (query.length === 0) {
            currentMode = 'default';
            switchContent(false); 
            Sheet.collapse();
            resetMapSelection(); 
        }
    });

    function switchContent(showSearch) {
        clearTimeout(animationTimeout);
        
        if (showSearch) {
            defaultContent.classList.add('hidden');
            searchContent.classList.remove('hidden');
            requestAnimationFrame(() => { 
                searchContent.style.opacity = '1'; 
                defaultContent.style.opacity = '0';
            });
        } else {
            searchContent.style.opacity = '0';
            animationTimeout = setTimeout(() => {
                searchContent.classList.add('hidden');
                defaultContent.classList.remove('hidden');
                requestAnimationFrame(() => { 
                    defaultContent.style.opacity = '1'; 
                });
            }, 300);
        }
    }

    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => {
                b.classList.remove('bg-teal-700', 'text-white', 'border-transparent');
                b.classList.add('bg-white', 'text-teal-700', 'border-teal-100');
            });
            this.classList.remove('bg-white', 'text-teal-700', 'border-teal-100');
            this.classList.add('bg-teal-700', 'text-white', 'border-transparent');
        });
    });
});

function setupBottomSheet() {
    const sheet = document.getElementById('bottomSheet');
    const handle = document.getElementById('sheetHandle');
    const content = document.getElementById('sheetContent');
    const minHeight = 12; const maxHeight = 85; 
    let startY = 0; let startHeight = 0; let isDragging = false;

    const updateContentVisibility = (currentVh) => {
        if (currentVh > 25) {
            content.classList.add('show');
            content.style.overflowY = 'auto';
        } else {
            content.classList.remove('show');
            content.style.overflowY = 'hidden';
            content.scrollTop = 0;
        }
    };

    const expand = () => {
        sheet.classList.add('sheet-transition');
        sheet.style.height = `${maxHeight}vh`;
        sheet.classList.add('rounded-t-3xl');
        updateContentVisibility(maxHeight);
    }

    const collapse = () => {
        sheet.classList.add('sheet-transition');
        sheet.style.height = `${minHeight}vh`;
        updateContentVisibility(minHeight);
    }

    handle.addEventListener('touchstart', (e) => {
        isDragging = true; startY = e.touches[0].clientY;
        const currentHeightPx = sheet.getBoundingClientRect().height;
        startHeight = (currentHeightPx / window.innerHeight) * 100;
        sheet.classList.remove('sheet-transition');
    }, { passive: true });

    window.addEventListener('touchmove', (e) => {
        if (!isDragging) return;
        const currentY = e.touches[0].clientY;
        const deltaY = startY - currentY;
        const deltaVh = (deltaY / window.innerHeight) * 100;
        let newHeight = startHeight + deltaVh;
        if (newHeight < minHeight) newHeight = minHeight;
        if (newHeight > maxHeight) newHeight = maxHeight;
        sheet.style.height = `${newHeight}vh`;
        updateContentVisibility(newHeight);
    }, { passive: false });

    window.addEventListener('touchend', () => {
        if (!isDragging) return;
        isDragging = false;
        const currentHeightPx = sheet.getBoundingClientRect().height;
        const currentVh = (currentHeightPx / window.innerHeight) * 100;
        if (currentVh > 30) expand(); else collapse();
    });

    return { expand, collapse };
}