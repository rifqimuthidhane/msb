// Denah overlay with zoom/pan functionality - Bootstrap Modal (matches siteplan exactly)
let scale = 1;
let isDragging = false;
let startX, startY;
let translateX = 0, translateY = 0;
let scrollPosition = 0;

function showDenahOverlay(imageSrc, title = '') {
    // Save scroll position before opening modal (same as siteplan)
    scrollPosition = window.pageYOffset || document.documentElement.scrollTop;
    
    const modal = document.getElementById('denahOverlay');
    const modalBody = modal.querySelector('.modal-body');
    
    // Set loading state
    modalBody.innerHTML = `
        <div class="denah-loading">
            <div class="denah-loading-spinner"></div>
            <p>Memuat denah...</p>
        </div>
    `;
    
    // Show modal immediately
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Load image
    const img = new Image();
    img.onload = function() {
        // Clear loading and set modal content (same structure as siteplan)
        modalBody.innerHTML = `
            <div class="text-center">
                <img src="${imageSrc}" alt="${title}" class="img-fluid" id="denahImage">
            </div>
            <div class="zoom-controls">
                <button type="button" class="zoom-btn" onclick="zoomIn()">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button type="button" class="zoom-btn" onclick="zoomOut()">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button type="button" class="zoom-btn" onclick="resetZoom()">
                    <i class="fas fa-expand-arrows-alt"></i>
                </button>
            </div>
            <div class="zoom-indicator">
                <span id="zoomPercentage">80%</span>
            </div>
        `;
        
        initializeImageControls();
    };
    
    img.onerror = function() {
        modalBody.innerHTML = `
            <div class="text-center text-white">
                <p>Gagal memuat gambar</p>
            </div>
        `;
    };
    
    img.src = imageSrc;
}

function initializeImageControls() {
    const denahImage = document.getElementById('denahImage');
    if (!denahImage) return;
    
    // Set initial zoom to fit image properly (default zoom out)
    scale = 0.8; // Start with 80% to show full image
    translateX = 0;
    translateY = 0;
    updateTransform();
    
    // Disable default image drag behavior
    denahImage.draggable = false;
    denahImage.style.userSelect = 'none';
    denahImage.style.webkitUserSelect = 'none';
    denahImage.style.mozUserSelect = 'none';
    denahImage.style.msUserSelect = 'none';
    
    // Prevent context menu on image
    denahImage.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Prevent default dragstart
    denahImage.addEventListener('dragstart', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Mouse wheel zoom
    denahImage.addEventListener('wheel', handleWheel);
    
    // Mouse drag
    denahImage.addEventListener('mousedown', handleMouseDown);
    document.addEventListener('mousemove', handleMouseMove);
    document.addEventListener('mouseup', handleMouseUp);
    
    // Touch events for mobile
    denahImage.addEventListener('touchstart', handleTouchStart);
    denahImage.addEventListener('touchmove', handleTouchMove);
    denahImage.addEventListener('touchend', handleTouchEnd);
    
    denahImage.style.cursor = 'grab';
}

// Event handlers
function handleWheel(e) {
    e.preventDefault();
    const delta = e.deltaY > 0 ? 0.9 : 1.1;
    scale = Math.max(0.5, Math.min(5, scale * delta));
    updateTransform();
}

function handleMouseDown(e) {
    e.preventDefault(); // Prevent default drag behavior
    isDragging = true;
    startX = e.clientX - translateX;
    startY = e.clientY - translateY;
    const denahImage = document.getElementById('denahImage');
    if (denahImage) {
        denahImage.style.cursor = 'grabbing';
    }
}

function handleMouseMove(e) {
    if (!isDragging) return;
    e.preventDefault();
    
    translateX = e.clientX - startX;
    translateY = e.clientY - startY;
    updateTransform();
}

function handleMouseUp(e) {
    isDragging = false;
    const denahImage = document.getElementById('denahImage');
    if (denahImage) {
        denahImage.style.cursor = 'grab';
    }
}

function handleTouchStart(e) {
    if (e.touches.length === 1) {
        const touch = e.touches[0];
        isDragging = true;
        startX = touch.clientX - translateX;
        startY = touch.clientY - translateY;
    }
}

function handleTouchMove(e) {
    e.preventDefault();
    if (isDragging && e.touches.length === 1) {
        const touch = e.touches[0];
        translateX = touch.clientX - startX;
        translateY = touch.clientY - startY;
        updateTransform();
    }
}

function handleTouchEnd() {
    isDragging = false;
}

// Zoom functions
function zoomIn() {
    scale = Math.min(5, scale * 1.2);
    updateTransform();
}

function zoomOut() {
    scale = Math.max(0.5, scale * 0.8);
    updateTransform();
}

function resetZoom() {
    scale = 0.8; // Reset to 80% to show full image
    translateX = 0;
    translateY = 0;
    updateTransform();
}

function updateTransform() {
    const denahImage = document.getElementById('denahImage');
    const zoomPercentage = document.getElementById('zoomPercentage');
    
    if (denahImage) {
        denahImage.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
        denahImage.style.transformOrigin = 'center center';
    }
    
    if (zoomPercentage) {
        zoomPercentage.textContent = Math.round(scale * 100) + '%';
    }
}

// Handle modal events (exactly same as siteplan)
document.addEventListener('DOMContentLoaded', function() {
    const denahModal = document.getElementById('denahOverlay');
    
    if (denahModal) {
        denahModal.addEventListener('hidden.bs.modal', function() {
            // Restore scroll position when modal is closed
            window.scrollTo(0, scrollPosition);
            
            // Reset zoom state
            scale = 1;
            translateX = 0;
            translateY = 0;
        });
    }
    
    // Handle denah buttons
    const denahBtns = document.querySelectorAll('.denah-show-btn');
    denahBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const unitName = this.getAttribute('data-unit-name');
            const denahSrc = this.getAttribute('data-denah-src');
            showDenahOverlay(denahSrc, 'Denah ' + unitName);
        });
    });
});