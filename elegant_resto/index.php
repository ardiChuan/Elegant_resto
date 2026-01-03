<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';
$conn = getDatabaseConnection();

// Ambil pesan notifikasi
$success_message = $_SESSION['success'] ?? '';
$error_message = $_SESSION['error'] ?? '';
$booking_data = $_SESSION['booking_data'] ?? null; // Data struk booking

// Hapus session setelah ditampilkan
unset($_SESSION['success']);
unset($_SESSION['error']);
if (isset($_SESSION['booking_data'])) {
    unset($_SESSION['booking_data']);
}

// Ambil data form sebelumnya jika ada error
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍽️ Restoran Elegant - Reservasi Online</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="index.css">
</head>
<body>

<div class="main-container">
    
    <!-- INFORMASI -->
    <div class="sidebar">
        <div class="restaurant-logo">
            <div class="logo-icon">
                <i class="fas fa-utensils"></i>
            </div>
            <h1 class="restaurant-name">Elegant Resto</h1>
            <p class="restaurant-tagline">Fine Dining Experience Since 2025</p>
        </div>

        <ul class="features-list">
            <li>
                <i class="fas fa-check"></i>
                <span>Reservasi 24/7 Online</span>
            </li>
            <li>
                <i class="fas fa-check"></i>
                <span>Konfirmasi Instant via WhatsApp</span>
            </li>
            <li>
                <i class="fas fa-check"></i>
                <span>Meja Private & Keluarga</span>
            </li>
            <li>
                <i class="fas fa-check"></i>
                <span>Special Menu for Celebration</span>
            </li>
            <li>
                <i class="fas fa-check"></i>
                <span>Free Parking Available</span>
            </li>
        </ul>

        <div class="contact-info">
            <h3><i class="fas fa-info-circle"></i> Informasi Kontak</h3>
            <div class="contact-detail">
                <i class="fas fa-clock"></i>
                <span><strong>Jam Operasional:</strong> 10:00 - 22:00 (Setiap Hari)</span>
            </div>
            <div class="contact-detail">
                <i class="fas fa-map-marker-alt"></i>
                <span><strong>Alamat:</strong> Jl. Raden Patah No.12A, Lubuk Baja Kota, Kec. Lubuk Baja, Kota Batam, Kepulauan Riau 29444</span>
            </div>
            <div class="contact-detail">
                <i class="fas fa-phone"></i>
                <span><strong>Telepon:</strong> 0857-7571-0743</span>
            </div>
            <div class="contact-detail">
                <i class="fas fa-whatsapp"></i>
                <span><strong>WhatsApp:</strong> 0857-7571-0743</span>
            </div>
        </div>
    </div>

    <!-- FORM CONTAINER -->
    <div class="form-container">
        <!-- NOTIFIKASI -->
        <?php if ($success_message): ?>
            <div class="notification success">
                <h3><i class="fas fa-check-circle"></i> Reservasi Berhasil!</h3>
                <p><?= $success_message; ?></p>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
                <div class="notification error">
                <h3><i class="fas fa-exclamation-circle"></i> Terjadi Kesalahan</h3>
                <p><?= $error_message; ?></p>
            </div>
        <?php endif; ?>

                <!-- STRUK BOOKING (Muncul setelah reservasi) -->
        <?php if (isset($booking_data) && is_array($booking_data)): ?>
            <div class="booking-receipt" id="bookingReceipt">
                <div class="receipt-header">
                    <h3><i class="fas fa-receipt"></i> Struk Reservasi</h3>
                    <p>Simpan struk ini sebagai bukti reservasi</p>
                    <div class="booking-id"><?= htmlspecialchars($booking_data['booking_code']); ?></div>
                    <p><small>ID: <?= $booking_data['id']; ?> | Tanggal: <?= date('d/m/Y'); ?></small></p>
                </div>
                
            <div class="receipt-details">
                <div class="detail-item">
                    <div class="detail-label">Nama Pemesan</div>
                    <div class="detail-value"><?= htmlspecialchars($booking_data['name'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Telepon</div>
                    <div class="detail-value"><?= htmlspecialchars($booking_data['phone'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tanggal</div>
                    <div class="detail-value">
                        <?php 
                        $date = $booking_data['date'] ?? '';
                            if (!empty($date)) {
                                echo date('d F Y', strtotime($date));
                            } else {
                                echo '-';
                            }
                            ?>
                        </div>
                    </div>
                <div class="detail-item">
                    <div class="detail-label">Jam</div>
                    <div class="detail-value"><?= $booking_data['time'] ?? '-'; ?> WIB</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Jumlah Tamu</div>
                    <div class="detail-value"><?= $booking_data['people'] ?? '-'; ?> orang</div>
                </div>
            </div>
                
        <?php if (!empty($booking_data['notes'])): ?>
            <div class="detail-item" style="grid-column: 1 / -1;">
                <div class="detail-label">Catatan Khusus</div>
                <div class="detail-value"><?= htmlspecialchars($booking_data['notes']); ?></div>
            </div>
        <?php endif; ?>
                
                <p style="text-align: center; margin-top: 20px; font-size: 14px; color: var(--gray);">
                    <i class="fas fa-info-circle"></i> Tunjukkan struk ini saat datang ke restoran
                </p>
            </div>
        <?php endif; ?>

        <!-- FORM HEADER -->
        <div class="form-header">
            <h2><i class="fas fa-calendar-plus"></i> Reservasi Online</h2>
            <p>Isi form di bawah untuk memesan meja di restoran kami</p>
        </div>

        <!-- FORM RESERVASI -->
        <form action="process/add_reservation.php" method="POST" id="reservationForm" class="reservation-form">
            
            <!-- Nama Lengkap -->
            <div class="form-group">
                <label for="name"><i class="fas fa-user"></i> Nama Lengkap <span class="required">*</span></label>
                <input type="text" 
                    id="name" 
                    name="name"  
                    class="form-control" 
                    required 
                    value="<?= htmlspecialchars($form_data['name'] ?? ''); ?>"
                    placeholder="Masukkan nama lengkap Anda">
            </div>

            <!-- Nomor Telepon -->
            <div class="form-group">
                <label for="phone"><i class="fas fa-phone"></i> Nomor Telepon <span class="required">*</span></label>
                <input type="tel" 
                    id="phone" 
                    name="phone"  
                    class="form-control" 
                    required 
                    value="<?= htmlspecialchars($form_data['phone'] ?? ''); ?>"
                    placeholder="Contoh: 081234567890">
            </div>

            <!-- Tanggal Reservasi -->
            <div class="form-group">
                <label for="reservation_date"><i class="fas fa-calendar-day"></i> Tanggal Reservasi <span class="required">*</span></label>
                <input type="date" 
                    id="reservation_date" 
                    name="reservation_date" 
                    class="form-control" 
                    required 
                    value="<?= htmlspecialchars($form_data['reservation_date'] ?? date('Y-m-d')); ?>"
                    min="<?= date('Y-m-d'); ?>">
            </div>

            <!-- Jam Reservasi -->
            <div class="form-group">
                <label for="reservation_time"><i class="fas fa-clock"></i> Jam Reservasi <span class="required">*</span></label>
                <input type="time" 
                    id="reservation_time" 
                    name="reservation_time" 
                    class="form-control" 
                    required 
                    value="<?= htmlspecialchars($form_data['reservation_time'] ?? '18:00'); ?>"
                    min="10:00" 
                    max="22:00">
            </div>

            <!-- Jumlah Orang -->
            <div class="form-group">
                <label for="total_guest"><i class="fas fa-users"></i> Jumlah Orang <span class="required">*</span></label>
                <select id="total_guest" 
                        name="total_guest"  
                        class="form-control" 
                        required>
                    <option value="">Pilih jumlah tamu</option>
                    <?php for ($i = 1; $i <= 20; $i++): ?>
                        <option value="<?= $i; ?>" <?= (($form_data['total_guest'] ?? '') == $i) ? 'selected' : ''; ?>>
                            <?= $i; ?> <?= $i == 1 ? 'orang' : 'orang'; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <!-- Note/Keterangan -->
            <div class="form-group note-section">
                <label for="notes"><i class="fas fa-sticky-note"></i> Catatan Khusus (Opsional)</label>
                <div class="note-box">
                    <textarea id="notes" 
                              name="notes" 
                              placeholder="Berikan catatan khusus untuk kenyamanan Anda..."><?= htmlspecialchars($form_data['notes'] ?? ''); ?></textarea>
                    <div class="note-examples">
                        <span>Contoh catatan:</span>
                        <span class="note-example" onclick="addNote('Meja dekat jendela')">Meja dekat jendela</span>
                        <span class="note-example" onclick="addNote('Ada bayi/anak kecil')">Ada bayi/anak kecil</span>
                        <span class="note-example" onclick="addNote('Alergi seafood')">Alergi seafood</span>
                        <span class="note-example" onclick="addNote('Ulang tahun')">Ulang tahun</span>
                        <span class="note-example" onclick="addNote('Tempat duduk khusus')">Tempat duduk khusus</span>
                    </div>
                </div>
            </div>
        
            <!-- Tombol kirim reservasi & cek status -->
            <div class="two-button">
                <button type="submit" class="submit-btn" form="reservationForm">
                    <i class="fas fa-paper-plane"></i>
                    <span>Kirim Reservasi Sekarang</span>
                </button>
                <a href="check_status.php" class="submit-btn">
                    🔍 Cek Status Reservasi
                </a>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPTS -->
<script>
    // Set default date to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('reservation_date'); 
    const timeInput = document.getElementById('reservation_time');  
    
    // Set default date if empty
    if (!dateInput.value) {
        dateInput.value = today;
    }
    
    // Set minimum time for today
    if (dateInput.value === today) {
        const now = new Date();
        const currentHour = now.getHours().toString().padStart(2, '0');
        const currentMinute = now.getMinutes().toString().padStart(2, '0');
        timeInput.min = currentHour + ':' + currentMinute;
    }
    
    // Update min time when date changes
    dateInput.addEventListener('change', function() {
        if (this.value === today) {
            const now = new Date();
            const currentHour = now.getHours().toString().padStart(2, '0');
            const currentMinute = now.getMinutes().toString().padStart(2, '0');
            timeInput.min = currentHour + ':' + currentMinute;
        } else {
            timeInput.min = '10:00';
        }
    });
    
    // Phone validation
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('blur', function() {
        const phone = this.value.replace(/[^0-9+]/g, '');
        const pattern = /^(\+62|62|0)8[1-9][0-9]{6,12}$/;
        
        if (phone && !pattern.test(phone)) {
            showNotification('Format nomor telepon tidak valid! Contoh: 081234567890', 'error');
            this.focus();
        }
    });
    
    // Form submission
    document.getElementById('reservationForm').addEventListener('submit', function(e) {
        // Phone validation
        const phone = document.getElementById('phone').value.replace(/[^0-9+]/g, '');
        const pattern = /^(\+62|62|0)8[1-9][0-9]{6,12}$/;
        
        if (!pattern.test(phone)) {
            e.preventDefault();
            showNotification('Format nomor telepon tidak valid! Contoh: 081234567890', 'error');
            return false;
        }
        
        // Date validation
        const dateInput = document.getElementById('reservation_date');
        const selectedDate = new Date(dateInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            e.preventDefault();
            showNotification('Tanggal reservasi tidak boleh hari kemarin!', 'error');
            return false;
        }
        
        // Time validation
        const timeInput = document.getElementById('reservation_time').value; 
        if (timeInput < '10:00' || timeInput > '22:00') {
            e.preventDefault();
            showNotification('Jam reservasi harus antara 10:00 - 22:00!', 'error');
            return false;
        }
        
        // For today, check time is not in the past
        if (dateInput.value === today.toISOString().split('T')[0]) {
            const now = new Date();
            const currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                              now.getMinutes().toString().padStart(2, '0');
            
            if (timeInput < currentTime) {
                e.preventDefault();
                showNotification('Untuk hari ini, jam reservasi tidak boleh sudah lewat!', 'error');
                return false;
            }
        }
        
        // Show loading
        const submitBtn = document.querySelector('.submit-btn');
        const originalHtml = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan ke database...';
        submitBtn.disabled = true;
        
        // Re-enable after 5 seconds (in case of error)
        setTimeout(() => {
            submitBtn.innerHTML = originalHtml;
            submitBtn.disabled = false;
        }, 5000);
        
        return true;
    });
});
        
        // Auto-fill example notes
        function addNote(text) {
            const textarea = document.getElementById('notes');
            const currentText = textarea.value.trim();
            if (currentText) {
                textarea.value = currentText + ', ' + text;
            } else {
                textarea.value = text;
            }
        }
        
        // Notification function
        function showNotification(message, type = 'info') {
            // Remove existing notification
            const existing = document.querySelector('.temp-notification');
            if (existing) existing.remove();
            
            // Create new notification
            const notification = document.createElement('div');
            notification.className = `notification ${type} temp-notification`;
            notification.innerHTML = `
                <h3><i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i> 
                    ${type === 'error' ? 'Error' : 'Info'}</h3>
                <p>${message}</p>
            `;
            
            // Insert after form header
            const formContainer = document.querySelector('.form-container');
            const formHeader = document.querySelector('.form-header');
            formContainer.insertBefore(notification, formHeader.nextSibling);
            
            // Remove after 5 seconds
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(-10px)';
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }
</script>

<script>
function addNote(text) {
    const textarea = document.getElementById('notes');

    if (!textarea) return;

    // Jika textarea kosong → langsung isi
    if (textarea.value.trim() === '') {
        textarea.value = text;
    } else {
        // Jika sudah ada isi → tambahkan di baris baru
        textarea.value += '\n' + text;
    }

    textarea.focus();
}
</script>

</body>
</html>