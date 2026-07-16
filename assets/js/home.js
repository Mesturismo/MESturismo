function updateCarousel() {
    for(let i=0; i<totalSlides; i++) {
        const slide = document.getElementById('slide-' + i);
        if (!slide) continue;
        if (i === currentSlide) {
            slide.style.opacity = '1';
            slide.style.transform = 'scale(1) translateX(0) rotate(0deg)';
            slide.style.zIndex = '5';
        } else {
            slide.style.opacity = '0';
            slide.style.transform = i > currentSlide ? 'scale(0.8) translateX(100px) rotate(10deg)' : 'scale(0.8) translateX(-100px) rotate(-10deg)';
            slide.style.zIndex = '1';
        }
    }
    
    const thumbs = document.querySelectorAll('.cutout-thumbnails img');
    if(thumbs.length > 0) {
        thumbs.forEach(t => t.classList.remove('active'));
        const thumbIndex = currentSlide % thumbs.length;
        thumbs[thumbIndex].classList.add('active');
    }
}

function moveCarousel(direction) {
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    updateCarousel();
}

function goToSlide(index) {
    currentSlide = index;
    updateCarousel();
}

// Auto-slide every 2 seconds
setInterval(() => {
    moveCarousel(1);
}, 2000);

// --- Modal Functions ---
function openBirdModal(btn) {
    const modal = document.getElementById('birdModal');
    const content = modal.querySelector('.modal-content');
    
    // Populate data
    document.getElementById('modalBirdName').innerText = btn.getAttribute('data-nombre');
    document.getElementById('modalBirdScientific').innerText = btn.getAttribute('data-cientifico');
    document.getElementById('modalBirdDesc').innerText = btn.getAttribute('data-desc');
    document.getElementById('modalBirdHabitat').innerText = btn.getAttribute('data-habitat');
    document.getElementById('modalBirdImg').src = btn.getAttribute('data-img');
    
    // Show modal with animation
    modal.style.display = 'flex';
    // Trigger reflow
    void modal.offsetWidth;
    modal.style.opacity = '1';
    content.style.transform = 'scale(1)';
}

function closeBirdModal() {
    const modal = document.getElementById('birdModal');
    const content = modal.querySelector('.modal-content');
    
    modal.style.opacity = '0';
    content.style.transform = 'scale(0.9)';
    
    setTimeout(() => {
        modal.style.display = 'none';
    }, 300);
}

function openHotelModal(el) {
    const modal = document.getElementById('hotelModal');
    document.getElementById('modalHotelImg').src      = el.getAttribute('data-img');
    document.getElementById('modalHotelNombre').innerText    = el.getAttribute('data-nombre');
    document.getElementById('modalHotelMunicipio').innerText = el.getAttribute('data-municipio');
    document.getElementById('modalHotelDesc').innerText      = el.getAttribute('data-desc');
    document.getElementById('modalHotelDir').innerText       = el.getAttribute('data-direccion') || '—';
    document.getElementById('modalHotelCalif').innerText     = el.getAttribute('data-calificacion');
    document.getElementById('modalHotelPrecio').innerText    = '$' + el.getAttribute('data-precio');

    const tel = el.getAttribute('data-telefono') || '';
    document.getElementById('modalHotelTel').innerText = tel || '—';

    const cleanTel = tel.replace(/\D/g, '');
    const nombre   = encodeURIComponent(el.getAttribute('data-nombre'));
    document.getElementById('modalBtnWa').href     = cleanTel ? `https://wa.me/57${cleanTel}?text=Hola%2C%20me%20interesa%20reservar%20en%20${nombre}` : '#';
    document.getElementById('modalBtnLlamar').href = cleanTel ? `tel:${cleanTel}` : '#';

    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('open'));
}

function closeHotelModal() {
    const modal = document.getElementById('hotelModal');
    modal.classList.remove('open');
    setTimeout(() => { modal.style.display = 'none'; }, 300);
}

function openExpModal(el) {
    const modal = document.getElementById('expModal');
    if (!modal) return;
    document.getElementById('modalExpImg').src         = el.getAttribute('data-img');
    document.getElementById('modalExpNombre').innerText     = el.getAttribute('data-nombre');
    document.getElementById('modalExpDesc').innerText       = el.getAttribute('data-desc');
    document.getElementById('modalExpDuracion').innerText   = el.getAttribute('data-duracion') || '—';
    document.getElementById('modalExpPrecio').innerText     = '$' + el.getAttribute('data-precio');

    const municipio = el.getAttribute('data-municipio') || '';
    const tipo      = el.getAttribute('data-tipo') || '';
    document.getElementById('modalExpMunicipio').innerText      = municipio;
    document.getElementById('modalExpTipo').innerHTML           = '<i class="fas fa-leaf"></i> ' + (tipo || 'Experiencia');

    const nombre   = encodeURIComponent(el.getAttribute('data-nombre'));
    const precio   = el.getAttribute('data-precio');
    const duracion = el.getAttribute('data-duracion');
    const msg = `Hola%2C%20me%20interesa%20reservar%20la%20experiencia%20*${nombre}*%20(Precio%3A%20%24${precio}%20%7C%20Duración%3A%20${encodeURIComponent(duracion)})`;
    document.getElementById('modalExpBtnReservar').href = `https://wa.me/573000000000?text=${msg}`;

    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.classList.add('open'));
}

function closeExpModal() {
    const modal = document.getElementById('expModal');
    if (!modal) return;
    modal.classList.remove('open');
    setTimeout(() => { modal.style.display = 'none'; }, 300);
}

// Close when clicking outside
window.onclick = function(event) {
    const birdModal = document.getElementById('birdModal');
    const hotelModal = document.getElementById('hotelModal');
    const expModal = document.getElementById('expModal');
    if (event.target == birdModal) {
        closeBirdModal();
    } else if (event.target == hotelModal) {
        closeHotelModal();
    } else if (event.target == expModal) {
        closeExpModal();
    }
}
