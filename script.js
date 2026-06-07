const allShopsData = {
    'Restaurants': [
        { name: 'Malek Kitchen & Grill', lat: 34.892, lng: 35.885, img: 'dana/vernon-raineil-cenzon-I2uJU-5ZIGI-unsplash.jpg', rate: '4.8', tags: 'Chicken · Burger · Shawarma', products: [{n:'Malek Meal', p:15000}, {n:'Double Burger', p:8500}] },
        { name: 'VIP Fast Food', lat: 34.881, lng: 35.879, img: 'dana/alimentos-fotogenicos-ypr8LldVVwI-unsplash.jpg', rate: '4.5', tags: 'Pizza · Fries · Combos', products: [{n:'VIP Pizza', p:12000}, {n:'Sandwich', p:6000}] },
        { name: 'Crazy Meal', lat: 34.888, lng: 35.882, img: 'dana/mohammad-fahim-eG4_307Q_0c-unsplash.jpg', rate: '4.8', tags: 'Burger · Shawarma', products: [{n:'Beef Burger', p:15000}, {n:'Shawarma', p:8500}] },
        { name: 'Chef Man', lat: 34.895, lng: 35.890, img: 'dana/mustafa-bashari-ZXQ9m5kgO8Y-unsplash.jpg', rate: '4.5', tags: 'Pizza · Western Meals', products: [{n:'Pizza', p:12000}, {n:'Supreme', p:6000}] }
    ],
    'Pastries': [
        { name: 'Al-Daye\'a Bakery', lat: 34.885, lng: 35.895, img: 'dana/soheil-jalili-NbtYirq9-CU-unsplash.jpg', rate: '4.2', tags: 'Za\'atar · Cheese · Muhammara', products: [{n:'Za\'atar Pie', p:2500}, {n:'Cheese Pie', p:3500}, {n:'Muhammara', p:2500}] },
        { name: 'Al-Shalal Bakery', lat: 34.875, lng: 35.880, img: 'dana/fabrizio-pullara-vHRFraV4U00-unsplash.jpg', rate: '4.2', tags: 'Za\'atar · Cheese', products: [{n:'Meat Pie', p:2500}, {n:'Cheese Pie', p:3500}, {n:'Pizza Pie', p:2500}] }
    ],
    'Nuts & Seeds': [
        { name: 'Al-Anaza Roastery', lat: 34.890, lng: 35.870, img: 'dana/maksim-shutov-pUa1On18Jno-unsplash.jpg', rate: '4.8', tags: 'Pistachios · Seeds · Corn', products: [{n:'Pistachios', p:15000}, {n:'Sunflower Seeds', p:8500}, {n:'Cashews', p:15000}] },
        { name: 'Naqarsh Roastery', lat: 34.880, lng: 35.865, img: 'dana/maddi-bazzocco-UhrHTmVBzzE-unsplash.jpg', rate: '4.5', tags: 'Smoked Nuts', products: [{n:'Gypsum Seeds', p:12000}, {n:'Smoked Pistachios', p:6000}] }
    ],
    'Electronics': [
        { name: 'Lighting Supplies', lat: 34.898, lng: 35.882, img: 'dana/federica-giusti-pTc2p_5Qbrk-unsplash.jpg', rate: '4.8', tags: 'Lighting · LEDs', products: [{n:'Luxury Fixture', p:15000}, {n:'LED Bulbs', p:8500}] },
        { name: 'Mahmoud Electronics', lat: 34.883, lng: 35.892, img: 'dana/etienne-girardet-NGb91VwnOWY-unsplash.jpg', rate: '4.5', tags: 'Electrical · Fixtures', products: [{n:'Chandeliers', p:12000}, {n:'Sconces', p:6000}] }
    ],
    'Sweets': [
        { name: 'Al-Sharq Sweets', lat: 34.891, lng: 35.889, img: 'dana/tabitha-turner-Ns2aJ5OXKds-unsplash.jpg', rate: '4.9', tags: 'Nabulsieh · Baklava', products: [{n:'Mixed Kilo', p:45000}, {n:'Kunafa Plate', p:12000}] }
    ],
    'Healthy': [
        { name: 'Green Food', lat: 34.887, lng: 35.884, img: 'dana/jannis-brandt-8manzosDSGM-unsplash.jpg', rate: '4.7', tags: 'Salads · Diet Meals', products: [{n:'Caesar Salad', p:9000}, {n:'Healthy Chicken Bowl', p:18000}] }
    ]
};

