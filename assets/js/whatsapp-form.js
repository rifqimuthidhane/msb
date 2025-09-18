/**
 * WhatsApp Contact Form Functionality
 * Handles the WhatsApp contact form submission and message formatting
 */

// Initialize WhatsApp form functionality
document.addEventListener('DOMContentLoaded', function() {
    const waForm = document.getElementById("waForm");
    
    if (waForm) {
        waForm.addEventListener("submit", function(e) {
            e.preventDefault();

            let firstName = document.getElementById("firstName").value;
            let lastName = document.getElementById("lastName").value;
            let phone = document.getElementById("phone").value;
            let email = document.getElementById("email").value;
            let pesan = document.getElementById("pesan").value;

            let text = `Halo, saya ${firstName} ${lastName}.
No HP: ${phone}
Email: ${email}

Pesan:
${pesan}`;

            // Get admin phone number from global variable
            const nomorAdmin = window.adminPhone || '';
            let url = `https://wa.me/${nomorAdmin}?text=${encodeURIComponent(text)}`;
            window.open(url, "_blank");
        });
    }
});