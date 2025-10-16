<?php
$totalBayar = 0;
$jenisKendaraan = "";
$lamaParkir = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jenisKendaraan = $_POST["jenisKendaraan"];
    $lamaParkir = (int) $_POST["lamaParkir"];
    if ($jenisKendaraan == "Motor") {
        if ($lamaParkir <= 3) {
            $totalBayar = 2000 * $lamaParkir;
        } else {
            $totalBayar = (2000 * 3) + (1000 * ($lamaParkir - 3));
        }
    } elseif ($jenisKendaraan == "Mobil") {
        if ($lamaParkir <= 3) {
            $totalBayar = 5000 * $lamaParkir;
        } else {
            $totalBayar = (5000 * 3) + (2000 * ($lamaParkir - 3));
        }
    } else {
        $totalBayar = -1;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Parkir Modern</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 420px;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h2 {
            color: #667eea;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 14px;
        }

        select, input[type="number"] {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        select:focus, input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23667eea' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
        }

        button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        button:active {
            transform: translateY(0);
        }

        .struk {
            margin-top: 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .struk h3 {
            text-align: center;
            color: #667eea;
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #667eea;
        }

        .struk-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .struk-item:last-child {
            border-bottom: none;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid #667eea;
        }

        .struk-label {
            color: #666;
            font-weight: 500;
        }

        .struk-value {
            color: #333;
            font-weight: 700;
        }

        .struk-total {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
            text-align: center;
        }

        .struk-total .amount {
            font-size: 24px;
            font-weight: 700;
        }

        .error {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            margin-top: 20px;
            border: 2px solid #fcc;
            animation: shake 0.5s ease-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .icon {
            display: inline-block;
            margin-right: 8px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 30px 20px;
            }
            
            .header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🚗 Sistem Parkir</h2>
            <p>Hitung tarif parkir dengan mudah</p>
        </div>
        
        <form method="POST">
            <div class="form-group">
                <label for="jenisKendaraan">
                    <span class="icon">🚘</span>Jenis Kendaraan
                </label>
                <select name="jenisKendaraan" id="jenisKendaraan" required>
                    <option value="">-- Pilih Kendaraan --</option>
                    <option value="Motor" <?php if($jenisKendaraan=="Motor") echo "selected"; ?>>🏍️ Motor</option>
                    <option value="Mobil" <?php if($jenisKendaraan=="Mobil") echo "selected"; ?>>🚙 Mobil</option>
                </select>
            </div>

            <div class="form-group">
                <label for="lamaParkir">
                    <span class="icon">⏱️</span>Lama Parkir (jam)
                </label>
                <input type="number" name="lamaParkir" id="lamaParkir" min="1" required value="<?php echo $lamaParkir > 0 ? $lamaParkir : ''; ?>" placeholder="Masukkan jumlah jam">
            </div>

            <button type="submit">
                <span class="icon">💳</span>Hitung Tarif
            </button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php if ($totalBayar >= 0): ?>
                <div class="struk">
                    <h3>📄 STRUK PARKIR</h3>
                    <div class="struk-item">
                        <span class="struk-label">Kendaraan</span>
                        <span class="struk-value"><?php echo $jenisKendaraan; ?></span>
                    </div>
                    <div class="struk-item">
                        <span class="struk-label">Durasi</span>
                        <span class="struk-value"><?php echo $lamaParkir; ?> Jam</span>
                    </div>
                    <div class="struk-total">
                        <div style="font-size: 14px; margin-bottom: 5px;">Total Pembayaran</div>
                        <div class="amount">Rp <?php echo number_format($totalBayar, 0, ',', '.'); ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="error">
                    ⚠️ Jenis kendaraan tidak valid!
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>