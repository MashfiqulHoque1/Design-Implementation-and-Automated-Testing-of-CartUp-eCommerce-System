<?php
// This script updates all admin pages to remove Settings and Reports, and add View Website and Logout

$admin_pages = [
    'index.php',
    'products.php', 
    'categories.php',
    'orders.php',
    'users.php',
    'add_product.php',
    'edit_product.php'
];

$old_nav = '                            <a href="reports.php" class="nav-link">
                                <i class="fas fa-chart-bar me-2"></i>Reports
                            </a>
                            <a href="settings.php" class="nav-link">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a>';

$new_nav = '                            <a href="../index.php" class="nav-link" target="_blank">
                                <i class="fas fa-eye me-2"></i>View Website
                            </a>
                            <a href="../logout.php" class="nav-link">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>';

foreach ($admin_pages as $page) {
    $file_path = __DIR__ . '/' . $page;
    if (file_exists($file_path)) {
        $content = file_get_contents($file_path);
        if (strpos($content, 'reports.php') !== false) {
            $content = str_replace($old_nav, $new_nav, $content);
            file_put_contents($file_path, $content);
            echo "Updated: $page\n";
        }
    }
}

echo "Sidebar update completed!";
?>
