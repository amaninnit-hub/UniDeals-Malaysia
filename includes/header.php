<?php 
session_start();
?>
<!DOCTYPE html>
<html lang = "en">
  <head>
    <meta charset = "UTF-8">
    <meta name = "viewport" content = "width=device-width, initial scale=1.0">
    <title>UniDeals Malaysia</title>
    <link rel = "stylesheet" href = "/assets/css/style.css">
    <link rel = "stylesheet" href = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href = "https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel = "stylesheet">
  </head>

<body>

<nav class = "navbar">
  <div class = "nav-container">
    <a href = "/index.php" class = "nav-logo">
      <span class = "logo-uni">Uni</span><span class = "logo-deals">Deals</span>
      <span class = "logo-tag">Malaysia</span>
    </a>
    
   <form action="/index.php" method="GET" class="nav-search">
    <i class="fas fa-search"></i>
    <input type="text" name="search" id="searchInput" placeholder="Search deals, brands..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
  </form>

    <div class = "nav-links">
      <a href = "/index.php"><i class = "fas fa-fire"></i> Deals</a>
      <?php if (isset($_SESSION["user_id"])): ?>
        <a href = "/saved.php"><i class = "fas fa-bookmart"></i> Saved</a>
        <a href = "/logout.php"><i class = "fas fa-sign-out-alt"></i> Logout</a>
      <?php else: ?>
        <a href = "/login.php"><i class = "fas fa-user"></i> Login</a>
        <a href = "/register.php" class = "btn-signup">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>      
</nav>
