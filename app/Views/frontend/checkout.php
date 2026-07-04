<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container py-5" data-aos="fade-up">
    <h2 class="fw-bold mb-4"><i class="fas fa-lock text-success me-2"></i> Checkout Aman</h2>
    
    <?php if(session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <form action="/checkout/process" method="post" id="checkoutForm">
        <div class="row">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <!-- Alamat Pengiriman -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">1. Alamat Pengiriman</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Penerima</label>
                                <input type="text" class="form-control" name="recipient_name" value="<?= esc(session()->get('name') ?? session()->get('full_name')) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="recipient_phone" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control" rows="3" name="shipping_address" id="shipping_address" required placeholder="Alamat akan terisi otomatis saat Anda memilih lokasi di peta..."><?= old('shipping_address') ?></textarea>
                            </div>

                            <!-- ========== OPENSTREETMAP SECTION ========== -->
                            <div class="col-12">
                                <div class="maps-section mt-2">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px; height:40px;">
                                            <i class="fas fa-map-marker-alt text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0">📍 Pilih Lokasi Pengiriman</h6>
                                            <small class="text-muted">Klik pada peta, geser marker, atau cari lokasi</small>
                                        </div>
                                    </div>

                                    <!-- Search Bar - OpenStreetMap Nominatim -->
                                    <div class="position-relative mb-3">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                                            <input type="text" class="form-control border-start-0 ps-0" id="map-search" placeholder="Cari lokasi... (contoh: Monas, Jakarta)" autocomplete="off">
                                        </div>
                                        <!-- Search Suggestion Dropdown -->
                                        <div id="search-suggestions" class="list-group position-absolute w-100 shadow-lg d-none" style="z-index: 1050; max-height: 250px; overflow-y: auto; border-radius: 8px;"></div>
                                    </div>

                                    <!-- Map Container -->
                                    <div class="position-relative" id="map-wrapper">
                                        <div id="google-map" style="width:100%; height:350px; border-radius:12px; z-index: 1;"></div>
                                        
                                        <!-- Loading Overlay -->
                                        <div id="map-loading" class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center d-none" style="background: rgba(255,255,255,0.85); border-radius:12px; z-index:10;">
                                            <div class="text-center">
                                                <div class="spinner-border text-primary mb-2" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                                <p class="text-muted mb-0 small fw-bold">Mengambil alamat...</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hidden lat/lng fields -->
                                    <input type="hidden" name="latitude" id="latitude" value="<?= old('latitude') ?>">
                                    <input type="hidden" name="longitude" id="longitude" value="<?= old('longitude') ?>">

                                    <!-- Geolocation Button -->
                                    <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                                        <button type="button" class="btn btn-outline-primary rounded-pill px-4" id="btn-geolocation">
                                            <i class="fas fa-crosshairs me-2"></i>📍 Gunakan Lokasi Saya
                                        </button>
                                        <span id="location-status" class="text-muted small"></span>
                                    </div>

                                    <!-- Validation Warning -->
                                    <div id="location-warning" class="alert alert-warning border-0 mt-3 d-none" role="alert">
                                        <i class="fas fa-exclamation-triangle me-2"></i>Silakan pilih lokasi di peta untuk melanjutkan checkout.
                                    </div>
                                </div>
                            </div>
                            <!-- ========== END OPENSTREETMAP SECTION ========== -->

                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">2. Metode Pembayaran</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-check border rounded p-3 text-center cursor-pointer payment-method">
                                    <input class="form-check-input float-none d-none" type="radio" name="payment_method" id="pay1" value="Transfer Bank BCA" checked>
                                    <label class="form-check-label w-100 stretched-link cursor-pointer" for="pay1">
                                        <i class="fas fa-university fs-3 text-primary d-block mb-2"></i>
                                        <strong>Transfer BCA</strong>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check border rounded p-3 text-center cursor-pointer payment-method">
                                    <input class="form-check-input float-none d-none" type="radio" name="payment_method" id="pay2" value="E-Wallet GoPay">
                                    <label class="form-check-label w-100 stretched-link cursor-pointer" for="pay2">
                                        <i class="fas fa-wallet fs-3 text-success d-block mb-2"></i>
                                        <strong>GoPay / OVO</strong>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold border-bottom pb-3 mb-3">Ringkasan Pesanan</h5>
                        
                        <?php foreach($items as $item): ?>
                        <div class="d-flex mb-3">
                            <img src="/uploads/<?= esc($item['product_id']) ?>.jpg" onerror="this.src='https://via.placeholder.com/50'" width="50" height="50" class="rounded me-3" style="object-fit:cover;">
                            <div>
                                <h6 class="m-0 text-truncate" style="max-width: 150px;"><?= esc($item['product_name']) ?></h6>
                                <small class="text-muted"><?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal Produk</span>
                            <span class="fw-bold">Rp <?= number_format($total ?? 0, 0, ',', '.') ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                            <span class="text-muted">Ongkos Kirim</span>
                            <span class="fw-bold">Rp 20.000</span>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="fw-bold mb-0">Total Tagihan</h5>
                            <h4 class="fw-bold text-danger mb-0">Rp <?= number_format(($total ?? 0) + 20000, 0, ',', '.') ?></h4>
                        </div>
                        
                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill" id="btn-checkout">Buat Pesanan Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<style>
    .payment-method:has(input:checked) {
        border-color: var(--primary-color) !important;
        background-color: #eff6ff;
    }
    .maps-section {
        background: linear-gradient(135deg, #f0f9ff 0%, #f5f3ff 100%);
        border: 1px solid #e0e7ff;
        border-radius: 16px;
        padding: 20px;
    }
    #google-map {
        width: 100% !important;
        min-height: 350px !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-radius: 12px;
        border: 1px solid #cbd5e1;
    }
    #map-search:focus {
        box-shadow: none;
        border-color: #86b7fe;
    }
    #search-suggestions {
        top: 100%;
        left: 0;
        z-index: 1050;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
    }
    #search-suggestions .list-group-item {
        cursor: pointer;
        padding: 10px 15px;
        font-size: 0.9rem;
    }
    #search-suggestions .list-group-item:hover {
        background-color: #f1f5f9;
    }
