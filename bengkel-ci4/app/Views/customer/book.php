<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Service - Bengkel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .header { background-color: #2c3e50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 20px; }
        .header a { color: white; text-decoration: none; margin-left: 15px; }
        .container { padding: 20px; max-width: 600px; margin: 0 auto; }
        .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
        .form-group select, .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        .form-group textarea { resize: vertical; height: 80px; }
        .btn { padding: 12px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn:hover { background-color: #0056b3; }
        .alert { padding: 12px; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }
        .section-title { font-size: 18px; font-weight: 600; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; }
        .vehicle-list { margin-bottom: 20px; }
        .vehicle-item { padding: 10px; background: #f8f9fa; border-radius: 4px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Booking Service - Bengkel</h1>
        <div>
            <a href="/customer/history">History</a>
            <a href="/logout">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <div class="section-title">Pilih Kendaraan</div>
            <?php if(count($vehicles) > 0): ?>
                <div class="vehicle-list">
                    <?php foreach($vehicles as $v): ?>
                        <div class="vehicle-item"><?= $v['plat_no'] ?> - <?= $v['merk'] ?> <?= $v['tipe'] ?></div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Belum ada kendaraan. Silakan tambah di bawah.</p>
            <?php endif; ?>
            
            <form action="/customer/addVehicle" method="post" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label>Tambah Kendaraan Baru</label>
                    <input type="text" name="plat_no" placeholder="Plat Nomor" required>
                </div>
                <div class="form-group">
                    <input type="text" name="merk" placeholder="Merk (Toyota, Honda, dll)" required>
                </div>
                <div class="form-group">
                    <input type="text" name="tipe" placeholder="Tipe">
                </div>
                <div class="form-group">
                    <input type="number" name="tahun" placeholder="Tahun">
                </div>
                <button type="submit" class="btn" style="background-color:#28a745;">Tambah Kendaraan</button>
            </form>
            
            <form action="/customer/createBooking" method="post">
                <div class="section-title">Booking Service</div>
                
                <div class="form-group">
                    <label>Pilih Kendaraan</label>
                    <select name="vehicle_id" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        <?php foreach($vehicles as $v): ?>
                            <option value="<?= $v['id'] ?>"><?= $v['plat_no'] ?> - <?= $v['merk'] ?> <?= $v['tipe'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Kategori Layanan</label>
                    <select name="category_id" id="categorySelect" required onchange="loadServices(this.value)">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Pilih Layanan</label>
                    <select name="service_id" id="serviceSelect" required>
                        <option value="">-- Pilih Layanan --</option>
                        <?php foreach($services as $s): ?>
                            <option value="<?= $s['id'] ?>" data-category="<?= $s['category_id'] ?>"><?= $s['name'] ?> - Rp <?= number_format($s['price'], 0, ',', '.') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="booking_date" required min="<?= date('Y-m-d') ?>">
                </div>
                
                <div class="form-group">
                    <label>Jam</label>
                    <input type="time" name="booking_time" required>
                </div>
                
                <div class="form-group">
                    <label>Keluhan</label>
                    <textarea name="complaint" placeholder="Jelaskan kerusakan yang dialami..."></textarea>
                </div>
                
                <button type="submit" class="btn">Booking Sekarang</button>
            </form>
        </div>
    </div>
    
    <script>
    function loadServices(categoryId) {
        var serviceSelect = document.getElementById('serviceSelect');
        var options = serviceSelect.options;
        for (var i = 0; i < options.length; i++) {
            if (options[i].value === '') continue;
            var cat = options[i].getAttribute('data-category');
            options[i].style.display = (categoryId === '' || cat === categoryId) ? 'block' : 'none';
        }
        serviceSelect.value = '';
    }
    </script>
</body>
</html>