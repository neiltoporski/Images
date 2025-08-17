<?php
// Define the target folder for uploaded images
$targetDir = "uploads/";

// Create full path with original file name
$targetFile = $targetDir . basename($_FILES["image"]["name"]);

// Check if file is an actual image
if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {
	$check = getimagesize($_FILES["image"]["tmp_name"]);
	if ($check !== false) {
		// Optional: Limit file size (e.g., 2MB)
		if ($_FILES["image"]["size"] > 2 * 1024 * 1024) {
			echo "File is too large.";
			exit;
		}

		// Optional: Only allow specific formats
		$allowed = ['jpg', 'jpeg', 'png', 'gif'];
		$ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
		if (!in_array($ext, $allowed)) {
			echo "Only JPG, JPEG, PNG, and GIF files are allowed.";
			exit;
		}

		// Move uploaded file to destination
		if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
			echo "Image uploaded successfully to: " . $targetFile;
		} else {
			echo "Error uploading file.";
		}
	} else {
		echo "File is not an image.";
	}
} else {
	echo "No image file uploaded or error occurred.";
}
?>
