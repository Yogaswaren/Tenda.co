<?php
$mapping = [
    // Tenda Rata Gallery
    "IMG-20231002-WA0005-300x169.jpg" => "tenda_rata_img_1",
    "IMG-20230930-WA0019.jpg" => "tenda_rata_img_2",
    "WhatsApp-Image-2023-06-06-at-15.44.06.jpg" => "tenda_rata_img_3",
    "WhatsApp-Image-2023-06-06-at-15.44.06-300x169.jpg" => "tenda_rata_img_3", // thumbnail
    "IMG-20231203-WA0006.jpg" => "tenda_rata_img_4",
    "IMG-20231203-WA0006-300x300.jpg" => "tenda_rata_img_4",
    "IMG-20240216-WA0013-300x169.jpg" => "tenda_rata_img_5",
    "IMG-20240217-WA0006.jpg" => "tenda_rata_img_6",
    "IMG-20240217-WA0006-300x225.jpg" => "tenda_rata_img_6",

    // Tenda Sarnafil
    "PXL_20230522_014724914.MP_-768x576-1.jpg" => "tenda_sarna_img_2",
    "IMG-20231209-WA0031-1024x768.jpg" => "tenda_sarna_img_3",
    "PXL_20230601_233040626.MP_-300x225.jpg" => "tenda_sarna_img_5",
    "IMG-20231216-WA0026-300x169.jpg" => "tenda_sarna_img_6",

    // Tenda Dome
    "WhatsApp-Image-2023-04-04-at-11.33.215-1.jpg" => "tenda_dome_img_2",

    // Tenda Roder
    "IMG-20240120-WA0001-1.jpg" => "tenda_roder_img_1",
    "IMG-20240120-WA0001-1-300x169.jpg" => "tenda_roder_img_1",
    "WhatsApp-Image-2023-05-15-at-08.48.28.jpg" => "tenda_roder_img_2",
    "WhatsApp-Image-2023-05-15-at-08.48.28-300x225.jpg" => "tenda_roder_img_2",
    "WhatsApp-Image-2023-06-06-at-15.44.061.jpg" => "tenda_roder_img_3",
    "WhatsApp-Image-2023-06-06-at-15.44.061-300x169.jpg" => "tenda_roder_img_3",
    "IMG-20240120-WA0000.jpg" => "tenda_roder_img_4",
    "IMG-20240120-WA0000-300x169.jpg" => "tenda_roder_img_4",
    "PXL_20230602_171952547.NIGHT_-scaled.jpg" => "tenda_roder_img_5",
    "PXL_20230602_171952547.NIGHT_-300x225.jpg" => "tenda_roder_img_5",
    "PXL_20230520_013551986.MP_-scaled.jpg" => "tenda_roder_img_6",
    "PXL_20230520_013551986.MP_-300x225.jpg" => "tenda_roder_img_6",
    "PXL_20230601_232839164.MP_-scaled.jpg" => "tenda_roder_img_7",
    "PXL_20230601_232839164.MP_-300x225.jpg" => "tenda_roder_img_7",

    // Produk Kami
    "PXL_20230521_125741389.MP_-2048x1536-1-1024x768.jpg" => "meja_bulat_img_1",
    "PXL_20230521_125647954.MP_-scaled-e1685955825682-1024x1024.jpg" => "meja_bulat_img_2",
    "PXL_20230521_125851097.MP_-1024x768-1.jpg" => "meja_bulat_img_3",

    "panggung-event-indoor-1024x471.jpg" => "kursi_plastik_img_1",
    "WhatsApp-Image-2023-05-12-at-13.15.05-768x576-1.jpg" => "kursi_plastik_img_2",

    "WhatsApp-Image-2023-06-06-at-06.26.51-768x576-1.jpg" => "sofa_img_1",
    "WhatsApp-Image-2023-05-03-at-16.54.16-768x576-1.jpg" => "sofa_img_2"
];

$content = file_get_contents('index.php');
$sqls = [];

foreach ($mapping as $filename => $varName) {
    if (!isset($sqls[$varName])) {
        if (preg_match('/wp-content\/uploads\/[a-zA-Z0-9_\-\.\/]+' . preg_quote($filename, '/') . '/i', $content, $m)) {
            $fullPath = $m[0];
            $sqls[$varName] = "INSERT INTO homepage_images (section_name, image_path) VALUES ('$varName', '$fullPath');";
        }
    }

    $replacement = '<?php echo $' . $varName . '; ?>';
    $content = preg_replace('/src="[^"]*?' . preg_quote($filename, '/') . '"/i', 'src="' . $replacement . '"', $content);
    $content = preg_replace('/href="[^"]*?' . preg_quote($filename, '/') . '"/i', 'href="' . $replacement . '"', $content);
    $content = preg_replace('/data-thumbnail="[^"]*?' . preg_quote($filename, '/') . '"/i', 'data-thumbnail="' . $replacement . '"', $content);
}

file_put_contents('index.php', $content);
file_put_contents('seed_images.sql', implode("\n", $sqls));
echo "Done";
