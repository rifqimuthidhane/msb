// Brosur overlay with zoom/pan functionality - Bootstrap Modal (matches denah exactly)
let brosurScale = 0.9; // mulai dari 90%
let brosurIsDragging = false;
let brosurStartX, brosurStartY;
let brosurTranslateX = 0, brosurTranslateY = 0;
let brosurScrollPosition = 0;

function showBrosurOverlay(imageSrc, title = '') {
    // Save scroll position before opening modal (same as denah)
    brosurScrollPosition = window.pageYOffset || document.documentElement.scrollTop;
    
    const modal = document.getElementById('brosurOverlay');
    const modalBody = modal.querySelector('.modal-body');
    
    // Set loading state
    modalBody.innerHTML = `
        <div class="denah-loading">
            <div class="denah-loading-spinner"></div>
            <p>Memuat brosur...</p>
        </div>
    `;
    
    // Show modal immediately
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Load image
    const img = new Image();
    img.onload = function() {
        // Clear loading and set modal content (same structure as denah)
        modalBody.innerHTML = `
            <div class="text-center">
                <img src="${imageSrc}" alt="${title}" class="img-fluid" id="brosurImage">
            </div>
            <div class="zoom-controls">
                <button type="button" class="zoom-btn" onclick="brosurZoomIn()">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button type="button" class="zoom-btn" onclick="brosurZoomOut()">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button type="button" class="zoom-btn" onclick="brosurResetZoom()">
                    <i class="fas fa-expand-arrows-alt"></i>
                </button>
            </div>
            <div class="zoom-indicator">
                <span id="brosurZoomPercentage">90%</span>
            </div>
        `;
        
        // Set title
        document.getElementById('brosurTitle').textContent = title;
        
        // Initialize zoom functionality
        initBrosurZoom();
    };
    
    img.onerror = function() {
        modalBody.innerHTML = `
            <div class="text-center text-white">
                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                <p>Gagal memuat brosur</p>
            </div>
        `;
    };
    
    img.src = imageSrc;
}

function initBrosurZoom() {
    const image = document.getElementById('brosurImage');
    const modal = document.getElementById('brosurOverlay');
    
    // Reset zoom state to 90%
    brosurScale = 0.9;
    brosurTranslateX = 0;
    brosurTranslateY = 0;
    brosurIsDragging = false;
    
    // Apply initial zoom
    brosurApplyTransform();
    
    // Update zoom percentage display
    updateBrosurZoomPercentage();
    
    // Mouse events
    image.addEventListener('mousedown', brosurStartDrag);
    document.addEventListener('mousemove', brosurDrag);
    document.addEventListener('mouseup', brosurEndDrag);
    
    // Touch events for mobile
    image.addEventListener('touchstart', brosurHandleTouchStart, {passive: false});
    image.addEventListener('touchmove', brosurHandleTouchMove, {passive: false});
    image.addEventListener('touchend', brosurHandleTouchEnd);
    
    // Wheel zoom
    image.addEventListener('wheel', brosurHandleWheel, {passive: false});
    
    // Double click to zoom
    image.addEventListener('dblclick', brosurHandleDoubleClick);
    
    // Reset on modal close
    modal.addEventListener('hidden.bs.modal', function() {
        brosurResetZoom();
        // Restore scroll position
        window.scrollTo(0, brosurScrollPosition);
    });
}

function brosurZoomIn() {
    brosurScale = Math.min(brosurScale + 0.25, 4);
    brosurApplyTransform();
    updateBrosurZoomPercentage();
}

function brosurZoomOut() {
    brosurScale = Math.max(brosurScale - 0.25, 0.5);
    brosurApplyTransform();
    updateBrosurZoomPercentage();
    
    // Reset position if zoomed out too much
    if (brosurScale <= 0.9) {
        brosurTranslateX = 0;
        brosurTranslateY = 0;
        brosurApplyTransform();
    }
}

function brosurResetZoom() {
    brosurScale = 0.9; // reset ke 90%
    brosurTranslateX = 0;
    brosurTranslateY = 0;
    brosurApplyTransform();
    updateBrosurZoomPercentage();
}

function brosurApplyTransform() {
    const image = document.getElementById('brosurImage');
    if (image) {
        image.style.transform = `scale(${brosurScale}) translate(${brosurTranslateX}px, ${brosurTranslateY}px)`;
        image.style.cursor = brosurScale > 0.9 ? 'grab' : 'zoom-in';
    }
}

function updateBrosurZoomPercentage() {
    const percentage = document.getElementById('brosurZoomPercentage');
    if (percentage) {
        percentage.textContent = Math.round(brosurScale * 100) + '%';
    }
}

// Drag functionality
function brosurStartDrag(e) {
    if (brosurScale <= 0.9) return;
    
    brosurIsDragging = true;
    brosurStartX = e.clientX - brosurTranslateX;
    brosurStartY = e.clientY - brosurTranslateY;
    
    const image = document.getElementById('brosurImage');
    image.style.cursor = 'grabbing';
    
    e.preventDefault();
}

function brosurDrag(e) {
    if (!brosurIsDragging || brosurScale <= 0.9) return;
    
    brosurTranslateX = e.clientX - brosurStartX;
    brosurTranslateY = e.clientY - brosurStartY;
    
    // Limit drag bounds
    const maxTranslate = 100 * brosurScale;
    brosurTranslateX = Math.min(Math.max(brosurTranslateX, -maxTranslate), maxTranslate);
    brosurTranslateY = Math.min(Math.max(brosurTranslateY, -maxTranslate), maxTranslate);
    
    brosurApplyTransform();
    e.preventDefault();
}

function brosurEndDrag() {
    brosurIsDragging = false;
    const image = document.getElementById('brosurImage');
    if (image && brosurScale > 0.9) {
        image.style.cursor = 'grab';
    }
}

// Touch events
function brosurHandleTouchStart(e) {
    if (e.touches.length === 1 && brosurScale > 0.9) {
        const touch = e.touches[0];
        brosurStartDrag({
            clientX: touch.clientX,
            clientY: touch.clientY,
            preventDefault: () => e.preventDefault()
        });
    }
}

function brosurHandleTouchMove(e) {
    if (e.touches.length === 1 && brosurIsDragging) {
        const touch = e.touches[0];
        brosurDrag({
            clientX: touch.clientX,
            clientY: touch.clientY,
            preventDefault: () => e.preventDefault()
        });
    }
}

function brosurHandleTouchEnd(e) {
    brosurEndDrag();
}

// Wheel zoom
function brosurHandleWheel(e) {
    e.preventDefault();
    
    const delta = e.deltaY > 0 ? -0.1 : 0.1;
    const newScale = Math.min(Math.max(brosurScale + delta, 0.5), 4);
    
    if (newScale !== brosurScale) {
        brosurScale = newScale;
        brosurApplyTransform();
        updateBrosurZoomPercentage();
        
        if (brosurScale <= 0.9) {
            brosurTranslateX = 0;
            brosurTranslateY = 0;
            brosurApplyTransform();
        }
    }
}

// Double click zoom
function brosurHandleDoubleClick(e) {
    if (brosurScale === 0.9) {
        brosurScale = 2;
    } else {
        brosurScale = 0.9;
        brosurTranslateX = 0;
        brosurTranslateY = 0;
    }
    brosurApplyTransform();
    updateBrosurZoomPercentage();
    e.preventDefault();
}