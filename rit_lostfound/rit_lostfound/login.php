
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login - Lost & Found RIT</title>
  <style>
    body {
      background-color: #f4f4f4;
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-box {
      background-color: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      width: 350px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #111;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #111;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: #333;
    }

    .signup-link {
      margin-top: 15px;
      font-size: 14px;
    }

    .signup-link a {
      color: #0078d7;
      text-decoration: none;
    }
    @media (max-width: 600px) {
  .login-box {
    width: 90%;
    padding: 20px;
  }

  input, button {
    font-size: 16px;
    padding: 10px;
  }
}

  </style>
</head>
<body>

  <div class="login-box">
    <h2>Login</h2>
    <?php
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'user') {
        echo "<p style='color:red; font-size:14px;'>User not found.</p>";
    } elseif ($_GET['error'] === 'pass') {
        echo "<p style='color:red; font-size:14px;'>Incorrect password.</p>";
    }
}
?>

    <form action="login_process.php" method="POST">
      <input type="email" name="email" placeholder="Email" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit">Log In</button>
    </form>
    <div class="signup-link">
      Don't have an account? <a href="signup.html">Sign up</a>
    </div>
  </div>

</body>
</html>
