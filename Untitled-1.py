<?php
session_start();

// Database configuration
$host = 'localhost';
$dbname = 'stok_barang';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Initialize data jika belum ada
$init_query = "CREATE TABLE IF NOT EXISTS stok (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    jumlah INT DEFAULT 0,
    satuan VARCHAR(50) NOT NULL,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$pdo->exec($init_query);

// Cek apakah tabel kosong, jika ya insert data default
$check = $pdo->query("SELECT COUNT(*) FROM stok")->fetchColumn();
if ($check == 0) {
    $default_items = [
        ['Roti', 0, 'pcs'],
        ['Telur', 0, 'butir'],
        ['Daging Ayam', 0, 'kg'],
        ['Daging Sapi', 0, 'kg'],
        ['Kulit Kebab', 0, 'lembar'],
        ['Keju', 0, 'kg'],
        ['Sosis', 0, 'pcs'],
        ['Kemasan Toast', 0, 'pcs'],
        ['Kemasan Hot Dog', 0, 'pcs']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO stok (nama_barang, jumlah, satuan) VALUES (?, ?, ?)");
    foreach ($default_items as $item) {
        $stmt->execute($item);
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update':
                $stmt = $pdo->prepare("UPDATE stok SET jumlah = ? WHERE id = ?");
                $stmt->execute([$_POST['jumlah'], $_POST['id']]);
                $_SESSION['message'] = 'Stok berhasil diperbarui!';
                break;
                
            case 'tambah':
                $stmt = $pdo->prepare("INSERT INTO stok (nama_barang, jumlah, satuan) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['nama_barang'], $_POST['jumlah'], $_POST['satuan']]);
                $_SESSION['message'] = 'Barang berhasil ditambahkan!';
                break;
                
            case 'hapus':
                $stmt = $pdo->prepare("DELETE FROM stok WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $_SESSION['message'] = 'Barang berhasil dihapus!';
                break;
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Get all stock items
$stok = $pdo->query("SELECT * FROM stok ORDER BY nama_barang")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rekapan Stok Barang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 30px;
        }
        
        .message {
            background: #4caf50;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .add-form {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .add-form h2 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .form-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        input[type="text"],
        input[type="number"] {
            flex: 1;
            min-width: 150px;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            padding: 12px 25px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s, transform 0.1s;
        }
        
        button:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        button.delete {
            background: #f44336;
        }
        
        button.delete:hover {
            background: #da190b;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        thead {
            background: #667eea;
            color: white;
        }
        
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        tbody tr:hover {
            background: #f5f5f5;
        }
        
        .stock-low {
            color: #f44336;
            font-weight: 600;
        }
        
        .stock-medium {
            color: #ff9800;
            font-weight: 600;
        }
        
        .stock-good {
            color: #4caf50;
            font-weight: 600;
        }
        
        .action-cell {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        @media (max-width: 768px) {
            .form-group {
                flex-direction: column;
            }
            
            input[type="text"],
            input[type="number"] {
                width: 100%;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 10px 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Sistem Rekapan Stok Barang</h1>
            <p>Kelola stok barang Anda dengan mudah</p>
        </div>
        
        <div class="content">
            <?php if (isset($_SESSION['message'])): ?>
                <div class="message">
                    <?php 
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                    ?>
                </div>
            <?php endif; ?>
            
            <div class="add-form">
                <h2>➕ Tambah Barang Baru</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="tambah">
                    <div class="form-group">
                        <input type="text" name="nama_barang" placeholder="Nama Barang" required>
                        <input type="number" name="jumlah" placeholder="Jumlah" value="0" required>
                        <input type="text" name="satuan" placeholder="Satuan (kg/pcs/lembar)" required>
                        <button type="submit">Tambah</button>
                    </div>
                </form>
            </div>
            
            <h2>📊 Daftar Stok Barang</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Terakhir Update</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stok as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                            <td>
                                <span class="<?= $item['jumlah'] == 0 ? 'stock-low' : ($item['jumlah'] < 10 ? 'stock-medium' : 'stock-good') ?>">
                                    <?= $item['jumlah'] ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($item['satuan']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($item['tanggal_update'])) ?></td>
                            <td>
                                <div class="action-cell">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <input type="number" name="jumlah" value="<?= $item['jumlah'] ?>" style="width: 80px;">
                                        <button type="submit">Update</button>
                                    </form>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        <input type="hidden" name="action" value="hapus">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <button type="submit" class="delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>