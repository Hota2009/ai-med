<?php
require_once dirname(dirname(dirname(__FILE__))) . '/config/config.php';
requireLogin();

$user = getCurrentUser();

// Sample data for hospitals and pharmacies in Egypt
$healthcareFacilities = [
    'hospitals' => [
        [
            'name' => 'مستشفى القصر العيني',
            'address' => 'القصر العيني، القاهرة',
            'phone' => '0223655123',
            'lat' => 30.0333,
            'lng' => 31.2333,
            'type' => 'hospital',
            'rating' => 4.5,
            'emergency' => true,
            'specialties' => ['عام', 'جراحات', 'طوارئ', 'عناية مركزة']
        ],
        [
            'name' => 'مستشفى 57357 لعلاج سرطان الأطفال',
            'address' => 'مصر الجديدة، القاهرة',
            'phone' => '0225840500',
            'lat' => 30.0833,
            'lng' => 31.3333,
            'type' => 'hospital',
            'rating' => 4.8,
            'emergency' => true,
            'specialties' => ['أورام أطفال', 'أمراض دم', 'علاج كيماوي']
        ],
        [
            'name' => 'مستشفى دار الفؤاد',
            'address' => 'التجمع الخامس، القاهرة',
            'phone' => '0226170000',
            'lat' => 30.0167,
            'lng' => 31.4225,
            'type' => 'hospital',
            'rating' => 4.6,
            'emergency' => true,
            'specialties' => ['قلب', 'عظام', 'مسالك بولية', 'نساء وتوليد']
        ],
        [
            'name' => 'مستشفى مصر الدولي',
            'address' => 'مصر الجديدة، القاهرة',
            'phone' => '0226168000',
            'lat' => 30.0833,
            'lng' => 31.3333,
            'type' => 'hospital',
            'rating' => 4.4,
            'emergency' => true,
            'specialties' => ['عيون', 'أنف وأذن وحنجرة', 'بصريات']
        ],
        [
            'name' => 'مستشفى الملك عبدالعزيز',
            'address' => 'حي المربع، الرياض',
            'phone' => '0114655000',
            'lat' => 24.6419,
            'lng' => 46.7128,
            'type' => 'hospital',
            'rating' => 4.0
        ]
    ],
    'pharmacies' => [
        [
            'name' => 'صيدلية النهدي',
            'address' => 'شارع العليا العام، الرياض',
            'phone' => '920000222',
            'lat' => 24.7139,
            'lng' => 46.6752,
            'type' => 'pharmacy',
            'open' => true
        ],
        [
            'name' => 'صيدلية الدواء',
            'address' => 'حي النخيل، الرياض',
            'phone' => '920008877',
            'lat' => 24.7245,
            'lng' => 46.6621,
            'type' => 'pharmacy',
            'open' => true
        ],
        [
            'name' => 'صيدلية العزبي',
            'address' => 'ميدان التحرير، القاهرة',
            'phone' => '0225796500',
            'lat' => 30.0444,
            'lng' => 31.2357,
            'type' => 'pharmacy',
            'open_24_7' => true,
            'delivery' => true,
            'chain' => 'العزبي'
        ],
        [
            'name' => 'صيدلية صيدناوي',
            'address' => 'مدينة نصر، القاهرة',
            'phone' => '0224028000',
            'lat' => 30.0626,
            'lng' => 31.3337,
            'type' => 'pharmacy',
            'open_24_7' => true,
            'delivery' => true,
            'chain' => 'صيدناوي'
        ],
        [
            'name' => 'صيدلية إسعاف',
            'address' => 'المعادي، القاهرة',
            'phone' => '0225200500',
            'lat' => 29.9609,
            'lng' => 31.2625,
            'type' => 'pharmacy',
            'open_24_7' => true,
            'delivery' => true,
            'emergency' => true
        ],
        [
            'name' => 'صيدلية 24 ساعة',
            'address' => 'حي السويدي، الرياض',
            'phone' => '920006666',
            'lat' => 24.6512,
            'lng' => 46.7003,
            'type' => 'pharmacy',
            'open' => false
        ]
    ]
];

