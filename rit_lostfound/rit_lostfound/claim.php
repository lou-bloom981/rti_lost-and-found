<?php
require 'db_connect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_GET['item_id'])) {
  echo "No item specified.";
  exit;
}

$item_id = intval($_GET['item_id']);

// Fetch found item info
$stmt = $conn->prepare("SELECT * FROM found_items WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
  echo "Item not found.";
  exit;
}
$item = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST["name"]);
  $reg_no = trim($_POST["reg_no"]);
  $department = trim($_POST["department"]);
  $section = trim($_POST["section"]);
  $email = trim($_POST["email"]);
  $message = trim($_POST["message"]);

  // Save claim
  $stmt = $conn->prepare("INSERT INTO claims (item_id, name, reg_no, department, section, email, message) VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("issssss", $item_id, $name, $reg_no, $department, $section, $email, $message);

  if ($stmt->execute()) {
    // Send notification email to person who reported the item
    $founder_email = $item['email'];

    $mail = new PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'ritlostfound@gmail.com';        // <-- your Gmail
      $mail->Password = 'slpg aini nujp zpha';           // <-- your Gmail App Password
      $mail->SMTPSecure = 'tls';
      $mail->Port = 587;

      $mail->setFrom('ritlostfound@gmail.com', 'RIT Lost & Found');
      $mail->addAddress($founder_email);               // Send to the original reporter

      $mail->Subject = 'Someone is claiming your found item';
      $mail->Body = "Hi,\n\nSomeone has claimed the item you reported as found:\n\n" .
                    "Item: {$item['item_type']} - {$item['description']}\n\n" .
                    "Claimed by:\n" .
                    "Name: $name\nReg No: $reg_no\nDept: $department\nSection: $section\nEmail: $email\n\n" .
                    "Message:\n$message\n\n" .
                    "Please contact the student to verify and return the item.";

      $mail->send();
      $success = "✅ Claim submitted and email sent to the item reporter.";
    } catch (Exception $e) {
      $error = "Claim saved, but email failed: {$mail->ErrorInfo}";
    }
  } else {
    $error = "Error submitting claim: " . $stmt->error;
  }
  $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Claim Item</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      font-size: 15px;
      margin-top: 5px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background-color: #0078d7;
      color: white;
      padding: 12px;
      border: none;
      width: 100%;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background-color: #005bb5;
    }
    .success {
      color: green;
      font-weight: bold;
      text-align: center;
      margin-bottom: 15px;
    }
    .error {
      color: red;
      font-weight: bold;
      text-align: center;
      margin-bottom: 15px;
    }
    .item-preview {
      background: #f0f0f0;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Claim This Item</h2>

    <div class="item-preview">
      <p><strong>Item Type:</strong> <?= htmlspecialchars($item['item_type']) ?></p>
      <p><strong>Description:</strong> <?= htmlspecialchars($item['description']) ?></p>
      <p><strong>Found At:</strong> <?= htmlspecialchars($item['location']) ?></p>
      <p><strong>Date Found:</strong> <?= htmlspecialchars($item['date_found']) ?></p>
    </div>

    <?php if (isset($success)) echo "<div class='success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
      <label for="name">Full Name:</label>
      <input type="text" name="name" id="name" required>

      <label for="reg_no">Register Number:</label>
      <input type="text" name="reg_no" id="reg_no" required>

      <label for="department">Department:</label>
      <input type="text" name="department" id="department" required>

      <label for="section">Section:</label>
      <input type="text" name="section" id="section" required>

      <label for="email">Your Email:</label>
      <input type="email" name="email" id="email" required>

      <label for="message">Message (optional):</label>
      <textarea name="message" rows="4" placeholder="Explain how it's yours..."></textarea>

      <button type="submit">Submit Claim</button>
    </form>
  </div>
</body>
</html>
