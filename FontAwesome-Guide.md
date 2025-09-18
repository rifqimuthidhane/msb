# FontAwesome Icons Guide untuk Admin

## FontAwesome sudah diaktifkan di website MSB

### Icon yang sudah diupdate:

#### 1. **Lokasi/Map:**
- Old: `bi bi-geo-alt-fill`
- New: `fas fa-map-marker-alt`

#### 2. **WhatsApp Button:**
- Old: `bi bi-whatsapp`
- New: `fab fa-whatsapp`

#### 3. **Arrow/Panah:**
- Old: `bi bi-arrow-right`
- New: `fas fa-arrow-right`

#### 4. **Property Icons:**
- **Luas Tanah:** `fas fa-ruler-combined`
- **Luas Bangunan:** `fas fa-home`
- **Lantai:** `fas fa-building`
- **Kamar Tidur:** `fas fa-bed`
- **Kamar Mandi:** `fas fa-bath`
- **Carport:** `fas fa-car`

#### 5. **Zoom Controls:**
- **Zoom In:** `fas fa-search-plus`
- **Zoom Out:** `fas fa-search-minus`
- **Reset:** `fas fa-expand-arrows-alt`

#### 6. **Denah Button:**
- Old: `bi bi-file-earmark-image`
- New: `fas fa-search-plus`

#### 7. **Fasilitas (UPDATED):**
- Sekarang support Bootstrap Icons DAN FontAwesome
- Bisa simpan format: `fas fa-mosque` atau `bi-house-door`

---

## 🏗️ Fasilitas Database - Icon Options:

### **Format Database:**
```sql
-- Format 1: FontAwesome (Lengkap)
INSERT INTO facilities (project_id, name, icon) VALUES 
(1, 'Masjid', 'fas fa-mosque'),
(1, 'Kolam Renang', 'fas fa-swimmer'),
(1, 'Gym', 'fas fa-dumbbell');

-- Format 2: FontAwesome (Short - otomatis ditambah 'fas fa-')
INSERT INTO facilities (project_id, name, icon) VALUES 
(1, 'Masjid', 'fa-mosque'),
(1, 'Kolam Renang', 'fa-swimmer');

-- Format 3: Bootstrap Icons (Compatibility)
INSERT INTO facilities (project_id, name, icon) VALUES 
(1, 'Parkir', 'bi-car-front'),
(1, 'Security', 'bi-shield-check');
```

### **Rekomendasi Icon Fasilitas:**

#### **Tempat Ibadah:**
```html
<i class="fas fa-mosque"></i>        <!-- Masjid -->
<i class="fas fa-place-of-worship"></i> <!-- Mushola -->
<i class="fas fa-pray"></i>          <!-- Tempat Sholat -->
```

#### **Olahraga & Rekreasi:**
```html
<i class="fas fa-swimmer"></i>       <!-- Kolam Renang -->
<i class="fas fa-dumbbell"></i>      <!-- Gym/Fitness -->
<i class="fas fa-running"></i>       <!-- Jogging Track -->
<i class="fas fa-futbol"></i>        <!-- Lapangan Sepak Bola -->
<i class="fas fa-basketball-ball"></i> <!-- Lapangan Basket -->
<i class="fas fa-table-tennis"></i>  <!-- Tenis Meja -->
```

#### **Keamanan & Kenyamanan:**
```html
<i class="fas fa-shield-alt"></i>    <!-- Security -->
<i class="fas fa-video"></i>         <!-- CCTV -->
<i class="fas fa-car"></i>           <!-- Parkir -->
<i class="fas fa-wifi"></i>          <!-- WiFi -->
<i class="fas fa-fire-extinguisher"></i> <!-- Hydrant -->
```

#### **Komersial:**
```html
<i class="fas fa-store"></i>         <!-- Minimarket -->
<i class="fas fa-coffee"></i>        <!-- Cafe -->
<i class="fas fa-utensils"></i>      <!-- Food Court -->
<i class="fas fa-shopping-cart"></i> <!-- Supermarket -->
```

