<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $item_type = $_POST["itemType"];
  $description = $_POST["itemDesc"];
  $location = $_POST["location"];
  $date_found = $_POST["dateFound"];
  $email = $_POST["contact"];

  // Handle image upload
  $target_dir = "images/";
  $image_name = basename($_FILES["itemImage"]["name"]);
  $target_file = $target_dir . time() . "_" . $image_name;
  $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

  // Check if file is an actual image
  $check = getimagesize($_FILES["itemImage"]["tmp_name"]);
  if ($check === false) {
    die("File is not an image.");
  }

  // Limit file size (e.g. 1MB)
  if ($_FILES["itemImage"]["size"] > 1000000) {
    die("Image file is too large. Please upload < 1MB.");
  }

  // Allow only JPG, JPEG, PNG
  if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
    die("Only JPG, JPEG, and PNG files are allowed.");
  }

  // Save file
  if (!move_uploaded_file($_FILES["itemImage"]["tmp_name"], $target_file)) {
    die("Sorry, there was an error uploading your file.");
  }

  // Save to database
  $stmt = $conn->prepare("INSERT INTO found_items (item_type, description, location, date_found, email, image_path) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssss", $item_type, $description, $location, $date_found, $email, $target_file);

  if ($stmt->execute()) {
    echo "Found item reported successfully!";
  } else {
    echo "Error: " . $stmt->error;
  }

  $stmt->close();
  $conn->close();
}
?>
