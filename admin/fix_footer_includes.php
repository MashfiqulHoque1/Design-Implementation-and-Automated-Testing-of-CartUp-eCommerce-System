<?php
// Fix incorrect footer include paths in admin files

$admin_pages = [
    'add_product.php',
    'categories.php', 
    'orders.php',
    'products.php',
    'users.php',
    'edit_product.php'
];

foreach ($admin_pages as $page) {
    $file_path = __DIR__ . '/' . $page;
    if (file_exists($file_path)) {
        $content = file_get_contents($file_path);
        if (strpos($content, "includes/admin_footer.php") !== false) {
            $content = str_replace("include 'includes/admin_footer.php';", "include '../includes/footer.php';", $content);
            file_put_contents($file_path, $content);
            echo "Fixed footer: $page\n";
        }
    }
}

echo "Footer include paths fixed!";
?>
