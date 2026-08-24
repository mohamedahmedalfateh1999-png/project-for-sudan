/**
 * المنصة الوطنية لتتبع وربط المنتجات الزراعية
 * Interactive Leaflet.js Map Integration
 */

class AgriMapManager {
    constructor(mapElementId = 'national-agri-map') {
        this.elementId = mapElementId;
        this.map = null;
        this.markersLayer = null;
        this.pickerMarker = null;
        this.locations = [];
    }

    init() {
        const el = document.getElementById(this.elementId);
        if (!el) return;

        if (this.map) {
            this.map.remove();
            this.map = null;
        }

        // Initialize Leaflet Map centered on Sudan/Arab agricultural belt
        this.map = L.map(this.elementId, {
            center: [14.5, 33.5],
            zoom: 6,
            zoomControl: false
        });

        // Add Zoom Control on Top-Left (for RTL alignment)
        L.control.zoom({ position: 'topleft' }).addTo(this.map);

        // OpenStreetMap Tile Layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '© OpenStreetMap contributors | المنصة الوطنية للمنتجات الزراعية'
        }).addTo(this.map);

        this.markersLayer = L.layerGroup().addTo(this.map);
        this.loadLocations();
    }

    async loadLocations(filterStateId = null, filterCategory = null) {
        if (!this.map || !this.markersLayer) return;

        this.markersLayer.clearLayers();
        const res = await window.agriApi.getMapLocations();
        this.locations = res.data || [];

        let filtered = this.locations;
        if (filterStateId) {
            // filter by state
        }

        filtered.forEach(loc => {
            const isFarm = loc.type === 'farm';
            const iconHtml = `
                <div class="custom-map-marker ${isFarm ? 'marker-farm' : 'marker-warehouse'}">
                    <i class="fa-solid ${isFarm ? 'fa-tractor' : 'fa-warehouse'}"></i>
                </div>
            `;

            const customIcon = L.divIcon({
                html: iconHtml,
                className: 'custom-leaflet-pin',
                iconSize: [40, 40],
                iconAnchor: [20, 40],
                popupAnchor: [0, -35]
            });

            const marker = L.marker([loc.lat, loc.lng], { icon: customIcon });

            // Popup HTML
            let productsHtml = '';
            if (loc.products && loc.products.length > 0) {
                productsHtml = `
                    <div class="popup-products-list">
                        <div class="popup-sec-title">المحاصيل المتوفرة بالموقع:</div>
                        ${loc.products.map(p => `
                            <div class="popup-product-row">
                                <span class="p-name"><i class="fa-solid fa-seedling text-success"></i> ${p.name}</span>
                                <span class="p-stock badge bg-success-subtle text-success">${p.quantity} ${p.unit}</span>
                                <span class="p-price fw-bold text-dark">${p.price} ج.س</span>
                            </div>
                        `).join('')}
                    </div>
                `;
            } else {
                productsHtml = `<div class="text-muted small my-2">لا توجد محاصيل معروضة حالياً في هذا الموقع.</div>`;
            }

            const popupContent = `
                <div class="agri-map-popup" dir="rtl">
                    <div class="popup-header">
                        <span class="badge ${isFarm ? 'bg-success' : 'bg-primary'} mb-1">${isFarm ? 'مزرعة إنتاجية' : 'مستودع / صوامع'}</span>
                        <h6 class="popup-title">${loc.name}</h6>
                        <div class="popup-subtitle"><i class="fa-regular fa-building me-1"></i> ${loc.company_name}</div>
                    </div>
                    <div class="popup-body">
                        ${loc.area ? `<div class="popup-info-item"><i class="fa-solid fa-ruler-combined"></i> <strong>المساحة:</strong> ${loc.area} فدان</div>` : ''}
                        ${loc.irrigation ? `<div class="popup-info-item"><i class="fa-solid fa-faucet-drip"></i> <strong>نظام الري:</strong> ${loc.irrigation}</div>` : ''}
                        ${loc.address ? `<div class="popup-info-item"><i class="fa-solid fa-location-dot"></i> ${loc.address}</div>` : ''}
                        ${productsHtml}
                    </div>
                    <div class="popup-footer">
                        <button class="btn btn-sm btn-primary w-100" onclick="window.agriApp.filterMarketByLocation('${loc.name}')">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> استعراض منتجات هذا الموقع
                        </button>
                    </div>
                </div>
            `;

            marker.bindPopup(popupContent, { maxWidth: 320 });
            this.markersLayer.addLayer(marker);
        });
    }

    // Mini Map for Product Details View
    initProductMiniMap(elementId, lat, lng, title, company) {
        const el = document.getElementById(elementId);
        if (!el) return;

        el.innerHTML = '';
        const miniMap = L.map(elementId, {
            center: [lat, lng],
            zoom: 9,
            zoomControl: false,
            dragging: false,
            scrollWheelZoom: false
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18
        }).addTo(miniMap);

        const iconHtml = `<div class="custom-map-marker marker-farm"><i class="fa-solid fa-location-dot"></i></div>`;
        const customIcon = L.divIcon({
            html: iconHtml,
            className: 'custom-leaflet-pin',
            iconSize: [36, 36],
            iconAnchor: [18, 36]
        });

        L.marker([lat, lng], { icon: customIcon })
            .addTo(miniMap)
            .bindPopup(`<div dir="rtl" class="p-1"><strong>${title}</strong><br><small>${company}</small></div>`)
            .openPopup();
    }

    // Location Picker for Adding Farms
    initLocationPicker(elementId, latInputId, lngInputId) {
        const el = document.getElementById(elementId);
        if (!el) return;

        el.innerHTML = '';
        const pickerMap = L.map(elementId, {
            center: [14.5, 33.5],
            zoom: 6
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18
        }).addTo(pickerMap);

        let marker = L.marker([14.5, 33.5], { draggable: true }).addTo(pickerMap);

        const updateInputs = (lat, lng) => {
            const latEl = document.getElementById(latInputId);
            const lngEl = document.getElementById(lngInputId);
            if (latEl) latEl.value = lat.toFixed(6);
            if (lngEl) lngEl.value = lng.toFixed(6);
        };

        updateInputs(14.5, 33.5);

        marker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });

        pickerMap.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });
    }
}

window.agriMap = new AgriMapManager();
