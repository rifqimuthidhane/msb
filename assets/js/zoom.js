document.addEventListener('DOMContentLoaded', function() {
    // Handle all modal images
    document.querySelectorAll('.denah-image').forEach(img => {
        let isZoomed = false;
        let isDragging = false;
        let lastX = 0;
        let lastY = 0;
        let currentTranslateX = 0;
        let currentTranslateY = 0;
        const ZOOM_LEVEL = 1.75;

        // Check if point is inside image bounds
        function isPointInImage(x, y) {
            const rect = img.getBoundingClientRect();
            return (
                x >= rect.left &&
                x <= rect.right &&
                y >= rect.top &&
                y <= rect.bottom
            );
        }

        // Function to update zoom position based on cursor
        function updateZoomPosition(e) {
            if (!isZoomed || isDragging || !isPointInImage(e.clientX, e.clientY)) return;

            const rect = img.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            // Convert to percentage
            const percentX = x / rect.width;
            const percentY = y / rect.height;
            
            // Calculate offset based on percentage
            currentTranslateX = (0.5 - percentX) * rect.width;
            currentTranslateY = (0.5 - percentY) * rect.height;

            // Limit translation
            const maxTranslate = rect.width * 0.25;
            currentTranslateX = Math.min(Math.max(currentTranslateX, -maxTranslate), maxTranslate);
            currentTranslateY = Math.min(Math.max(currentTranslateY, -maxTranslate), maxTranslate);

            img.style.transform = `scale(${ZOOM_LEVEL}) translate(${currentTranslateX}px, ${currentTranslateY}px)`;
        }

        // Toggle zoom on click/tap
        img.addEventListener('click', function(e) {
            if (!isPointInImage(e.clientX, e.clientY)) return;

            if (!isZoomed) {
                // Zoom in at click point
                isZoomed = true;
                img.classList.add('zoomed');
                
                const rect = img.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                // Convert to percentage
                const percentX = x / rect.width;
                const percentY = y / rect.height;
                
                // Calculate initial translation to center click point
                currentTranslateX = (0.5 - percentX) * rect.width;
                currentTranslateY = (0.5 - percentY) * rect.height;
                
                img.style.transform = `scale(${ZOOM_LEVEL}) translate(${currentTranslateX}px, ${currentTranslateY}px)`;
            } else {
                // Zoom out
                isZoomed = false;
                isDragging = false;
                img.classList.remove('zoomed');
                img.style.transform = 'none';
                currentTranslateX = 0;
                currentTranslateY = 0;
            }
        });

        // Update zoom position as mouse moves
        img.addEventListener('mousemove', function(e) {
            if (!isPointInImage(e.clientX, e.clientY) && !isDragging) return;

            if (isDragging) {
                e.preventDefault();
                const rect = img.getBoundingClientRect();
                const dx = (e.clientX - lastX) * 0.5;
                const dy = (e.clientY - lastY) * 0.5;
                
                currentTranslateX += dx;
                currentTranslateY += dy;
                
                // Limit translation based on image size
                const maxTranslate = rect.width * 0.25;
                currentTranslateX = Math.min(Math.max(currentTranslateX, -maxTranslate), maxTranslate);
                currentTranslateY = Math.min(Math.max(currentTranslateY, -maxTranslate), maxTranslate);
                
                img.style.transform = `scale(${ZOOM_LEVEL}) translate(${currentTranslateX}px, ${currentTranslateY}px)`;
                
                lastX = e.clientX;
                lastY = e.clientY;
            } else {
                updateZoomPosition(e);
            }
        });

        // Handle drag start
        img.addEventListener('mousedown', function(e) {
            if (!isZoomed) return;
            isDragging = true;
            lastX = e.clientX;
            lastY = e.clientY;
            img.style.cursor = 'grabbing';
            e.preventDefault(); // Prevent image dragging
        });

        // Handle drag end
        window.addEventListener('mouseup', function() {
            if (!isDragging) return;
            isDragging = false;
            img.style.cursor = 'zoom-out';
        });

        // Touch events for mobile
        let touchStartX, touchStartY;
        let initialTouchDistance = 0;
        let initialScale = 1;
        const MIN_SCALE = 1;
        const MAX_SCALE = 3;

        function constrainTranslation(tx, ty, rect, scale) {
            const maxX = rect.width * 0.2 * scale;  // Batasan disesuaikan dengan level zoom
            const maxY = rect.height * 0.2 * scale;
            return {
                x: Math.min(Math.max(tx, -maxX), maxX),
                y: Math.min(Math.max(ty, -maxY), maxY)
            };
        }

        function getDistance(touch1, touch2) {
            const dx = touch1.clientX - touch2.clientX;
            const dy = touch1.clientY - touch2.clientY;
            return Math.sqrt(dx * dx + dy * dy);
        }

        function getMidpoint(touch1, touch2) {
            return {
                x: (touch1.clientX + touch2.clientX) / 2,
                y: (touch1.clientY + touch2.clientY) / 2
            };
        }

        img.addEventListener('touchstart', function(e) {
            e.preventDefault();
            if (e.touches.length === 2) {
                initialTouchDistance = getDistance(e.touches[0], e.touches[1]);
                initialScale = getCurrentScale(img) || 1;
                isZoomed = true;
            } else {
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
            }
        });

        img.addEventListener('touchmove', function(e) {
            e.preventDefault();
            const rect = img.getBoundingClientRect();

            if (e.touches.length === 2) {
                // Pinch to zoom
                const distance = getDistance(e.touches[0], e.touches[1]);
                const midpoint = getMidpoint(e.touches[0], e.touches[1]);
                
                let scale = Math.min(Math.max((distance / initialTouchDistance) * initialScale, MIN_SCALE), MAX_SCALE);
                
                // Calculate offset based on midpoint
                const offsetX = (rect.width * scale - rect.width) / 2;
                const offsetY = (rect.height * scale - rect.height) / 2;
                
                // Apply constrained translation
                const constrained = constrainTranslation(currentTranslateX, currentTranslateY, rect, scale);
                currentTranslateX = constrained.x;
                currentTranslateY = constrained.y;

                isZoomed = scale > 1;
                if (!isZoomed) {
                    // Reset jika tidak di-zoom
                    currentTranslateX = 0;
                    currentTranslateY = 0;
                }

                img.style.transform = `scale(${scale}) translate(${currentTranslateX}px, ${currentTranslateY}px)`;
            } else if (isZoomed && e.touches.length === 1) {
                // Pan ketika sudah di-zoom
                const touch = e.touches[0];
                const dx = (touch.clientX - touchStartX) * 0.3;
                const dy = (touch.clientY - touchStartY) * 0.3;
                
                const newTranslateX = currentTranslateX + dx;
                const newTranslateY = currentTranslateY + dy;
                
                const scale = getCurrentScale(img) || ZOOM_LEVEL;
                const constrained = constrainTranslation(newTranslateX, newTranslateY, rect, scale);
                
                currentTranslateX = constrained.x;
                currentTranslateY = constrained.y;
                
                img.style.transform = `scale(${scale}) translate(${currentTranslateX}px, ${currentTranslateY}px)`;
                
                touchStartX = touch.clientX;
                touchStartY = touch.clientY;
            }
        });

        function getCurrentScale(element) {
            const transform = window.getComputedStyle(element).transform;
            const matrix = new DOMMatrix(transform);
            return matrix.a;
        }

        img.addEventListener('touchend', function(e) {
            if (e.touches.length === 0) {
                initialTouchDistance = 0;
                // Check current scale
                const scale = getCurrentScale(img);
                if (scale <= 1) {
                    // Reset zoom completely if scaled back to normal
                    isZoomed = false;
                    img.classList.remove('zoomed');
                    img.style.transform = 'none';
                    currentTranslateX = 0;
                    currentTranslateY = 0;
                }
            }
        });
    });
});
