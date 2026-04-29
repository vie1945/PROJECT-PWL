<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Booking - Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .header { background-color: #2c3e50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 20px; }
        .header a { color: white; text-decoration: none; margin-left: 15px; }
        .container { padding: 20px; }
        .table-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; font-weight: 600; }
        .status { padding: 5px 10px; border-radius: 4px; font-size: 12px; display: inline-block; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #cce5ff; color: #004085; }
        .status-process { background: #d4edda; color: #155724; }
        .status-done { background: #d1ecf1; color: #0c5460; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .btn { padding: 6px 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .btn:hover { background-color: #0056b3; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }
        .alert { padding: 12px; background-color: #d4edda; color: #155724; border-radius: 4px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Kelola Booking - Admin</h1>
        <div>
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/logout">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Kendaraan</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Mekanik</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $booking): ?>
                    <tr>
                        <td><?= $booking['id'] ?></td>
                        <td><?= $booking['customer_name'] ?></td>
                        <td><?= $booking['plat_no'] . ' ' . $booking['merk'] ?></td>
                        <td><?= $booking['service_name'] ?></td>
                        <td><?= $booking['booking_date'] . ' ' . $booking['booking_time'] ?></td>
                        <td><span class="status status-<?= $booking['status'] ?>"><?= $booking['status'] ?></span></td>
                        <td><?= $booking['mechanic_name'] ?? '-' ?></td>
                        <td>
                            <form action="/admin/updateBookingStatus" method="post" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                                <select name="status" style="padding:5px;">
                                    <option value="pending" <?= $booking['status']=='pending'?'selected':'' ?>>Pending</option>
                                    <option value="confirmed" <?= $booking['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
                                    <option value="process" <?= $booking['status']=='process'?'selected':'' ?>>Process</option>
                                    <option value="done" <?= $booking['status']=='done'?'selected':'' ?>>Done</option>
                                    <option value="cancelled" <?= $booking['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                                </select>
                                <button type="submit" class="btn">Update</button>
                            </form>
                            <a href="/admin/deleteBooking/<?= $booking['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus booking ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>