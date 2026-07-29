/**
 * Real Estate Booking System - Main JavaScript
 */

$(document).ready(function() {
    // ==================== THEME MANAGEMENT ====================
    const themeToggle = $('.theme-toggle, #themeToggle');
    const htmlElement = $('html');
    const themeIcon = themeToggle.find('i');

    function setTheme(theme) {
        htmlElement.attr('data-theme', theme);
        localStorage.setItem('theme', theme);
        
        if (theme === 'dark') {
            themeIcon.removeClass('bi-moon-stars').addClass('bi-sun');
        } else {
            themeIcon.removeClass('bi-sun').addClass('bi-moon-stars');
        }
    }

    // Initialize theme from localStorage or system preference
    const savedTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    setTheme(savedTheme);

    themeToggle.on('click', function(e) {
        e.preventDefault();
        const currentTheme = htmlElement.attr('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        console.log('Theme toggle clicked. New theme:', newTheme);
        setTheme(newTheme);
    });

    // ==================== BACK TO TOP ====================
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').addClass('visible');
        } else {
            $('#backToTop').removeClass('visible');
        }
    });

    $('#backToTop').click(function() {
        $('html, body').animate({ scrollTop: 0 }, 500);
    });

    // ==================== EMI CALCULATOR ====================
    function calculateEMI() {
        let principal = parseFloat($('#emiLoanAmount').val());
        let rate = parseFloat($('#emiInterestRate').val()) / 12 / 100;
        let tenure = parseInt($('#emiTenure').val()) * 12;

        // Update displays
        $('#emiLoanDisplay').text('₹' + formatINR(principal));
        $('#emiRateDisplay').text($('#emiInterestRate').val() + '%');
        $('#emiTenureDisplay').text($('#emiTenure').val() + ' Years');

        if (rate === 0) {
            let emi = principal / tenure;
            $('#emiMonthly').text('₹' + formatINR(Math.round(emi)));
            $('#emiPrincipal').text('₹' + formatINR(principal));
            $('#emiTotalInterest').text('₹0');
            $('#emiTotalPayment').text('₹' + formatINR(principal));
            return;
        }

        let emi = principal * rate * Math.pow(1 + rate, tenure) / (Math.pow(1 + rate, tenure) - 1);
        let totalPayment = emi * tenure;
        let totalInterest = totalPayment - principal;

        $('#emiMonthly').text('₹' + formatINR(Math.round(emi)));
        $('#emiPrincipal').text('₹' + formatINR(principal));
        $('#emiTotalInterest').text('₹' + formatINR(Math.round(totalInterest)));
        $('#emiTotalPayment').text('₹' + formatINR(Math.round(totalPayment)));
    }

    // Format number as Indian currency format
    function formatINR(num) {
        let str = num.toString();
        let lastThree = str.substring(str.length - 3);
        let otherNumbers = str.substring(0, str.length - 3);
        if (otherNumbers !== '') lastThree = ',' + lastThree;
        return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ',') + lastThree;
    }

    // EMI slider listeners
    $('#emiLoanAmount, #emiInterestRate, #emiTenure').on('input', calculateEMI);
    
    // Initial calculation
    if ($('#emiLoanAmount').length) calculateEMI();

    // ==================== PROPERTY SEARCH & FILTER ====================
    let searchTimer;

    function loadProperties() {
        let formData = {
            search: $('#propertyLocation').val() || $('#searchQuery').val() || '',
            lat: $('#propertyLat').val() || '',
            lng: $('#propertyLng').val() || '',
            radius: $('#searchRadius').val() || '',
            type: $('#filterType').val() || '',
            min_price: $('#filterMinPrice').val() || '',
            max_price: $('#filterMaxPrice').val() || '',
            bedrooms: $('#filterBedrooms').val() || '',
            bathrooms: $('#filterBathrooms').val() || '',
            min_area: $('#filterMinArea').val() || '',
            max_area: $('#filterMaxArea').val() || '',
            status: $('#filterStatus').val() || '',
            sort: $('#sortBy').val() || 'newest',
            city: $('#filterCity').val() || '',
            amenities: []
        };

        // Collect checked amenities
        $('input[name="amenities[]"]:checked').each(function() {
            formData.amenities.push($(this).val());
        });

        // Show loading
        $('#propertyResults').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-3 text-muted">Searching properties...</p></div>');

        $.ajax({
            url: window.SITE_URL + '/properties/search_ajax.php',
            type: 'GET',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success && response.properties.length > 0) {
                    renderProperties(response.properties);
                    $('#resultCount').text(response.total + ' Properties Found');
                } else {
                    $('#propertyResults').html(
                        '<div class="no-results"><i class="bi bi-search d-block"></i>' +
                        '<h5>No properties found</h5><p>Try adjusting your filters</p></div>'
                    );
                    $('#resultCount').text('0 Properties Found');
                }
            },
            error: function() {
                $('#propertyResults').html('<div class="alert alert-danger">Error loading properties. Please try again.</div>');
            }
        });
    }

    function renderProperties(properties) {
        let html = '<div class="row g-4">';
        properties.forEach(function(prop) {
            let imageUrl = prop.image_url || 'https://via.placeholder.com/600x400/1a1a2e/e94560?text=No+Image';
            let statusBadge = '';
            if (prop.featured == 1) statusBadge += '<span class="badge badge-featured me-1">★ Featured</span>';
            if (prop.status === 'Sold') statusBadge += '<span class="badge badge-sold">Sold</span>';
            else if (prop.status === 'Under Construction') statusBadge += '<span class="badge badge-construction">Under Construction</span>';
            else statusBadge += '<span class="badge badge-available">Available</span>';

            html += `
                <div class="col-lg-4 col-md-6 fade-in-up">
                    <div class="property-card">
                        <a href="${window.SITE_URL}/properties/detail.php?id=${prop.id}" class="text-decoration-none">
                            <div class="card-img-wrapper">
                                <img src="${imageUrl}" class="card-img-top" alt="${prop.title}" loading="lazy">
                                <div class="property-badge">${statusBadge}</div>
                            </div>
                        </a>
                        <div class="card-body">
                            <div class="price-tag mb-2">${prop.price_formatted}</div>
                            <h6 class="mb-2"><a href="${window.SITE_URL}/properties/detail.php?id=${prop.id}" class="text-decoration-none" style="color:var(--text-primary)">${prop.title}</a></h6>
                            <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i>${prop.location}</p>
                            <div class="property-meta">
                                ${prop.bedrooms > 0 ? `<span><i class="bi bi-door-open me-1"></i>${prop.bedrooms} Beds</span>` : ''}
                                ${prop.bathrooms > 0 ? `<span><i class="bi bi-droplet me-1"></i>${prop.bathrooms} Baths</span>` : ''}
                                ${prop.area ? `<span><i class="bi bi-aspect-ratio me-1"></i>${prop.area} ${prop.area_unit}</span>` : ''}
                            </div>
                        </div>
                    </div>
                </div>`;
        });
        html += '</div>';
        $('#propertyResults').html(html);
    }

    // Search/filter event listeners
    $('#searchQuery, #propertyLocation').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadProperties, 400);
    });

    $('#filterType, #filterBedrooms, #filterBathrooms, #filterStatus, #sortBy, #filterCity').on('change', loadProperties);
    $('#filterMinPrice, #filterMaxPrice, #filterMinArea, #filterMaxArea').on('change', loadProperties);
    $('input[name="amenities[]"]').on('change', loadProperties);

    // Clear all filters
    $('#clearFilters').on('click', function() {
        $('#searchQuery, #propertyLocation, #propertyLat, #propertyLng').val('');
        $('#filterType, #filterBedrooms, #filterBathrooms, #filterStatus, #filterCity').val('');
        $('#filterMinPrice, #filterMaxPrice, #filterMinArea, #filterMaxArea').val('');
        $('input[name="amenities[]"]').prop('checked', false);
        $('#sortBy').val('newest');
        loadProperties();
    });

    // Trigger initial load on listing page
    if ($('#propertyResults').length) {
        loadProperties();
    }

    // ==================== MAP (MAPPLS / MAPMYINDIA) ====================
    window._pendingMapInit = null;

    window.initPropertyMap = function(lat, lng, title) {
        if (!lat || !lng) {
            console.warn("Map coordinates missing");
            return;
        }
        
        let mapElement = document.getElementById('propertyMap');
        if (!mapElement) return;

        // If Mappls SDK not yet loaded, queue the init
        if (typeof mappls === 'undefined') {
            window._pendingMapInit = { lat: lat, lng: lng, title: title };
            return;
        }

        try {
            var map = new mappls.Map('propertyMap', {
                center: [parseFloat(lat), parseFloat(lng)],
                zoom: 15,
                zoomControl: true,
                location: true
            });

            map.addListener('load', function () {
                var marker = new mappls.Marker({
                    map: map,
                    position: { lat: parseFloat(lat), lng: parseFloat(lng) },
                    fitbounds: false
                });

                if (title) {
                    var infoWindow = new mappls.InfoWindow({
                        map: map,
                        content: '<div style="padding:8px;"><strong>' + title + '</strong></div>',
                        position: { lat: parseFloat(lat), lng: parseFloat(lng) }
                    });
                    // Show popup on marker click
                    marker.addListener('click', function() {
                        infoWindow.open(map);
                    });
                }
            });
        } catch (e) {
            console.error("Mappls map error:", e);
        }
    };

    // Callback when Mappls SDK is ready
    window.mapplsReady = function() {
        if (window._pendingMapInit) {
            var p = window._pendingMapInit;
            window._pendingMapInit = null;
            window.initPropertyMap(p.lat, p.lng, p.title);
        }
        
        let latField = document.getElementById('propertyLat');
        let lngField = document.getElementById('propertyLng');
        if (window._pendingPreviewInit) {
            window.initMapPreview(window._pendingPreviewInit.lat, window._pendingPreviewInit.lng);
            window._pendingPreviewInit = null;
        } else if (latField && lngField && latField.value && lngField.value && document.getElementById('mapPreview')) {
            window.initMapPreview(latField.value, lngField.value);
        } else if (document.getElementById('mapPreview')) {
            window.initMapPreview(null, null); // Show placeholder
        }
    };

    // Wait for Mappls SDK to be defined (fallback if callback parameter is ignored)
    let checkAttempts = 0;
    function pollMappls() {
        if (typeof mappls !== 'undefined') {
            if (typeof window.mapplsReady === 'function') window.mapplsReady();
        } else if (checkAttempts < 50) {
            checkAttempts++;
            setTimeout(pollMappls, 100);
        } else {
            console.warn("Waiting for Mappls SDK to load...");
        }
    }
    // Start polling when DOM is ready
    document.addEventListener('DOMContentLoaded', pollMappls);

    window._previewMap = null;
    window._previewMarker = null;

    window.initMapPreview = function(lat, lng) {
        let mapElement = document.getElementById('mapPreview');
        if (!mapElement) return;

        if (!lat || !lng) {
            mapElement.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 text-muted small"><i class="bi bi-geo-alt me-2"></i> Search and select a location above to view map</div>';
            return;
        }

        if (typeof mappls === 'undefined') {
            window._pendingPreviewInit = { lat: lat, lng: lng };
            return;
        }

        mapElement.innerHTML = ''; // Clear placeholder if any

        try {
            if (!window._previewMap) {
                window._previewMap = new mappls.Map('mapPreview', {
                    center: [parseFloat(lat), parseFloat(lng)],
                    zoom: 15,
                    zoomControl: true,
                    location: true
                });
                window._previewMarker = new mappls.Marker({
                    map: window._previewMap,
                    position: { lat: parseFloat(lat), lng: parseFloat(lng) },
                    fitbounds: false
                });
            } else {
                window._previewMap.setCenter([parseFloat(lat), parseFloat(lng)]);
                window._previewMarker.setPosition({ lat: parseFloat(lat), lng: parseFloat(lng) });
            }
        } catch (e) {
            console.error("Map preview error:", e);
        }
    };

    // Mappls Autocomplete for location search
    window.initAutocomplete = function(inputId) {
        const config = window.MAP_CONFIG;
        if (!config || !config.apiKey) return;
        
        const input = document.getElementById(inputId);
        if (!input) return;

        // Create results container
        const resultsDiv = document.createElement('div');
        resultsDiv.className = 'list-group position-absolute w-100 shadow-lg';
        resultsDiv.style.zIndex = '1060';
        resultsDiv.style.top = '100%';
        input.parentNode.style.position = 'relative';
        input.parentNode.appendChild(resultsDiv);

        let searchTimeout;

        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const text = this.value.trim();
            if (text.length < 3) {
                resultsDiv.innerHTML = '';
                return;
            }

            searchTimeout = setTimeout(async () => {
                try {
                    const url = `https://atlas.mappls.com/api/places/search/json?query=${encodeURIComponent(text)}&region=IND&tokenizeAddress=true`;
                    const response = await fetch(url, {
                        headers: {
                            'Authorization': 'bearer ' + config.apiKey
                        }
                    });
                    const data = await response.json();
                    
                    resultsDiv.innerHTML = '';
                    const results = data.suggestedLocations || data.results || [];
                    if (results.length > 0) {
                        results.slice(0, 5).forEach(place => {
                            const item = document.createElement('a');
                            item.className = 'list-group-item list-group-item-action small';
                            item.href = '#';
                            item.innerText = place.placeName || place.placeAddress || place.place_formatted || place.name || '';
                            
                            item.addEventListener('click', function(e) {
                                e.preventDefault();
                                input.value = place.placeName || place.placeAddress || '';
                                resultsDiv.innerHTML = '';
                                
                                // Fill hidden fields
                                const latField = document.getElementById('propertyLat');
                                const lngField = document.getElementById('propertyLng');
                                if (latField && place.latitude) latField.value = place.latitude;
                                if (lngField && place.longitude) lngField.value = place.longitude;

                                if (place.city) {
                                    const cityField = document.getElementById('propertyCity');
                                    if (cityField) cityField.value = place.city;
                                }
                                if (place.state) {
                                    const stateField = document.getElementById('propertyState');
                                    if (stateField) stateField.value = place.state;
                                }
                                if (place.pincode || place.postalCode) {
                                    const zipField = document.getElementById('propertyZipcode');
                                    if (zipField) zipField.value = place.pincode || place.postalCode;
                                }
                                
                                // Update map preview
                                if (typeof window.initMapPreview === 'function' && place.latitude && place.longitude) {
                                    window.initMapPreview(place.latitude, place.longitude);
                                }
                            });
                            resultsDiv.appendChild(item);
                        });
                    }
                } catch (err) {
                    console.error("Mappls search failed:", err);
                }
            }, 300);
        });

        // Close results on click outside
        document.addEventListener('click', function(e) {
            if (e.target !== input) resultsDiv.innerHTML = '';
        });
    };

    // ==================== PROPERTY COMPARISON ====================
    window.addToCompare = function(propertyId) {
        let compareList = JSON.parse(localStorage.getItem('compareList') || '[]');
        if (compareList.includes(propertyId)) {
            compareList = compareList.filter(id => id !== propertyId);
            showToast('Property removed from comparison', 'warning');
        } else {
            if (compareList.length >= 4) {
                showToast('Maximum 4 properties can be compared', 'danger');
                return;
            }
            compareList.push(propertyId);
            showToast('Property added to comparison', 'success');
        }
        localStorage.setItem('compareList', JSON.stringify(compareList));
        updateCompareCount();
    };

    function updateCompareCount() {
        let count = JSON.parse(localStorage.getItem('compareList') || '[]').length;
        let badge = $('#compareCount');
        if (badge.length) badge.text(count);
    }
    updateCompareCount();

    // ==================== FORM VALIDATION ====================
    // Bootstrap form validation
    document.querySelectorAll('.needs-validation').forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // ==================== IMAGE PREVIEW ====================
    window.previewImages = function(input) {
        let container = document.getElementById('imagePreview');
        if (!container) return;
        container.innerHTML = '';

        if (input.files && input.files.length > 10) {
            alert('Maximum 10 images allowed per property.');
            input.value = '';
            return;
        }

        Array.from(input.files).forEach(function(file, index) {
            let reader = new FileReader();
            reader.onload = function(e) {
                let col = document.createElement('div');
                col.className = 'col-3 mb-2';
                col.innerHTML = `<img src="${e.target.result}" class="img-fluid rounded" style="height:100px;object-fit:cover;width:100%;" alt="Preview ${index + 1}">`;
                container.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    };

    // ==================== TOAST NOTIFICATION ====================
    function showToast(message, type) {
        let toast = $(`<div class="alert alert-${type} alert-dismissible fade show position-fixed" style="top:80px;right:20px;z-index:9999;min-width:300px;">
            ${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`);
        $('body').append(toast);
        setTimeout(() => toast.alert('close'), 3000);
    }

    // ==================== ANIMATION ON SCROLL ====================
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

    // ==================== SIDEBAR TOGGLE (ADMIN) ====================
    $('#sidebarToggle').on('click', function() {
        $('.admin-sidebar').toggleClass('show');
    });
});
