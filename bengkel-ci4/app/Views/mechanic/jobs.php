<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobs - Mechanic</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .header { background-color: #2c3e50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 20px; }
        .header a { color: white; text-decoration: none; margin-left: 15px; }
        .container { padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card h3 { margin-bottom: 15px; color: #2c3e50; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 15px; }
        .info-item label { display: block; font-size: 12px; color: #666; }
        .info-item span { font-size: 16px; font-weight: 600; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn:hover { background-color: #0056b3; }
        .status { padding: 5px 10px; border-radius: 4px; font-size: 12px; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #cce5ff; color: #004085; }
        .status-process { background: #d4edda; color: #155724; }
        .status-done { background: #d1ecf1; color: #0c5460; }
        .alert { padding: 12px; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Jobs - Mechanic</h1>
        <div>
            <span>Mekanik: <?= session()->get('name') ?></span>
            <a href="/logout">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <?php foreach($bookings as $booking): ?>
        <div class="card">
            <h3>Booking #<?= $booking['id'] ?></h3>
            <h3><span class="status status-<?= $booking['status'] ?>"><?= strtoupper($booking['status']) ?></span></h3>
            <br>
            <div class="info-grid">
                <div class="info-item">
                    <label>Customer</label>
                    <span><?= $booking['customer_name'] ?></span>
                </div>
                <div class="info-item">
                    <label>Kendaraan</label>
                    <span><?= $booking['plat_no'] ?> - <?= $booking['merk'] ?></span>
                </div>
                <div class="info-item">
                    <label>Layanan</label>
                    <span><?= $booking['service_name'] ?></span>
                </div>
                <div class="info-item">
                    <label>Jadwal</label>
                    <span><?= $booking['booking_date'] ?> <?= $booking['booking_time'] ?></span>
                </div>
            </div>
            
            <div class="info-item" style="margin-bottom:15px;">
                <label>Keluhan</label>
                <p><?= $booking['complaint'] ?? '-' ?></p>
            </div>
            
            <form action="/mechanic/updateJob" method="post">
                <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                
                <div class="form-group">
                    <label>Diagnosis</label>
                    <textarea name="diagnosis" placeholder="Hasil pemeriksaan..."><?= $booking['diagnosis'] ?? '' ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Total Biaya (Rp)</label>
                    <input type="number" name="total_price" value="<?= $booking['total_price'] ?? '' ?>" placeholder="0">
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="confirmed" <?= $booking['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
                        <option value="process" <?= $booking['status']=='process'?'selected':'' ?>>Process</option>
                        <option value="done" <?= $booking['status']=='done'?'selected':'' ?>>Done</option>
                    </select>
                </div>
                
                <button type="submit" class="btn">Update Job</button>
            </form>
        </div>
        <?php endforeach; ?>
        
        <?php if(count($bookings) == 0): ?>
        <div class="card">
            <p style="text-align:center;">Belum ada job</p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>