<?php
$content = file_get_contents('index.php');

$matches = [];
preg_match_all('/(?:src|href|data-thumbnail)="([^"]*?wp-content\/uploads\/[^"]+\.(?:jpg|jpeg|png|svg))"/i', $content, $matches);

$unique_urls = array_values(array_unique($matches[1]));

// remove domains to keep relative paths
foreach ($unique_urls as &$url) {
    $url = preg_replace('/^https?:\/\/[^\/]+\//i', '', $url);
}
$unique_urls = array_values(array_unique($unique_urls));

file_put_contents('images_list.json', json_encode($unique_urls, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
