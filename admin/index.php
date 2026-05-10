<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

// Fetch all available images
$sql = "SELECT * FROM homepage_images";
$result = $conn->query($sql);
$images = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $images[$row['section_name']] = $row['image_path'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Arjun Rental</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e3000f;
            --primary-hover: #b3000c;
            --secondary: #0b5cff;
            --secondary-hover: #0046d1;
            --bg: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --radius-lg: 12px;
            --radius-sm: 6px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
            --transition: all 0.2s ease-in-out;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .header {
            background: linear-gradient(135deg, var(--primary) 0%, #ff2a3a 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(227, 0, 15, 0.15);
        }

        .header h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .header a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .header a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 30px;
            letter-spacing: -0.025rem;
        }

        .section-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            padding: 30px;
            margin-bottom: 30px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .section-card:hover {
            box-shadow: var(--shadow-hover);
        }

        .section-card h3 {
            margin-top: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-main);
            padding-bottom: 15px;
            border-bottom: 2px solid var(--bg);
            margin-bottom: 25px;
        }

        .image-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .sub-image-section {
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #fafafa;
        }

        h4 {
            margin: 0;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .preview-img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: var(--radius-sm);
            display: block;
            border: 1px solid #e5e7eb;
            background-color: #fff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        input[type="file"] {
            flex: 1;
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        input[type="file"]::file-selector-button {
            padding: 8px 16px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: white;
            color: var(--text-main);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-right: 15px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        input[type="file"]::file-selector-button:hover {
            background: var(--bg);
        }

        .btn {
            padding: 10px 24px;
            background: var(--secondary);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.875rem;
            box-shadow: 0 2px 4px rgba(11, 92, 255, 0.2);
        }

        .btn:hover {
            background: var(--secondary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(11, 92, 255, 0.3);
        }

        .success,
        .error {
            padding: 16px;
            border-radius: var(--radius-sm);
            font-weight: 500;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Admin Dashboard</h2>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h2 class="page-title">Kelola Gambar Homepage</h2>

        <?php
        if (isset($_SESSION['msg'])) {
            echo "<p class='success'>" . $_SESSION['msg'] . "</p>";
            unset($_SESSION['msg']);
        }
        if (isset($_SESSION['err'])) {
            echo "<p class='error'>" . $_SESSION['err'] . "</p>";
            unset($_SESSION['err']);
        }

        // Definisi bagian-bagian gambar di homepage dan array kuncinya
        $sections = [
            'hero_background' => [
                'label' => 'Background Hero (Utama)',
                'keys' => ['hero_background']
            ],
            'tenda_rata' => [
                'label' => 'Gambar Tenda Rata / Plafon',
                'keys' => ['tenda_rata_img_1', 'tenda_rata_img_2', 'tenda_rata_img_3', 'tenda_rata_img_4', 'tenda_rata_img_5', 'tenda_rata_img_6']
            ],
            'tenda_sarnafil' => [
                'label' => 'Gambar Tenda Sarnafil',
                'keys' => ['tenda_sarna_img_2', 'tenda_sarna_img_3', 'tenda_sarna_img_5', 'tenda_sarna_img_6']
            ],
            'tenda_dome' => [
                'label' => 'Gambar Tenda Dome / Lengkung',
                'keys' => ['tenda_dome_img_1', 'tenda_dome_img_2']
            ],
            'tenda_roder' => [
                'label' => 'Gambar Tenda Roder',
                'keys' => ['tenda_roder_img_1', 'tenda_roder_img_2', 'tenda_roder_img_3', 'tenda_roder_img_4', 'tenda_roder_img_5', 'tenda_roder_img_6', 'tenda_roder_img_7']
            ],
            'meja_bulat' => [
                'label' => 'Gambar Meja Bulat',
                'keys' => ['meja_bulat_img_1', 'meja_bulat_img_2', 'meja_bulat_img_3']
            ],
            'kursi_plastik' => [
                'label' => 'Gambar Kursi Plastik',
                'keys' => ['kursi_plastik_img_1', 'kursi_plastik_img_2']
            ],
            'sofa_putih' => [
                'label' => 'Gambar Sofa & Meja VIP',
                'keys' => ['sofa_img_1', 'sofa_img_2']
            ]
        ];

        foreach ($sections as $sectionKey => $sectionData) {
            ?>
            <div class="section-card">
                <h3>
                    <?php echo $sectionData['label']; ?>
                </h3>
                <div class="image-grid">
                    <?php foreach ($sectionData['keys'] as $index => $imgKey):
                        $current_img = isset($images[$imgKey]) ? '../' . $images[$imgKey] : '';
                        ?>
                        <div class="sub-image-section">
                            <h4>
                                <?php
                                if (count($sectionData['keys']) > 1) {
                                    echo "Foto " . ($index + 1);
                                } else {
                                    echo "Foto Utama";
                                }
                                ?>
                            </h4>

                            <?php if ($current_img && file_exists('../' . $images[$imgKey])): ?>
                                <img src="<?php echo $current_img; ?>" class="preview-img" alt="Preview">
                            <?php else: ?>
                                <div class="preview-img" style="display: flex; align-items: center; justify-content: center;">
                                    <p style="color:#a1a1aa; font-size: 0.8rem; margin: 0; text-align: center; padding: 10px;">Belum
                                        ada gambar</p>
                                </div>
                            <?php endif; ?>

                            <form action="upload.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="section_name" value="<?php echo $imgKey; ?>">
                                <div class="form-group">
                                    <input type="file" name="image" accept="image/*" required>
                                    <button type="submit" class="btn" style="width: 100%;">Upload / Ganti</button>
                                </div>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</body>

</html>