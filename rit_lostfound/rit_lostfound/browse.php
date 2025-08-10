<?php
require 'db_connect.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Handle filter dropdown
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'All';

if ($filter !== 'All') {
    $stmt = $conn->prepare("SELECT * FROM found_items WHERE item_type = ? ORDER BY submitted_at DESC");
    $stmt->bind_param("s", $filter);
} else {
    $stmt = $conn->prepare("SELECT * FROM found_items ORDER BY submitted_at DESC");
}

$stmt->execute();
$result = $stmt->get_result();
$item_count = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Browse Found Items - RIT</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      margin: 0;
      background-color: #f4f4f4;
    }
    header {
      background-color: #000;
      color: white;
      text-align: center;
      padding: 20px;
    }
    nav {
      background-color: #111;
    }
    .nav-links {
      list-style: none;
      display: flex;
      justify-content: center;
      margin: 0;
      padding: 0;
    }
    .nav-links li {
      margin: 0 20px;
    }
    .nav-links a {
      color: white;
      text-decoration: none;
      padding: 14px 0;
      display: block;
      font-weight: bold;
    }
    .nav-links a:hover {
      color: #0078d7;
    }
    .search-container {
      text-align: center;
      margin: 20px;
    }
    select {
      padding: 10px;
      font-size: 16px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .items-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 20px;
    }
    .item-card {
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      width: 300px;
    }
    .item-card h3 {
      margin-top: 0;
      font-size: 20px;
    }
    .item-card p {
      margin: 6px 0;
      font-size: 14px;
    }
    .claim-btn {
      margin-top: 10px;
      display: inline-block;
      background-color: #0078d7;
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .claim-btn:hover {
      background-color: #005bb5;
    }
    .image-btn {
      background-color: #444;
      margin-left: 10px;
    }
    .status-count {
      text-align: center;
      font-weight: bold;
      font-size: 16px;
      margin-top: 10px;
    }
    @media (max-width: 600px) {
  .nav-links {
    flex-direction: column;
    align-items: center;
  }

  .nav-links li {
    margin: 10px 0;
  }

  .items-container {
    flex-direction: column;
    align-items: center;
  }

  .item-card {
    width: 90%;
  }

  select {
    width: 90%;
  }

  .status-count {
    font-size: 14px;
    padding: 0 10px;
  }
}

  </style>
</head>
<body>

<header>
  <h1>Browse Found Items</h1>
</header>

<nav>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="lost.html">Report Lost</a></li>
    <li><a href="found.html">Report Found</a></li>
    <li><a href="browse.php">Browse</a></li>
    <li><a href="about.html">About</a></li>
  </ul>
</nav>

<div class="search-container">
  <form method="GET" action="browse.php">
    <select name="filter" onchange="this.form.submit()">
      <option value="All" <?php if ($filter === 'All') echo 'selected'; ?>>All</option>
      <option value="Mobile" <?php if ($filter === 'Mobile') echo 'selected'; ?>>Mobile</option>
      <option value="Headphones" <?php if ($filter === 'Headphones') echo 'selected'; ?>>Headphones</option>
      <option value="ID Card" <?php if ($filter === 'ID Card') echo 'selected'; ?>>ID Card</option>
      <option value="Ornaments" <?php if ($filter === 'Ornaments') echo 'selected'; ?>>Ornaments</option>
      <option value="Others" <?php if ($filter === 'Others') echo 'selected'; ?>>Others</option>
    </select>
  </form>
</div>

<p class="status-count">
  <?php
    if ($filter !== 'All') {
      echo "Showing $item_count " . htmlspecialchars($filter) . " item" . ($item_count != 1 ? 's' : '');
    } else {
      echo "Showing all $item_count items";
    }
  ?>
</p>

<div class="items-container">
<?php
if ($item_count > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='item-card'>";
        echo "<h3>" . htmlspecialchars($row['item_type']) . "</h3>";
        echo "<p><strong>Description:</strong> " . htmlspecialchars($row['description']) . "</p>";
        echo "<p><strong>Found at:</strong> " . htmlspecialchars($row['location']) . "</p>";
        echo "<p><strong>Date Found:</strong> " . htmlspecialchars($row['date_found']) . "</p>";
        echo "<p><strong>Reported by:</strong> " . htmlspecialchars($row['email']) . "</p>";
        echo "<a class='claim-btn' href='claim.php?item_id=" . $row['id'] . "'>Claim</a>";
        if (!empty($row['image_path'])) {
            echo "<a class='claim-btn image-btn' target='_blank' href='" . htmlspecialchars($row['image_path']) . "'>View Image</a>";
        }
        echo "</div>";
    }
} else {
    echo "<p style='text-align:center;'>No items found.</p>";
}
?>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