</style>

<script>
// Leaflet Custom Icon Definition
const customIcon = L.icon({
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon-2x.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

let map, marker;
let mapInitialized = false;

function initOSM() {
    console.log("Status: callback initOSM() berhasil dipanggil.");

    // Default center: Indonesia (Jakarta)
    const defaultLat = -6.2088;
    const defaultLng = 106.8456;

    const savedLat = document.getElementById('latitude').value;
    const savedLng = document.getElementById('longitude').value;

    const initialLat = savedLat ? parseFloat(savedLat) : defaultLat;
    const initialLng = savedLng ? parseFloat(savedLng) : defaultLng;

    // Initialize Leaflet Map
    map = L.map('google-map').setView([initialLat, initialLng], 13);

    // OpenStreetMap Tile Layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Create Draggable Marker
    marker = L.marker([initialLat, initialLng], {
        draggable: true,
        icon: customIcon
    }).addTo(map);

    if (savedLat && savedLng) {
        updateLocationStatus('✅ Lokasi terpilih');
    }

    // Drag marker event handler
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        reverseGeocode(position.lat, position.lng);
    });

    // Map click event handler
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        marker.setLatLng(e.latlng);
        reverseGeocode(lat, lng);
    });

    mapInitialized = true;
}

// Reverse Geocoding with Nominatim API
function reverseGeocode(lat, lng) {
    showMapLoading();
    updateLocationStatus('⏳ Mengambil alamat...');

    const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;

    fetch(url, {
        headers: {
            'Accept-Language': 'id-ID,id;q=0.9',
            'User-Agent': 'TokoKita-CI4-Checkout' // User-Agent request as recommended by Nominatim policy
        }
    })
    .then(response => response.json())
    .then(data => {
        hideMapLoading();
        if (data && data.display_name) {
            const address = data.display_name;
            document.getElementById('shipping_address').value = address;
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            updateLocationStatus('✅ Lokasi terpilih');
            hideLocationWarning();
        } else {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            updateLocationStatus('⚠️ Gagal mengambil alamat, silakan isi manual');
        }
    })
    .catch(err => {
        console.error('Error reverse geocoding:', err);
        hideMapLoading();
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        updateLocationStatus('⚠️ Gagal mengambil alamat, silakan isi manual');
    });
}