const catEmojis = { 'Restaurants':'🍔', 'Pastries':'🥐', 'Nuts & Seeds':'🥜', 'Electronics':'🔌', 'Sweets':'🍰', 'Healthy':'🥗' };

let userCoords = { lat: null, lng: null };
let cart = [];
let total = 0;
let map, userMarker, shopMarker, driverMarker;
let drivers = [];
let assignedDriverName = "";
let assignedDriverId = null;

function fetchAvailableDrivers() {
    fetch('get_drivers.php')
        .then(res => res.json())
        .then(data => { drivers = data; })
        .catch(err => console.error("Error fetching drivers:", err));
}

function activateGPS() {
    const status = document.getElementById('status-msg');
    status.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:6px;"></i> Detecting your location…';
    navigator.geolocation.getCurrentPosition((position) => {
        userCoords.lat = position.coords.latitude;
        userCoords.lng = position.coords.longitude;
        status.innerHTML = '<i class="fas fa-check-circle" style="color:#2ecc71;margin-right:6px;"></i> Location confirmed — loading nearby stores…';

        const mapEl = document.getElementById('map');
        mapEl.style.display = 'block';
        document.getElementById('app-content').style.display = 'block';

        if (!map) {
            map = L.map('map').setView([userCoords.lat, userCoords.lng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);
            userMarker = L.marker([userCoords.lat, userCoords.lng], { draggable: true })
                .addTo(map)
                .bindPopup('Your location')
                .openPopup();
        }

        fetchAvailableDrivers();
        initCategories();

        setTimeout(() => { status.innerHTML = ''; }, 3000);
    }, () => {
        status.innerHTML = '<i class="fas fa-times-circle" style="color:#e74c3c;margin-right:6px;"></i> Please enable GPS to continue.';
    });
}

function initCategories() {
    const nav = document.getElementById('cats-nav');
    nav.innerHTML = '';
    const cats = Object.keys(allShopsData);
    cats.forEach((cat, index) => {
        const pill = document.createElement('div');
        pill.className = 'cat-pill';
        pill.innerHTML = `<span class="cat-emoji">${catEmojis[cat] || '🛒'}</span>${cat}`;
        pill.onclick = function () { loadShops(cat, this); };
        nav.appendChild(pill);
        if (index === 0) loadShops(cat, pill);
    });
}

function loadShops(category, element) {
    document.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
    if (element) element.classList.add('active');

    document.getElementById('section-cat-title').textContent = category;

    const container = document.getElementById('shops-container');
    container.innerHTML = '';

    allShopsData[category].forEach((shop, i) => {
        const prodId = `prod-${category.replace(/\s+/g, '')}-${i}`;

        let prodHtml = shop.products.map(p => `
            <div class="prod-row">
                <div>
                    <span>${p.n}</span>
                    <span class="prod-price" style="display:block;">${p.p.toLocaleString()} S.P</span>
                </div>
                <button class="btn-add" onclick="event.stopPropagation(); addToCart('${p.n}', ${p.p})">+</button>
            </div>`).join('');

        const col = document.createElement('div');
        col.className = 'col-sm-6 col-lg-4';
        col.innerHTML = `
            <div class="shop-card" onclick="toggleProd('${prodId}'); updateMapForShop(${JSON.stringify(shop).replace(/"/g, '&quot;')})">
                <img class="shop-thumb" src="${shop.img}" alt="${shop.name}">
                <div class="shop-body">
                    <div class="shop-name">${shop.name}</div>
                    <div class="shop-tags">${shop.tags}</div>
                    <span class="shop-rating"><i class="fas fa-star" style="font-size:0.7rem;"></i> ${shop.rate}</span>
                </div>
                <div id="${prodId}" class="prod-list">${prodHtml}</div>
            </div>`;
        container.appendChild(col);
    });
}

function updateMapForShop(shop) {
    if (shopMarker) map.removeLayer(shopMarker);
    if (driverMarker) map.removeLayer(driverMarker);

    shopMarker = L.marker([shop.lat, shop.lng], {
        icon: L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png', iconSize: [30, 30] })
    }).addTo(map).bindPopup(`${shop.name}`).openPopup();

    if (drivers.length === 0) {
        alert('No drivers available at the moment. Please try again later.');
        assignedDriverName = 'No driver available';
        assignedDriverId = null;
        return;
    }

    let nearest = drivers[0];
    let minDist = Infinity;
    drivers.forEach(d => {
        let dist = Math.sqrt(Math.pow(d.lat - shop.lat, 2) + Math.pow(d.lng - shop.lng, 2));
        if (dist < minDist) { minDist = dist; nearest = d; }
    });

    assignedDriverName = nearest.name;
    assignedDriverId = nearest.id;

    driverMarker = L.marker([nearest.lat, nearest.lng], {
        icon: L.icon({ iconUrl: 'https://cdn-icons-png.flaticon.com/512/2830/2830305.png', iconSize: [35, 35] })
    }).addTo(map).bindPopup(`Driver: ${nearest.name}`);

    map.fitBounds([
        [userCoords.lat, userCoords.lng],
        [shop.lat, shop.lng],
        [nearest.lat, nearest.lng]
    ]);
}

function toggleProd(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'block' : 'none';
}

function addToCart(name, price) {
    cart.push({ name, price });
    total += price;
    document.getElementById('cart-section').style.display = 'block';
    document.getElementById('total-val').textContent = total.toLocaleString();
    const item = document.createElement('div');
    item.className = 'cart-item-row';
    item.innerHTML = `<span>${name}</span><span style="color:#00eeff;">${price.toLocaleString()} S.P</span>`;
    document.getElementById('cart-items').appendChild(item);
}

function finalSubmit() {
    const name = document.getElementById('user-name').value.trim();
    const phone = document.getElementById('user-phone').value.trim();
    if (!name || !phone || cart.length === 0) {
        showToast('Please fill in your details and add items to your cart.');
        return;
    }
    if (!assignedDriverId) {
        showToast('No driver available at the moment. Please try again.');
        return;
    }

    const formData = new FormData();
    formData.append('name', name);
    formData.append('phone', phone);
    formData.append('driver_name', assignedDriverName);
    formData.append('driver_id', assignedDriverId);
    formData.append('total', total);
    formData.append('lat', userCoords.lat);
    formData.append('lng', userCoords.lng);
    formData.append('order', JSON.stringify(cart));

    fetch('save.php', { method: 'POST', body: formData })
        .then(r => r.text())
        .then(data => {
            if (data.includes('success')) {
                const code = data.split('|')[1];
                document.getElementById('cart-section').style.display = 'none';

                // Show success modal
                document.getElementById('modal-driver-name').textContent = assignedDriverName;
                document.getElementById('modal-code').textContent = code;
                document.getElementById('success-overlay').classList.add('show');

                // Start animation
                let startLat = driverMarker.getLatLng().lat;
                let startLng = driverMarker.getLatLng().lng;
                let shopLat  = shopMarker.getLatLng().lat;
                let shopLng  = shopMarker.getLatLng().lng;

                animateDriver(startLat, startLng, shopLat, shopLng, () => {
                    animateDriver(shopLat, shopLng, userCoords.lat, userCoords.lng, () => {
                        document.getElementById('status-msg').innerHTML =
                            '<i class="fas fa-check-circle" style="color:#2ecc71;margin-right:6px;"></i> Driver has arrived at your location!';
                    });
                });

            } else {
                showToast('Server error: ' + data);
            }
        }).catch(() => showToast('Could not connect to the server. Please try again.'));
}

function closeSuccessModal() {
    document.getElementById('success-overlay').classList.remove('show');
}

function animateDriver(fromLat, fromLng, toLat, toLng, onComplete) {
    let steps = 50;
    let currentStep = 0;
    let dLat = (toLat - fromLat) / steps;
    let dLng = (toLng - fromLng) / steps;

    let interval = setInterval(() => {
        currentStep++;
        let newLat = fromLat + (dLat * currentStep);
        let newLng = fromLng + (dLng * currentStep);
        driverMarker.setLatLng([newLat, newLng]);
        map.panTo([newLat, newLng]);
        if (currentStep >= steps) {
            clearInterval(interval);
            if (onComplete) onComplete();
        }
    }, 100);
}

function showToast(msg) {
    let toast = document.getElementById('bee-toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'bee-toast';
        toast.style.cssText = `
            position:fixed; bottom:180px; left:50%; transform:translateX(-50%);
            background:rgba(15,23,42,0.96); border:1px solid rgba(0,238,255,0.25);
            color:#fff; padding:12px 24px; border-radius:50px; font-size:0.85rem;
            font-family:'Poppins',sans-serif; z-index:9000; white-space:nowrap;
            box-shadow:0 4px 20px rgba(0,0,0,0.4); transition:opacity 0.3s;
        `;
        document.body.appendChild(toast);
    }
    toast.textContent = msg;
    toast.style.opacity = '1';
    clearTimeout(toast._t);
    toast._t = setTimeout(() => { toast.style.opacity = '0'; }, 3000);
}