<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getDatabaseConnection();

$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_code = sanitize($_POST['booking_code'] ?? '');

    if (empty($booking_code)) {
        $error = 'Kode booking wajib diisi.';
    } else {
        $stmt = $conn->prepare("
            SELECT name, phone, reservation_date, reservation_time, total_guest, status, notes, booking_code
            FROM reservations
            WHERE booking_code = :booking_code
            LIMIT 1
        ");
        $stmt->bindParam(':booking_code', $booking_code);
        $stmt->execute();
        $result = $stmt->fetch();

        if (!$result) {
            $error = 'Kode booking tidak ditemukan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Reservasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="index.css">
    <style>
        /* Small page-specific styles to keep status box tidy within layout */
        .status-box {
            max-width: 720px;
            margin: 20px auto;
            background: #fff;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }
        .status-label { font-weight: 700; margin-bottom:6px; color: #444; }
        .status-value { margin-bottom:14px; color: #222; }
        .status-badge { padding:6px 14px; border-radius:20px; font-weight:700; font-size:13px; }
        .pending { background:#ffc107; color:#212529; }
        .accepted { background:#28a745; color:#fff; }
        .rejected { background:#dc3545; color:#fff; }
        .btn-back { display:inline-block; margin-top:10px; text-decoration:none; color:var(--primary-text,#555); }
        .status-box .submit-btn { display: block; margin: 12px auto; }
    </style>
</head>
<body>
    <div class="status-box">
        <div class="form-header">
            <h2><i class="fas fa-search"></i> Cek Status Reservasi</h2>
            <p>Masukkan kode booking untuk melihat status reservasi Anda</p>
        </div>
        <?php if ($error): ?>
            <div class="notification error" style="margin-bottom:12px;">
                <p><?= htmlspecialchars($error); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" style="margin-bottom:18px;">
            <label class="status-label">Kode Booking</label>
            <input type="text" name="booking_code" placeholder="Contoh: BOOK-A1B2C3D4" required
                value="<?= htmlspecialchars($_POST['booking_code'] ?? ''); ?>" class="form-control">

            <button type="submit" class="submit-btn" style="margin-top:12px; ">
                Cek Status
            </button>
        </form>

        <?php if ($result): ?>
            <hr style="margin:18px 0;">

            <div class="status-label">Kode Booking</div>
            <div class="status-value"><strong><?= htmlspecialchars($result['booking_code']); ?></strong></div>

            <div class="status-label">Nama</div>
            <div class="status-value"><?= htmlspecialchars($result['name']); ?></div>

            <div class="status-label">Telepon</div>
            <div class="status-value"><?= htmlspecialchars($result['phone']); ?></div>

            <div class="status-label">Tanggal</div>
            <div class="status-value"><?= formatIndonesianDate($result['reservation_date']); ?></div>

            <div class="status-label">Jam</div>
            <div class="status-value"><?= date('H:i', strtotime($result['reservation_time'])); ?> WIB</div>

            <div class="status-label">Jumlah Tamu</div>
            <div class="status-value"><?= $result['total_guest']; ?> orang</div>

            <div class="status-label">Status</div>
            <div class="status-value">
                <span class="status-badge <?= htmlspecialchars($result['status']); ?>">
                    <?= htmlspecialchars(strtoupper($result['status'])); ?>
                </span>
            </div>

            <?php if (!empty($result['notes'])): ?>
                <div class="status-label">Catatan</div>
                <div class="status-value"><?= htmlspecialchars($result['notes']); ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <a href="index.php" class="btn-back">← Kembali ke halaman reservasi</a>
    </div>

</body>
</html>
