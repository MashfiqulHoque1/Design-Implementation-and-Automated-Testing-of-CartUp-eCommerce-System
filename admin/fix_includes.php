<?php
// Fix incorrect include paths in admin files

$admin_pages = [
    'add_product.php',
    'categories.php', 
    'orders.php',
    'products.php',
    'users.php'
];

foreach ($admin_pages as $page) {
    $file_path = __DIR__ . '/' . $page;
    if (file_exists($file_path)) {
        $content = file_get_contents($file_path);
        if (strpos($content, "includes/admin_header.php") !== false) {
            $content = str_replace("include 'includes/admin_header.php';", "include '../includes/header.php';", $content);
            file_put_contents($file_path, $content);
            echo "Fixed: $page\n";
        }
    }
}

echo "Include paths fixed!";
?>
