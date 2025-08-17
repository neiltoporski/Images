<?php
$dir = 'uploads/';
$images = [];

// Only allow image files
$allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

if (is_dir($dir)) {
	foreach (scandir($dir) as $file) {
		$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
		if (in_array($ext, $allowedExtensions)) {
			$images[] = $file;
		}
	}
}

echo json_encode($images);
?>