// Get user's location if available
$userLocation = [
    'lat' => 24.7136,  // Default to Riyadh coordinates
    'lng' => 46.6753,
    'hasLocation' => false
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الخدمات الطبية القريبة - <?php echo SITE_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            direction: rtl;
        }
        .navbar-brand, .nav-link, h1, h2, h3, h4, h5, h6 {
            font-family: 'Tajawal', sans-serif;
            font-weight: 700;
        }
    </style>
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <style>
        #map { 
            height: 500px; 
            border-radius: 8px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            font-family: 'Tajawal', sans-serif;
        }
        
        /* Custom marker styles */
        .marker {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            color: white;
            font-size: 16px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            border: 2px solid white;
        }
        
        .marker i {
            margin-top: 2px;
        }
        
        /* Popup styling */
        .leaflet-popup-content {
            margin: 12px 16px;
            line-height: 1.5;
        }
        
        .leaflet-popup-content h6 {
            color: #2c3e50;
            font-weight: 700;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            #map {
                height: 400px;
                margin-bottom: 1.5rem;
            }
        }
        .facility-card {
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 15px;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .facility-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .facility-card.hospital {
            border-right: 4px solid #dc3545;
        }
        .facility-card.pharmacy {
            border-right: 4px solid #0d6efd;
        }
        .facility-type {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255,255,255,0.9);
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        .hospital .facility-type {
            color: #dc3545;
        }
        .pharmacy .facility-type {
            color: #0d6efd;
        }
        .facility-distance {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .facility-rating {
            color: #ffc107;
        }
        .facility-open {
            color: #198754;
            font-weight: bold;
        }
        .facility-closed {
            color: #dc3545;
        }
        .facility-actions {
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 10px;
        }
        .nav-pills .nav-link.active {
            font-weight: bold;
        }
        .search-box {
            position: relative;
            margin-bottom: 20px;
        }
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .search-box input {
            padding-right: 15px;
            padding-left: 40px;
        }
        .filter-buttons .btn {
            margin-left: 5px;
            margin-bottom: 10px;
        }
        .location-btn {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 1000;
            background: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.2);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include dirname(dirname(dirname(__FILE__))) . '/includes/navbar.php'; ?>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-0">
                    <i class="fas fa-map-marker-alt text-primary me-2"></i> الخدمات الطبية القريبة
                </h1>
                <p class="text-muted mb-0">ابحث عن المستشفيات والصيدليات القريبة من موقعك</p>
            </div>
            <div>
                <button id="getLocationBtn" class="btn btn-outline-primary">
                    <i class="fas fa-location-arrow me-1"></i> تحديد موقعي
                </button>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن مستشفى أو صيدلية...">
                        </div>
                        
                        <div class="filter-buttons mb-3">
                            <button class="btn btn-sm btn-outline-primary active filter-btn" data-filter="all">الكل</button>
                            <button class="btn btn-sm btn-outline-danger filter-btn" data-filter="hospital">المستشفيات</button>
                            <button class="btn btn-sm btn-outline-primary filter-btn" data-filter="pharmacy">الصيدليات</button>
                        </div>
                        
                        <div id="facilitiesList" class="overflow-auto" style="max-height: 600px;">
                            <!-- Facilities will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div id="map"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Facility Details Modal -->
    <div class="modal fade" id="facilityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="facilityModalLabel">تفاصيل المنشأة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="facilityModalBody">
                    <!-- Facility details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                    <a href="#" id="directionsBtn" class="btn btn-primary" target="_blank">
                        <i class="fas fa-directions me-1"></i> اتجاهات
                    </a>
                    <a href="tel:" id="callBtn" class="btn btn-success">
                        <i class="fas fa-phone me-1"></i> اتصل
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize map centered on Egypt
        const map = L.map('map').setView([26.8206, 30.8025], 6);
        
        // Add OpenStreetMap tiles with Arabic labels
        // Add OpenStreetMap tiles with Arabic labels
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
            tileSize: 512,
            zoomOffset: -1
        }).addTo(map);
        
        // Create marker clusters
        const markers = L.markerClusterGroup();
        const userMarker = L.marker([0, 0], {
            icon: L.divIcon({
                html: '<i class="fas fa-map-marker-alt fa-2x text-danger"></i>',
                iconSize: [30, 30],
                iconAnchor: [15, 30],
                className: 'user-location-marker'
            })
        });
        
        // Add user location marker if available
        let userLocation = {
            lat: <?php echo $userLocation['lat']; ?>,
            lng: <?php echo $userLocation['lng']; ?>,
            hasLocation: <?php echo $userLocation['hasLocation'] ? 'true' : 'false'; ?>
        };
        
        // Sample data (in a real app, this would come from PHP/API)
        const facilities = <?php echo json_encode(array_merge($healthcareFacilities['hospitals'], $healthcareFacilities['pharmacies'])); ?>;
        
        // Add markers for each facility with custom styling
        facilities.forEach(facility => {
            // Custom icon based on facility type and emergency status
            let iconClass = facility.type === 'hospital' ? 'fa-hospital' : 'fa-pills';
            let iconColor = '#dc3545'; // Red for hospitals
            
            if (facility.type === 'pharmacy') {
                iconColor = '#198754'; // Green for pharmacies
                if (facility.emergency) {
                    iconColor = '#fd7e14'; // Orange for emergency pharmacies
                }
            } else if (facility.emergency) {
                iconClass = 'fa-ambulance';
            }
            
            const marker = L.marker([facility.lat, facility.lng], {
                icon: L.divIcon({
                    html: `<div class="marker ${facility.type}" style="background-color: ${iconColor};">
                             <i class="fas ${iconClass}"></i>
                           </div>`,
                    iconSize: [36, 36],
                    iconAnchor: [18, 36],
                    popupAnchor: [0, -36],
                    className: 'marker-icon'
                })
            }).addTo(map);
            
            // Add popup with facility info
            const specialties = facility.specialties ? 
                `<p class="mb-1 small"><i class="fas fa-stethoscope me-1"></i> ${facility.specialties.join('، ')}</p>` : '';
                
            const emergencyBadge = facility.emergency ? 
                '<span class="badge bg-danger mb-1"><i class="fas fa-ambulance me-1"></i> طوارئ 24 ساعة</span><br>' : '';
                
            const rating = facility.rating ? 
                `<p class="mb-1 small"><i class="fas fa-star text-warning"></i> ${facility.rating}/5</p>` : '';
                
            const directionsUrl = `https://www.google.com/maps/dir/?api=1&destination=${facility.lat},${facility.lng}`;
            
            marker.bindPopup(`
                <div style="min-width: 250px;">
                    <h6 class="mb-1 fw-bold">${facility.name}</h6>
                    ${emergencyBadge}
                    <p class="mb-1 small"><i class="fas fa-map-marker-alt me-1"></i> ${facility.address}</p>
                    <p class="mb-1 small"><i class="fas fa-phone me-1"></i> <a href="tel:${facility.phone}" class="text-decoration-none">${facility.phone}</a></p>
                    ${specialties}
                    ${rating}
                    <div class="d-flex gap-2 mt-2">
                        <a href="tel:${facility.phone}" class="btn btn-sm btn-success flex-grow-1">
                            <i class="fas fa-phone-alt me-1"></i> اتصل
                        </a>
                        <a href="${directionsUrl}" target="_blank" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="fas fa-directions me-1"></i> خريطة
                        </a>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary w-100 mt-1 btn-details" data-facility='${JSON.stringify(facility)}'>
                        <i class="fas fa-info-circle me-1"></i> المزيد من التفاصيل
                    </button>
                </div>
            `);
            markers.addLayer(marker);
        });
        
        map.addLayer(markers);
        
        // Add user location to map if available
        if (userLocation.hasLocation) {
            userMarker.setLatLng([userLocation.lat, userLocation.lng]).addTo(map);
            map.setView([userLocation.lat, userLocation.lng], 14);
        }
        
        // Get user's current location
        document.getElementById('getLocationBtn').addEventListener('click', function() {
            if (navigator.geolocation) {
                const btn = this;
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> جاري التحديد...';
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                            hasLocation: true
                        };
                        
                        // Update user marker
                        userMarker.setLatLng([userLocation.lat, userLocation.lng]).addTo(map);
                        map.setView([userLocation.lat, userLocation.lng], 14);
                        
                        // Update facilities list with distances
                        updateFacilitiesList(facilities);
                        
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    },
                    function(error) {
                        console.error('Error getting location:', error);
                        alert('فشل في تحديد الموقع. يرجى التأكد من تفعيل خدمة الموقع والمحاولة مرة أخرى.');
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                alert('متصفحك لا يدعم خاصية تحديد الموقع. يرجى استخدام متصفح حديث.');
            }
        });
        
        // Filter facilities
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filter = this.getAttribute('data-filter');
                updateFacilitiesList(facilities, filter);
            });
        });
        
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const filter = document.querySelector('.filter-btn.active').getAttribute('data-filter');
            updateFacilitiesList(facilities, filter, searchTerm);
        });
        
        // Initialize facilities list
        updateFacilitiesList(facilities);
        
        // Function to update facilities list
        function updateFacilitiesList(facilities, filter = 'all', searchTerm = '') {
            const facilitiesList = document.getElementById('facilitiesList');
            facilitiesList.innerHTML = '';
            
            // Filter facilities
            let filteredFacilities = [...facilities];
            
            if (filter !== 'all') {
                filteredFacilities = filteredFacilities.filter(f => f.type === filter);
            }
            
            if (searchTerm) {
                filteredFacilities = filteredFacilities.filter(f => 
                    f.name.toLowerCase().includes(searchTerm) || 
                    f.address.toLowerCase().includes(searchTerm)
                );
            }
            
            // Calculate distances if user location is available
            if (userLocation.hasLocation) {
                filteredFacilities.forEach(facility => {
                    facility.distance = calculateDistance(
                        userLocation.lat, 
                        userLocation.lng, 
                        facility.lat, 
                        facility.lng
                    );
                });
                
                // Sort by distance
                filteredFacilities.sort((a, b) => a.distance - b.distance);
            }
            
            // Display facilities
            if (filteredFacilities.length === 0) {
                facilitiesList.innerHTML = `
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-1"></i> لا توجد منشآت متطابقة مع بحثك
                    </div>
                `;
                return;
            }
            
            filteredFacilities.forEach(facility => {
                const facilityEl = document.createElement('div');
                facilityEl.className = `facility-card card mb-2 ${facility.type}`;
                facilityEl.innerHTML = `
                    <div class="card-body position-relative">
                        <span class="facility-type">
                            <i class="fas fa-${facility.type === 'hospital' ? 'hospital' : 'pills'} me-1"></i>
                            ${facility.type === 'hospital' ? 'مستشفى' : 'صيدلية'}
                        </span>
                        <h5 class="card-title mb-1">${facility.name}</h5>
                        <p class="card-text text-muted small mb-1">
                            <i class="fas fa-map-marker-alt me-1"></i> ${facility.address}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-phone-alt text-success me-1"></i>
                                <a href="tel:${facility.phone}" class="text-decoration-none">${facility.phone}</a>
                            </div>
                            ${facility.distance ? 
                                `<span class="badge bg-light text-dark">
                                    <i class="fas fa-location-arrow me-1"></i> ${facility.distance.toFixed(1)} كم
                                </span>` : ''
                            }
                        </div>
                        ${facility.rating ? `
                            <div class="mt-2">
                                ${getRatingStars(facility.rating)}
                                <span class="text-muted small">(${facility.rating})</span>
                            </div>
                        ` : ''}
                        ${facility.open !== undefined ? `
                            <div class="mt-2">
                                <span class="${facility.open ? 'facility-open' : 'facility-closed'}">
                                    <i class="fas fa-${facility.open ? 'door-open' : 'door-closed'} me-1"></i>
                                    ${facility.open ? 'مفتوح الآن' : 'مغلق حالياً'}
                                </span>
                            </div>
                        ` : ''}
                        <div class="facility-actions mt-2">
                            <button class="btn btn-sm btn-outline-primary btn-details" data-facility='${JSON.stringify(facility).replace(/'/g, "\\'")}'>
                                <i class="fas fa-info-circle me-1"></i> التفاصيل
                            </button>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=${facility.lat},${facility.lng}" 
                               target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-directions me-1"></i> اتجاهات
                            </a>
                        </div>
                    </div>
                `;
                
                facilitiesList.appendChild(facilityEl);
            });
            
            // Add event listeners to details buttons
            document.querySelectorAll('.btn-details').forEach(btn => {
                btn.addEventListener('click', function() {
                    const facility = JSON.parse(this.getAttribute('data-facility'));
                    showFacilityDetails(facility);
                });
            });
        }
        
        // Function to show facility details in modal
        function showFacilityDetails(facility) {
            const modal = new bootstrap.Modal(document.getElementById('facilityModal'));
            const modalLabel = document.getElementById('facilityModalLabel');
            const modalBody = document.getElementById('facilityModalBody');
            const directionsBtn = document.getElementById('directionsBtn');
            const callBtn = document.getElementById('callBtn');
            
            modalLabel.textContent = facility.name;
            
            let detailsHtml = `
                <div class="mb-3">
                    <p class="mb-1"><i class="fas fa-map-marker-alt text-primary me-2"></i> ${facility.address}</p>
                    <p class="mb-1"><i class="fas fa-phone-alt text-success me-2"></i> ${facility.phone}</p>
                    ${facility.rating ? `
                        <p class="mb-1">
                            <i class="fas fa-star text-warning me-2"></i>
                            ${getRatingStars(facility.rating)} (${facility.rating})
                        </p>
                    ` : ''}
                    ${facility.open !== undefined ? `
                        <p class="mb-0">
                            <i class="fas fa-${facility.open ? 'door-open text-success' : 'door-closed text-danger'} me-2"></i>
                            ${facility.open ? 'مفتوح الآن' : 'مغلق حالياً'}
                        </p>
                    ` : ''}
                </div>
            `;
            
            modalBody.innerHTML = detailsHtml;
            
            // Update buttons
            directionsBtn.href = `https://www.google.com/maps/dir/?api=1&destination=${facility.lat},${facility.lng}`;
            callBtn.href = `tel:${facility.phone}`;
            
            // Show modal
            modal.show();
        }
        
        // Helper function to calculate distance between two coordinates in kilometers
        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Radius of the earth in km
            const dLat = deg2rad(lat2 - lat1);
            const dLon = deg2rad(lon2 - lon1);
            const a = 
                Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) * 
                Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            const distance = R * c; // Distance in km
            return distance;
        }
        
        function deg2rad(deg) {
            return deg * (Math.PI/180);
        }
        
        // Helper function to generate star rating HTML
        function getRatingStars(rating) {
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 >= 0.5;
            let stars = '';
            
            // Full stars
            for (let i = 0; i < fullStars; i++) {
                stars += '<i class="fas fa-star"></i>';
            }
            
            // Half star
            if (hasHalfStar) {
                stars += '<i class="fas fa-star-half-alt"></i>';
            }
            
            // Empty stars
            const emptyStars = 5 - Math.ceil(rating);
            for (let i = 0; i < emptyStars; i++) {
                stars += '<i class="far fa-star"></i>';
            }
            
            return stars;
        }
    });
    </script>
</body>
</html>