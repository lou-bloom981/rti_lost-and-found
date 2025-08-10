<?php
require 'db_connect.php';



use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

 

  // Check if required fields exist
  if (
    isset($_POST["itemType"], $_POST["itemDesc"], $_POST["location"], $_POST["dateLost"], $_POST["contact"])
  ) {
    $item_type = trim($_POST["itemType"]);
    $description = trim($_POST["itemDesc"]);
    $location = trim($_POST["location"]);
    $date_lost = trim($_POST["dateLost"]);
    $email = trim($_POST["contact"]);

    // Prepare and execute insert
    $stmt = $conn->prepare("INSERT INTO lost_items (item_type, description, location, date_lost, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $item_type, $description, $location, $date_lost, $email);

    if ($stmt->execute()) {
      echo "Lost item reported successfully!";


      // Try to match found items
      $match_stmt = $conn->prepare("SELECT * FROM found_items WHERE item_type = ? AND location = ?");
      $match_stmt->bind_param("ss", $item_type, $location);
      $match_stmt->execute();
      $matches = $match_stmt->get_result();

      if ($matches->num_rows > 0) {
        while ($found = $matches->fetch_assoc()) {
          $founder_email = $found['email'];

          $mail = new PHPMailer(true);
          try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'ritlostfound@gmail.com';         // your Gmail
            $mail->Password = 'slpg aini nujp zpha';            // your Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('your_email@gmail.com', 'RIT Lost & Found');
            $mail->addAddress($founder_email);

            $mail->Subject = 'Potential Match for Found Item';
            $mail->Body = "Hi,\n\nSomeone has just reported a lost item that may match the item you found:\n\n" .
                          "Item Type: $item_type\nLocation: $location\nDate Lost: $date_lost\n\n" .
                          "Lost Item Description: $description\n" .
                          "Lost Reporter's Email: $email\n\n" .
                          "Please follow up if this might belong to them.";

            $mail->send();
            echo "📬 Match found — email sent to: $founder_email<br>";
          } catch (Exception $e) {
            echo "❗ Match found — but email failed: {$mail->ErrorInfo}<br>";
          }
        }
      } else {
        echo "ℹ️ No matches found for this lost item.";
      }

      $match_stmt->close();
    } else {
      echo "<strong>❌ Error saving to database: " . $stmt->error . "</strong>";
    }

    $stmt->close();
  } else {
    echo "<strong>❌ Missing required form data.</strong>";
  }
}

$conn->close();
?>
