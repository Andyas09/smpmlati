<?php
function resizeImage($source, $dest, $width, $height) {
    list($w, $h) = getimagesize($source);
    $img = imagecreatefrompng($source);
    $newImg = imagecreatetruecolor($width, $height);
    
    // Preserve transparency
    imagealphablending($newImg, false);
    imagesavealpha($newImg, true);
    $transparent = imagecolorallocatealpha($newImg, 255, 255, 255, 127);
    imagefilledrectangle($newImg, 0, 0, $width, $height, $transparent);
    
    imagecopyresampled($newImg, $img, 0, 0, 0, 0, $width, $height, $w, $h);
    imagepng($newImg, $dest, 9); // Max compression
    imagedestroy($img);
    imagedestroy($newImg);
}

resizeImage('c:/xampp/htdocs/ppdb_aisya/assets/images/signature.png', 'c:/xampp/htdocs/ppdb_aisya/assets/images/signature_small.png', 300, 150);
resizeImage('c:/xampp/htdocs/ppdb_aisya/assets/images/stamp.png', 'c:/xampp/htdocs/ppdb_aisya/assets/images/stamp_small.png', 200, 200);
echo "Resizing complete.";
?>
