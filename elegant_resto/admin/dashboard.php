<?php

require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../includes/functions.php';

// Hanya admin yang bisa akses
requireAdminLogin();

// Pagination (AMAN)
$page = isset($_GET['page']) && (int)$_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$per_page = 10;

$reservations_data = getAllReservations($page, $per_page);

// Pastikan struktur pagination selalu ada
$reservations_data['data'] = $reservations_data['data'] ?? [];
$reservations_data['total_pages'] = $reservations_data['total_pages'] ?? 1;
$reservations_data['total_data'] = $reservations_data['total_data'] ?? count($reservations_data['data']);

// Action handling
$action = isset($_GET['action']) ? sanitize($_GET['action']) : '';
$edit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$edit_data = null;

if ($action === 'edit' && $edit_id > 0) {
    $edit_data = getReservationById($edit_id);
}

// Statistics
$total_pending   = countReservationsByStatus(STATUS_PENDING);
$total_accepted  = countReservationsByStatus(STATUS_ACCEPTED);
$total_rejected  = countReservationsByStatus(STATUS_REJECTED);
$total_reservations = $total_pending + $total_accepted + $total_rejected;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Reservasi Restoran</title>
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <<body>
    <div class="header">
        <div class="logo">
            <h1>Elegant Resto</h1>
            <p>Dashboard Admin</p>
        </div>
        <div class="user-info">
            <span class="welcome">Halo, <?= $_SESSION['admin_username']; ?></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <a href="dashboard.php" class="nav-item">
                Dashboard
            </a>
            <a href="dashboard.php?action=add" class="nav-item">
                Tambah Reservasi
            </a>
            <a href="\Elegant_RESTO\index.php" class="nav-item">
                Lihat Website
            </a>
        </div>
        
        <div class="main-content">
            <!-- Statistics -->
            <div class="stats-container">
                <div class="stat-card total">
                    <div class="stat-number"><?= $total_reservations; ?></div>
                    <div class="stat-label">Total Reservasi</div>
                </div>
                <div class="stat-card pending">
                    <div class="stat-number"><?= $total_pending; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card accepted">
                    <div class="stat-number"><?= $total_accepted; ?></div>
                    <div class="stat-label">Diterima</div>
                </div>
                <div class="stat-card rejected">
                    <div class="stat-number"><?= $total_rejected; ?></div>
                    <div class="stat-label">Ditolak</div>
                </div>
            </div>
            
            <!-- Messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($action === 'edit' && $edit_data): ?>
                <!-- Edit Form -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Edit Reservasi</h2>
                    </div>
                    <form action="../process/edit_reservation.php" method="POST">
                        <input type="hidden" name="id" value="<?= $edit_data['id']; ?>">
                        
                        <div class="form-group">
                            <label for="name">Nama Pelanggan</label>
                            <input type="text" id="name" name="name" 
                                   value="<?= htmlspecialchars($edit_data['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?= htmlspecialchars($edit_data['phone']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="reservation_date">Tanggal Reservasi</label>
                            <input type="date" id="reservation_date" name="reservation_date" 
                                   value="<?= $edit_data['reservation_date']; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="reservation_time">Jam Reservasi</label>
                            <input type="time" id="reservation_time" name="reservation_time" 
                                   value="<?= substr($edit_data['reservation_time'], 0, 5); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="total_guest">Jumlah Tamu</label>
                            <input type="number" id="total_guest" name="total_guest" 
                                   value="<?= $edit_data['total_guest']; ?>" min="1" max="20" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="pending" <?= $edit_data['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="accepted" <?= $edit_data['status'] == 'accepted' ? 'selected' : ''; ?>>Diterima</option>
                                <option value="rejected" <?= $edit_data['status'] == 'rejected' ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Catatan</label>
                            <textarea id="notes" name="notes" rows="3"><?= htmlspecialchars($edit_data['notes'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary">Update Reservasi</button>
                        <a href="dashboard.php" class="btn" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Batal</a>
                    </form>
                </div>
            <?php elseif ($action === 'add'): ?>
                <!-- Add Form -->
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Tambah Reservasi Manual</h2>
                    </div>
                    <form action="../process/add_reservation.php" method="POST">
                        <div class="form-group">
                            <label for="name">Nama Pelanggan *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Nomor Telepon *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="reservation_date">Tanggal Reservasi *</label>
                            <input type="date" id="reservation_date" name="reservation_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="reservation_time">Jam Reservasi *</label>
                            <input type="time" id="reservation_time" name="reservation_time" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="total_guest">Jumlah Tamu *</label>
                            <input type="number" id="total_guest" name="total_guest" min="1" max="20" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Catatan</label>
                            <textarea id="notes" name="notes" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-primary">Simpan Reservasi</button>
                        <form action="../process/add_reservation.php" method="POST">
                        </form>
                </div>
            <?php endif; ?>
            
            <!-- Reservations Table -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Daftar Reservasi</h2>
                </div>
                
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Booking</th>
                                <th>Nama</th>
                                <th>Telepon</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reservations_data)): ?>
                                <tr>
                                    <td colspan="8" style="text-align:center; padding:20px;">
                                        Tidak ada data reservasi
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($reservations_data as $reservation): ?>
                                    <?php if (!is_array($reservation) || empty($reservation)) continue; ?>
                                    <tr>
                                        <td><?= htmlspecialchars($reservation['booking_code'] ?? '-'); ?></td>
                                        <td><?= htmlspecialchars($reservation['name'] ?? '-'); ?></td>
                                        <td><?= htmlspecialchars($reservation['phone'] ?? '-'); ?></td>
                                        <td><?= !empty($reservation['reservation_date']) && $reservation['reservation_date'] != '0000-00-00' ? formatIndonesianDate($reservation['reservation_date']) : '-'; ?></td>
                                        <td><?= !empty($reservation['reservation_time']) ? date('H:i', strtotime($reservation['reservation_time'])) : '-'; ?> </td>
                                        <td><?= $reservation['total_guest'] ?? '-'; ?> orang</td>
                                        <td><?= getStatusLabel($reservation['status'] ?? ''); ?></td>
                                        <td class="actions" style="white-space: nowrap;">
                                            <?php
                                            $status = $reservation['status'] ?? '';
                                            $id = $reservation['id'] ?? '';
                                            if ($status === 'pending'):
                                            ?>
                                                <form action="../process/update_status.php" method="POST" style="display: inline;">
                                                    <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">
                                                    <input type="hidden" name="status" value="accepted">
                                                    <button type="submit" class="btn btn-sm btn-accept">Terima</button>
                                                </form>
                                                <form action="../process/update_status.php" method="POST" style="display: inline;">
                                                    <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn btn-sm btn-reject">Tolak</button>
                                                </form>
                                            <?php endif; ?>
                                            <a href="?action=edit&id=<?= htmlspecialchars($id); ?>" class="btn btn-sm btn-edit">Edit</a>
                                            <form action="../process/delete_reservation.php" method="POST" style="display: inline;" onsubmit="return confirm('Hapus reservasi ini?');">
                                                <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">
                                                <button type="submit" class="btn btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($reservations_data['total_pages'] > 1): ?>
                    <ul class="pagination">
                        <?php for ($i = 1; $i <= $reservations_data['total_pages']; $i++): ?>
                            <li class="<?= $i == $page ? 'active' : ''; ?>">
                            </li>
                        <?php endfor; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Set minimum date to today for date inputs
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateInputs = document.querySelectorAll('input[type="date"]');
            dateInputs.forEach(input => {
                if (!input.value) {
                    input.value = today;
                }
                input.min = today;
            });
            
            // Set current time for time input
            const timeInputs = document.querySelectorAll('input[type="time"]');
            timeInputs.forEach(input => {
                if (!input.value) {
                    const now = new Date();
                    const hours = now.getHours().toString().padStart(2, '0');
                    const minutes = now.getMinutes().toString().padStart(2, '0');
                    input.value = `${hours}:${minutes}`;
                }
            });
        });
        
        // Phone number validation
        function validatePhone(phone) {
            const pattern = /^(\+62|62|0)8[1-9][0-9]{6,9}$/;
            return pattern.test(phone);
        }
        
        // Form validation
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const phoneInput = this.querySelector('input[name="phone"]');
                if (phoneInput && !validatePhone(phoneInput.value)) {
                    e.preventDefault();
                    alert('Format nomor telepon tidak valid!');
                    phoneInput.focus();
                }
            });
        });
    </script>
</body>
</html>