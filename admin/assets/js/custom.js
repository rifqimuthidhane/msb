// ==========================================================
// BAGIAN 1: DEFINISI FUNGSI
// ==========================================================

/**
 * Menambah baris input baru untuk form dinamis.
 */
function addInputRow() {
    const container = document.getElementById('input-container');
    const firstRow = container.querySelector('.input-row');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelectorAll('input').forEach(input => input.value = '');
    container.appendChild(newRow);
}

/**
 * Menghapus baris input dari form dinamis.
 */
function removeInputRow(button) {
    const container = document.getElementById('input-container');
    if (container.children.length > 1) {
        button.closest('.input-row').remove();
    } else {
        alert('Minimal harus ada satu baris.');
    }
}

/**
 * Memformat angka menjadi format ribuan dengan titik.
 */
function formatRibuan(value) {
    let angka = String(value).replace(/\D/g, '');
    if (!angka) return '';
    return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}


// ==========================================================
// BAGIAN 2: EKSEKUSI SCRIPT (SETELAH HALAMAN SIAP)
// ==========================================================

$(document).ready(function() {

    // 1. Logika untuk modal konfirmasi hapus
    // Bekerja untuk semua tombol hapus yang menggunakan data-toggle="modal"
    $('#confirmDeleteModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget); 
        var url = button.data('url');
        var modal = $(this);
        var confirmBtn = modal.find('#confirmDeleteBtn');
        confirmBtn.attr('href', url);
    });

    // 2. Logika untuk menghilangkan alert sukses otomatis
    // Bekerja untuk semua alert yang memiliki id="success-alert"
    if ($('#success-alert').length) {
        setTimeout(function() {
            $('#success-alert').fadeOut('slow');
        }, 3000); // Hilang setelah 3 detik
    }

    // 3. Logika untuk memformat input harga
    // Bekerja untuk input yang memiliki id="price_start"
    const priceInput = document.getElementById('price_start');
    if (priceInput) {
        priceInput.addEventListener('input', function(e) {
            this.value = formatRibuan(this.value);
        });
    }

});