function showMapLoading() {
    document.getElementById('map-loading').classList.remove('d-none');
}

function hideMapLoading() {
    document.getElementById('map-loading').classList.add('d-none');
}

function updateLocationStatus(text) {
    document.getElementById('location-status').innerHTML = text;
}

function hideLocationWarning() {
    document.getElementById('location-warning').classList.add('d-none');
}

// Nominatim Search Implementation with Debounce
const searchInput = document.getElementById('map-search');
const suggestionsContainer = document.getElementById('search-suggestions');
let searchTimeout;

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const query = this.value.trim();
    if (query.length < 3) {
        suggestionsContainer.innerHTML = '';
        suggestionsContainer.classList.add('d-none');
        return;
    }

    searchTimeout = setTimeout(() => {
        const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id&limit=5&addressdetails=1`;
        
        fetch(url, {
            headers: {
                'Accept-Language': 'id-ID,id;q=0.9',
                'User-Agent': 'TokoKita-CI4-Checkout'
            }
        })
        .then(response => response.json())
        .then(data => {
            suggestionsContainer.innerHTML = '';
            if (data && data.length > 0) {
                data.forEach(item => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'list-group-item list-group-item-action border-0 text-start';
                    option.innerHTML = `<i class="fas fa-map-marker-alt text-muted me-2"></i> ${item.display_name}`;
                    option.addEventListener('click', () => {
                        const lat = parseFloat(item.lat);
                        const lon = parseFloat(item.lon);
                        
                        map.setView([lat, lon], 16);
                        marker.setLatLng([lat, lon]);
                        
                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lon;
                        document.getElementById('shipping_address').value = item.display_name;
                        
                        searchInput.value = item.display_name;
                        suggestionsContainer.classList.add('d-none');
                        
                        updateLocationStatus('✅ Lokasi terpilih');
                        hideLocationWarning();
                    });
                    suggestionsContainer.appendChild(option);
                });
                suggestionsContainer.classList.remove('d-none');
            } else {
                suggestionsContainer.classList.add('d-none');
            }
        })
        .catch(err => {
            console.error('Error fetching search results:', err);
        });
    }, 400);
});

// Close search suggestions when clicking outside
document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
        suggestionsContainer.classList.add('d-none');
    }
});

// Geolocation Handler
document.getElementById('btn-geolocation').addEventListener('click', function() {
    if (!navigator.geolocation) {
        alert('Browser Anda tidak mendukung Geolocation.');
        return;
    }

    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mencari lokasi...';
    updateLocationStatus('⏳ Meminta akses lokasi...');

    navigator.geolocation.getCurrentPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            map.setView([lat, lng], 17);
            marker.setLatLng([lat, lng]);

            reverseGeocode(lat, lng);

            this.disabled = false;
            this.innerHTML = '<i class="fas fa-crosshairs me-2"></i>📍 Gunakan Lokasi Saya';
        },
        (error) => {
            this.disabled = false;
            this.innerHTML = '<i class="fas fa-crosshairs me-2"></i>📍 Gunakan Lokasi Saya';
            
            let msg = 'Gagal mendapatkan lokasi.';
            if (error.code === 1) msg = 'Akses lokasi ditolak. Silakan pilih lokasi manual di peta.';
            if (error.code === 2) msg = 'Lokasi tidak tersedia.';
            if (error.code === 3) msg = 'Timeout mendapatkan lokasi.';

            updateLocationStatus('⚠️ ' + msg);
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
});

// Form validation before checkout
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    const lat = document.getElementById('latitude').value;
    const lng = document.getElementById('longitude').value;
    const addr = document.getElementById('shipping_address').value;

    if (!lat || !lng) {
        e.preventDefault();
        document.getElementById('location-warning').classList.remove('d-none');
        document.querySelector('.maps-section').scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }

    if (!addr.trim()) {
        e.preventDefault();
        alert('Alamat pengiriman wajib diisi.');
        document.getElementById('shipping_address').focus();
        return false;
    }
});

// Initialize OSM Map on DOM Load
document.addEventListener("DOMContentLoaded", function() {
    initOSM();
});
</script>
<?= $this->endSection() ?>
