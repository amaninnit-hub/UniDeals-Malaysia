<?php 
session_start();
require_once '../includes/db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  $sql = "SELECT * FROM admins WHERE username = ?";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "s", $username);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $admin = mysqli_fetch_assoc($result);

  if ($admin && password_verify($password, $admin["password"])) {
    $_SESSION["admin_id"] = $admin["id"];
    $_SESSION["admin_username"] = $admin["username"];
    header("Location: index.php");
    exit();
  } else {
    $error = "Invalid username or password";
  }
}
?>
<!DOCTYPE html>
<html lang = "en">
  <head>
    <meta charset = "UTF-8">
    <title>Admin Login - UniDeals</title>
    <link rel = "stylesheet" href = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href = "https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel = "stylesheet">
 
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }

    body {
      display: flex;
      min-height: 100vh;
    }

    .login-visual {
      flex: 1;
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 60px;
      position: relative;
      overflow: hidden;
    }

    .login-visual::before {
      content: '';
      position: absolute;
      width: 400px; 
      height: 400px;
      background: radial-gradient(circle, rgba(249,115,22,0.15) 0%, transparent 70%);
      top: -100px;
      right: -100px;
      border-radius: 50%;
    }

    .login-visual::after {
      content: '';
      position: absolute; 
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(249,115,22,0.15) 0%, transparent 70%);
      bottom: -80px;
      left: -80px;
      border-radius: 50px;
    }

    .visual-logo {
      font-size: 28px;
      font-weight: 800;
      color: white;
      margin-bottom: 24px;
      position: relative; 
      z-index: 1;
    }

    .visual-logo span { color: #f97316; }

    .login-visual h1 {
      font-size: 36px;
      font-weight: 800;
      color: white;
      line-height: 1.3;
      position: relative;
      z-index: 1;
    }

    .login-visual p {
      font-size: 15px;
      color: #94a3b8;
      max-width: 380px;
      line-height: 1.6;
      position: relative;
      z-index: 1;
    }

    .login-form-side {
      width: 460px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #ffffff;
      padding: 40px;
    }

    .login-box {
      width: 100;
      max-width: 340px;
    }

    .login-box .badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background-color: #fef3c7;
      color: #d97706;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 12px;
      border-radius: 50px;
      margin-bottom: 28px;
    }

    .login-box h2 {
      font-size: 26px;
      font-weight: 800;
      color: #1a1a2e;
      margin-bottom: 10px;
    }

    .login-box > p {
      color: #64748b;
      font-size: 14px;
      margin-bottom: 40px;
    }

    .field group {
      margin-bottom: 24px;
    }

    .field-group label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #374151;
      margin-botom: 16px;
    }

    .field-wrapper {
      position: relative;
      margin-bottom: 20px;
    }

    .field-wrapper i {
      position: absolute;
      left: 14px; 
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
      font-size: 14px;
    }

    .field-wrapper input {
      width: 100%;
      padding: 12px 14px 12px 40px;
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      font-size: 14px;
      font-family: 'Inter', sans-serif;
      color: #1a1a2e;
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    .field-wrapper input:focus {
      border-color: #f97316;
      box-shadow: 0 0 0 4px rgba(249,115,22,0.1);
    }

    .btn-login {
      width: 100%;
      padding: 13px;
      background-color: #1a1a2e;
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 700; 
      cursor: pointer;
      font-family: 'Inter', sans-serif;
      transition: background-color 0.2s;
      margin-top: 16px;
    }

    btn-login:hover {
      background-color: #fef2f2;
      color: #dc2626;
      border: 1px solid #fecaca;
      padding: 11px 14px; 
      border-radius: 10px;
      font-size: 13px;
      font-weight: 500; 
      margin-bottom: 20px;
      display: flex;
      align-items: center; 
      gap: 8px;
    }

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #94a3b8;
      text-decoration: none;
      font-size: 13px;
      margin-top: 32px
    }

    .back-link:hover { color: #1a1a2e; }
    
    @media (max-widt: 800px) {
      .login-visual { display: none; }
      .login-form-side { width: 100%; }
    }
  </style> 
  </head>
    
  <body>

  <div class = "login-visual">
    <div class = "visual-logo">Uni<span>Deals</span> Malaysia</div>
    <h1>Manage deals across every Malaysian university, from one dashboard.</h1>
    <p>Post new deals, manage merchants, and keep every student discount accurate and up to date.</p>
  </div>
  
  <div class = "login-form-side">
    <div class = "login-box">
      <span class = "badge"><i class = "fas fa-lock"></i> Admin Access</span>
      <h2>Welcome back</h2>
      <p>Sign in to manage UniDeals.</p>

      <?php if ($error): ?>
        <div class = "alert-error"><i class = "fas fa-circle-exclamation"></i> <?php echo $error; ?></div>
      <?php endif; ?>

      <form method = "POST">
        <div class = "field-group">
          <label>Username</label>
          <div class = "field-wrapper">
            <i class = "fas fa-user"></i>
            <input type = "text" name = "username" placeholder="Enter username" required>
          </div>
        </div>
        <div class = "field-group">
          <label>Password</label>
          <div class = "field-wrapper">
            <i class = "fas fa-key"></i>
            <input type = "password" name = "password" placeholder = "Enter password" required>
        </div>
        <button type = "submit" class = "btn-login">Sign In</button>
      </form>
      
      <a href = "/index.php" class = "bank-link"><i class = "fas fa-arrow-left"></i> Back to UniDeals</a>
    </div>
  </div>

  </body>
  </html>