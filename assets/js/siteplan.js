/**
 * Siteplan Modal Functionality with Zoom/Pan
 * Same functionality as denah overlay but for siteplan
 */

// Global variables for siteplan zoom/pan
let siteplanScale = 1;
let siteplanIsDragging = false;
let siteplanStartX, siteplanStartY;
let siteplanTranslateX = 0, siteplanTranslateY = 0;
let siteplanScrollPosition = 0;

// Siteplan Modal Function with zoom/pan
function openSiteplanModal(imageSrc, caption) {
    console.log('Opening siteplan modal with zoom/pan:', imageSrc);
    
    // Save scroll position before opening modal
    siteplanScrollPosition = window.pageYOffset || document.documentElement.scrollTop;
    
    const modal = document.getElementById('siteplanModal');
    const modalBody = modal.querySelector('.modal-body');
    
    // Set loading state
    modalBody.innerHTML = `
        <div class="siteplan-loading">
            <div class="siteplan-loading-spinner"></div>
            <p>Memuat siteplan...</p>
        </div>
    `;
    
    // Show modal immediately
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Load image
    const img = new Image();
    img.onload = function() {
        // Clear loading and set modal content with zoom controls
        modalBody.innerHTML = `
            <div class="text-center">
                <img src="${imageSrc}" alt="${caption}" class="img-fluid" id="siteplanImage">
            </div>
            <div class="zoom-controls">
                <button type="button" class="zoom-btn" onclick="siteplanZoomIn()">
                    <i class="fas fa-search-plus"></i>
                </button>
                <button type="button" class="zoom-btn" onclick="siteplanZoomOut()">
                    <i class="fas fa-search-minus"></i>
                </button>
                <button type="button" class="zoom-btn" onclick="siteplanResetZoom()">
                    <i class="fas fa-expand-arrows-alt"></i>
                </button>
            </div>
            <div class="zoom-indicator">
                <span id="siteplanZoomPercentage">80%</span>
            </div>
        `;
        
        initializeSiteplanControls();
    };
    
    img.onerror = function() {
        modalBody.innerHTML = `
            <div class="text-center text-white">
                <p>Gagal memuat siteplan</p>
            </div>
        `;
    };
    
    img.src = imageSrc;
}

function initializeSiteplanControls() {
    const siteplanImage = document.getElementById('siteplanImage');
    if (!siteplanImage) return;
    
    // Set initial zoom to fit image properly (default zoom out)
    siteplanScale = 0.8; // Start with 80% to show full image
    siteplanTranslateX = 0;
    siteplanTranslateY = 0;
    updateSiteplanTransform();
    
    // Disable default image drag behavior
    siteplanImage.draggable = false;
    siteplanImage.style.userSelect = 'none';
    siteplanImage.style.webkitUserSelect = 'none';
    siteplanImage.style.mozUserSelect = 'none';
    siteplanImage.style.msUserSelect = 'none';
    
    // Prevent context menu on image
    siteplanImage.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Prevent default dragstart
    siteplanImage.addEventListener('dragstart', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Mouse wheel zoom
    siteplanImage.addEventListener('wheel', handleSiteplanWheel);
    
    // Mouse drag
    siteplanImage.addEventListener('mousedown', handleSiteplanMouseDown);
    document.addEventListener('mousemove', handleSiteplanMouseMove);
    document.addEventListener('mouseup', handleSiteplanMouseUp);
    
    // Touch events for mobile
    siteplanImage.addEventListener('touchstart', handleSiteplanTouchStart);
    siteplanImage.addEventListener('touchmove', handleSiteplanTouchMove);
    siteplanImage.addEventListener('touchend', handleSiteplanTouchEnd);
    
    siteplanImage.style.cursor = 'grab';
}

// Siteplan Event handlers
function handleSiteplanWheel(e) {
    e.preventDefault();
    const delta = e.deltaY > 0 ? 0.9 : 1.1;
    siteplanScale = Math.max(0.5, Math.min(5, siteplanScale * delta));
    updateSiteplanTransform();
}

function handleSiteplanMouseDown(e) {
    e.preventDefault();
    siteplanIsDragging = true;
    siteplanStartX = e.clientX - siteplanTranslateX;
    siteplanStartY = e.clientY - siteplanTranslateY;
    const siteplanImage = document.getElementById('siteplanImage');
    if (siteplanImage) {
        siteplanImage.style.cursor = 'grabbing';
    }
}

function handleSiteplanMouseMove(e) {
    if (!siteplanIsDragging) return;
    e.preventDefault();
    
    siteplanTranslateX = e.clientX - siteplanStartX;
    siteplanTranslateY = e.clientY - siteplanStartY;
    updateSiteplanTransform();
}

function handleSiteplanMouseUp(e) {
    siteplanIsDragging = false;
    const siteplanImage = document.getElementById('siteplanImage');
    if (siteplanImage) {
        siteplanImage.style.cursor = 'grab';
    }
}

function handleSiteplanTouchStart(e) {
    if (e.touches.length === 1) {
        const touch = e.touches[0];
        siteplanIsDragging = true;
        siteplanStartX = touch.clientX - siteplanTranslateX;
        siteplanStartY = touch.clientY - siteplanTranslateY;
    }
}

function handleSiteplanTouchMove(e) {
    e.preventDefault();
    if (siteplanIsDragging && e.touches.length === 1) {
        const touch = e.touches[0];
        siteplanTranslateX = touch.clientX - siteplanStartX;
        siteplanTranslateY = touch.clientY - siteplanStartY;
        updateSiteplanTransform();
    }
}

function handleSiteplanTouchEnd() {
    siteplanIsDragging = false;
}

// Siteplan Zoom functions
function siteplanZoomIn() {
    siteplanScale = Math.min(5, siteplanScale * 1.2);
    updateSiteplanTransform();
}

function siteplanZoomOut() {
    siteplanScale = Math.max(0.5, siteplanScale * 0.8);
    updateSiteplanTransform();
}

function siteplanResetZoom() {
    siteplanScale = 0.8; // Reset to 80% to show full image
    siteplanTranslateX = 0;
    siteplanTranslateY = 0;
    updateSiteplanTransform();
}

function updateSiteplanTransform() {
    const siteplanImage = document.getElementById('siteplanImage');
    const siteplanZoomPercentage = document.getElementById('siteplanZoomPercentage');
    
    if (siteplanImage) {
        siteplanImage.style.transform = `translate(${siteplanTranslateX}px, ${siteplanTranslateY}px) scale(${siteplanScale})`;
        siteplanImage.style.transformOrigin = 'center center';
    }
    
    if (siteplanZoomPercentage) {
        siteplanZoomPercentage.textContent = Math.round(siteplanScale * 100) + '%';
    }
}

// Initialize siteplan functionality when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Handle modal events (same as denah)
    const siteplanModal = document.getElementById('siteplanModal');
    
    if (siteplanModal) {
        siteplanModal.addEventListener('hidden.bs.modal', function() {
            // Restore scroll position when modal is closed
            window.scrollTo(0, siteplanScrollPosition);
            
            // Reset zoom state
            siteplanScale = 0.8;
            siteplanTranslateX = 0;
            siteplanTranslateY = 0;
        });
    }
    
    // Add click handlers for any existing siteplan images
    const siteplanImages = document.querySelectorAll('.siteplan-image');
    
    siteplanImages.forEach(image => {
        image.addEventListener('click', function() {
            const src = this.getAttribute('src');
            const caption = this.getAttribute('alt');
            openSiteplanModal(src, caption);
        });
    });
});