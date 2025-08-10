<?php
session_start();
if (!isset($_SESSION['user_logged_in'])) {
  echo "Redirecting to login...";
  header("Location: login.php");
  exit;
} else {
  echo "✅ Logged in<br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - Lost and Found RIT</title>
  <style>
    body {
      font-family: 'Helvetica Neue', 'Montserrat', 'Arial', sans-serif;
      margin: 0;
      background-color: #ffffff;
      color: #111;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    header {
      background-color: #000;
      color: white;
      padding: 20px;
      text-align: center;
    }
    nav {
      display: flex;
      justify-content: center;
      background: #f0f0f0;
      padding: 15px 0;
    }
    nav a {
      margin: 0 20px;
      text-decoration: none;
      color: #111;
      font-weight: 600;
      font-size: 18px;
      transition: color 0.3s ease;
    }
    nav a:hover {
      color: #0078d7;
    }
    .content {
      flex: 1;
      padding: 40px 20px;
      text-align: center;
    }
    .content h2 {
      font-size: 32px;
      margin-bottom: 20px;
    }
    .content p {
      font-size: 18px;
    }
    footer {
      background-color: #000;
      color: white;
      text-align: center;
      padding: 15px;
    }
    .logout-container {
  display: flex;
  justify-content: flex-end;
  margin: 10px 20px;
}
.logout-button {
  background-color: #e60000;
  color: white;
  padding: 10px 20px;
  font-size: 16px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.logout-button:hover {
  background-color: #ff3333;
}
nav {
  background-color: #111;
  padding: 0 20px;
}
.nav-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.logo img {
  height: 50px;
}
.nav-links {
  list-style: none;
  display: flex;
  margin: 0;
  padding: 0;
}
.nav-links li {
  margin: 0 20px;
}
.nav-links a {
  display: block;
  padding: 14px 0;
  color: white;
  text-decoration: none;
  font-weight: bold;
}
.nav-links a:hover {
  color: #0078d7;
}
@media (max-width: 600px) {
  nav .nav-container {
    flex-direction: column;
    align-items: center;
  }

  .nav-links {
    flex-direction: column;
    align-items: center;
  }

  .nav-links li {
    margin: 10px 0;
  }

  .content h2 {
    font-size: 24px;
  }

  .content p {
    font-size: 16px;
  }

  .logout-container {
    justify-content: center;
    margin: 10px auto;
  }

  .logout-button {
    width: 80%;
    font-size: 16px;
  }
}



  </style>
</head>
<body>

<header>
  <h1>Lost and Found - RIT</h1>
  <p>Helping Students Find Their Lost Items</p>
</header>

<nav>
    <div class="nav-container">
     
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="lost.html">Report Lost</a></li>
        <li><a href="found.html">Report Found</a></li>
        <li><a href="browse.php">Browse Items</a></li>
        <li><a href="about.html">About</a></li>
      </ul>
    </div>
  </nav>
  
<div class="logout-container">
   <a href="logout.php" class="logout-button">Logout</a>

  </div>
  

<div class="content">
  <h2>Welcome to RIT Lost and Found System</h2>
  <p>Quickly report lost items, report found items, or browse through found articles!</p>
</div>

<footer>
  &copy; 2025 RIT Chennai.
</footer>

    

</body>
</html>