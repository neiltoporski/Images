<?php
// Only allow POST requests with JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$data = json_decode(file_get_contents("php://input"), true);

	if (!isset($data['filename'])) {
		http_response_code(400);
		echo "Missing filename.";
		exit;
	}

	$file = 'uploads/' . basename($data['filename']);

	// Ensure it's an image file before deleting
	$allowed = ['jpg', 'jpeg', 'png', 'gif'];
	$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
	if (!in_array($ext, $allowed)) {
		http_response_code(400);
		echo "Invalid file type.";
		exit;
	}

	if (file_exists($file)) {
		unlink($file);
		echo "Image deleted.";
	} else {
		echo "File not found.";
	}
} else {
	http_response_code(405);
	echo "Method not allowed.";
}
?>
