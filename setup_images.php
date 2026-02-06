<?php
// Create placeholder images for products
$products_dir = 'assets/images/products/';

// Create products directory if it doesn't exist
if (!file_exists($products_dir)) {
    mkdir($products_dir, 0755, true);
}

// List of product images from database
$product_images = [
    'laptop.jpg',
    'headphones.jpg', 
    'tshirt.jpg',
    'book.jpg',
    'garden.jpg',
    'yoga.jpg',
    'watch.jpg',
    'jeans.jpg',
    'book_bundle.jpg',
    'shoes.jpg',
    'coffee.jpg',
    'speaker.jpg'
];

// Create placeholder images using base64 encoded PNG
$placeholder_png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

// Create placeholder.jpg in root images folder
file_put_contents('assets/images/placeholder.jpg', $placeholder_png);

// Create product placeholders
foreach ($product_images as $image) {
    $image_path = $products_dir . $image;
    if (!file_exists($image_path)) {
        // Create a simple colored placeholder for each product
        $width = 300;
        $height = 300;
        $image_resource = imagecreatetruecolor($width, $height);
        
        // Generate random color for each product
        $color = imagecolorallocate($image_resource, rand(100, 200), rand(100, 200), rand(100, 200));
        imagefill($image_resource, 0, 0, $color);
        
        // Add text
        $text_color = imagecolorallocate($image_resource, 255, 255, 255);
        $product_name = pathinfo($image, PATHINFO_FILENAME);
        $font_size = 5;
        
        // Center text
        $text_box = imagettfbbox($font_size, 0, 'arial.ttf', $product_name);
        $text_width = $text_box[2] - $text_box[0];
        $text_height = $text_box[1] - $text_box[7];
        $x = ($width - $text_width) / 2;
        $y = ($height - $text_height) / 2;
        
        // Use built-in font if TTF not available
        imagestring($image_resource, $font_size, $x, $y, $product_name, $text_color);
        
        // Save image
        imagejpeg($image_resource, $image_path, 90);
        imagedestroy($image_resource);
    }
}

echo "Product images created successfully!";
echo "<br>Created " . count($product_images) . " product placeholder images.";
echo "<br>Refresh your shop page to see the images.";
?>