#### **Pendidikan & Kesehatan:**
```html
<i class="fas fa-school"></i>        <!-- Sekolah -->
<i class="fas fa-graduation-cap"></i> <!-- TK/PAUD -->
<i class="fas fa-hospital"></i>      <!-- Klinik -->
<i class="fas fa-user-md"></i>       <!-- Dokter -->
```

#### **Transportasi:**
```html
<i class="fas fa-bus"></i>           <!-- Halte Bus -->
<i class="fas fa-train"></i>         <!-- Stasiun -->
<i class="fas fa-plane"></i>         <!-- Akses Bandara -->
```

---

## Icon Categories Available:

### Solid Icons (fas):
```html
<i class="fas fa-home"></i>          <!-- Home -->
<i class="fas fa-building"></i>      <!-- Building -->
<i class="fas fa-bed"></i>           <!-- Bed -->
<i class="fas fa-bath"></i>          <!-- Bath -->
<i class="fas fa-car"></i>           <!-- Car -->
<i class="fas fa-phone"></i>         <!-- Phone -->
<i class="fas fa-envelope"></i>      <!-- Email -->
<i class="fas fa-map-marker-alt"></i><!-- Location -->
<i class="fas fa-calendar"></i>      <!-- Calendar -->
<i class="fas fa-clock"></i>         <!-- Time -->
<i class="fas fa-star"></i>          <!-- Star -->
<i class="fas fa-heart"></i>         <!-- Heart -->
<i class="fas fa-search"></i>        <!-- Search -->
<i class="fas fa-download"></i>      <!-- Download -->
<i class="fas fa-upload"></i>        <!-- Upload -->
<i class="fas fa-share"></i>         <!-- Share -->
```

### Brand Icons (fab):
```html
<i class="fab fa-whatsapp"></i>      <!-- WhatsApp -->
<i class="fab fa-facebook"></i>      <!-- Facebook -->
<i class="fab fa-instagram"></i>     <!-- Instagram -->
<i class="fab fa-twitter"></i>       <!-- Twitter -->
<i class="fab fa-youtube"></i>       <!-- YouTube -->
<i class="fab fa-tiktok"></i>        <!-- TikTok -->
<i class="fab fa-linkedin"></i>      <!-- LinkedIn -->
```

### Regular Icons (far):
```html
<i class="far fa-heart"></i>         <!-- Heart Outline -->
<i class="far fa-star"></i>          <!-- Star Outline -->
<i class="far fa-envelope"></i>      <!-- Email Outline -->
<i class="far fa-calendar"></i>      <!-- Calendar Outline -->
```

---

## Cara Pakai di Admin:

### Di HTML/PHP:
```html
<!-- Contoh tombol dengan FontAwesome -->
<button class="btn btn-primary">
    <i class="fas fa-download"></i> Download Brosur
</button>

<!-- Contoh info dengan icon -->
<div>
    <i class="fas fa-bed"></i> 3 Kamar Tidur
</div>
```

### Di Database Fasilitas:
```sql
-- BARU: FontAwesome (Rekomendasi)
INSERT INTO facilities (project_id, name, icon) VALUES 
(1, 'Masjid', 'fas fa-mosque'),
(1, 'Kolam Renang', 'fas fa-swimmer'),
(1, 'Security 24 Jam', 'fas fa-shield-alt'),
(1, 'Parkir Luas', 'fas fa-car');

-- LAMA: Bootstrap Icons (Masih Support)
INSERT INTO facilities (project_id, name, icon) VALUES 
(1, 'Taman', 'bi-tree'),
(1, 'Playground', 'bi-controller');
```

---

## Kompatibilitas:
- ✅ **FontAwesome** (`fas fa-`, `fab fa-`, `far fa-`) - **RECOMMENDED**
- ✅ **Bootstrap Icons** (`bi-` atau `bi `) - Backward compatible
- 🔄 **Auto-detect** - Sistem otomatis mendeteksi format icon

## Referensi Lengkap:
- FontAwesome Icons: https://fontawesome.com/icons
- Bootstrap Icons: https://icons.getbootstrap.com/