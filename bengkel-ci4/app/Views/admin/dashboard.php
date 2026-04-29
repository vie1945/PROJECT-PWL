<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Bengkel</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .header { background-color: #2c3e50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 20px; }
        .logout-btn { color: white; text-decoration: none; padding: 8px 15px; background-color: #e74c3c; border-radius: 4px; }
        .container { padding: 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .stat-card h3 { font-size: 14px; color: #666; margin-bottom: 10px; }
        .stat-card .number { font-size: 28px; font-weight: bold; color: #2c3e50; }
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; font-weight: 600; }
        .status { padding: 5px 10px; border-radius: 4px; font-size: 12px; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #cce5ff; color: #004085; }
        .status-process { background: #d4edda; color: #155724; }
        .status-done { background: #d1ecf1; color: #0c5460; }
        .btn { padding: 8px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard Admin - Bengkel</h1>
        <div>
            <span>Welcome, <?= session()->get('name') ?></span>
            <a href="/logout" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <h3>Total Booking</h3>
                <div class="number"><?= $total_bookings ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <div class="number"><?= $pending_bookings ?></div>
            </div>
            <div class="stat-card">
                <h3>Sedang Proses</h3>
                <div class="number"><?= $process_bookings ?></div>
            </div>
            <div class="stat-card">
                <h3>Selesai</h3>
                <div class="number"><?= $done_bookings ?></div>
            </div>
        </div>
        
        <div class="table-container">
            <h2>Menu</h2>
            <br>
            <a href="/admin/bookings" class="btn">Kelola Booking</a>
            <a href="/admin/services" class="btn">Kelola Layanan</a>
            <a href="/admin/customers" class="btn">Kelola Customer</a>
        </div>
    </div>
</body>
</html>