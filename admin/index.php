<?php 
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION["admin_id"])) {
  header("Location: login.php");
  exit();
}

$totalDeals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM deals"))["count"];
$activeDeals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM deals WHERE is_active = 1"))["count"]; 
$totalMerchants = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM merchants"))["count"];
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM users"))["count"];
?>
<!DOCTYPE html> 
<html lang = "en">
  <head> 
    <meta charset = "UTF-8">
    <title>Admin Dashbaord - UniDeals</title>
    <link rel = "stylesheet" href = "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href = "https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel = "stylesheet">
    <style>
      * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
      body { background-color: #f8f9fa; display: flex; min-height: 100vh; }

      .sidebar {
        width: 240px;
        background-color: #1a1a2e;
        padding: 24px 16px;
        display: flex;
        flex-direction: column;
      }

      .sidebar-logo {
        font-size: 20px;
        font-weight: 800;
        color: white;
        padding: 0 12px 24px;
        margin-bottom: 12px;
        border-bottom: 1px solid #2d2d44; 
      }

      .sidebar-logo span { color: #f97316; }

      .sidebar-nav a {
        display: flex;
        align-items: center;
        gap: 12px; 
        color: #94a3b8;
        text-decoration: none;
        padding: 11px 12px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 4px;
        transition: all 0.2s;
      }

      .sidebar-nav a:hover, .sidebar-nav a.active {
        background-color: #2d2d44;
        color: white;
      }

      .sidebar-nav a.active { color: #f97316; }

      .sidebar-footer {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #2d2d44;
      }

      .sidebar-footer a {
        display: flex; 
        align-items: center; 
        gap: 12px; 
        color: #94a3b8;
        text-decoration: none;
        padding: 11px 12px;
        font-size: 14px;
        font-weight: 500;
      }

      .sidebar-footer a:hover { color: #ef4444; }

      .main-content {
        flex: 1;
        padding: 32px 40px;
      }

      .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center; 
        margin-bottom: 32px;
      }

      .page-header h1 {
        font-size: 26px;
        font-weight: 800;
        color: #1a1a2e;
      }

      .page-header p {
        color: #64748b;
        font-size: 14px;
        margin-top: 4px;
      }

      .btn-add {
        background-color: #f97316;
        color: white; 
        text-decoration: none; 
        padding: 11px 20px;
        border-radius: 10px; 
        font-size: 14px;
        display: flex; 
        align-items: center;
        gap: 8px;
      }

      .btn-add:hover { background-color: #ea6c0a; }

      .stats-grid {
        display: grid; 
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 32px;
      }

      .stat-card {
        background: white;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      }

      .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center; 
        font-size: 18px;
        margin-bottom: 14px;
      }

      .stat-card:nth-child(1) .stat-icon { background: #fef3c7; color: #d97706; }
      .stat-card:nth-child(2) .stat-icon { background: #dcfce7; color: #16a34a; }
      .stat-card:nth-child(3) .stat-icon { background: #dbeafe; color: #2563eb; }
      .stat-card:nth-child(4) .stat-icon { background: #fce7f3; color: #db2777; }

      .stat-card h3 {
        font-size: 28px; 
        font-weight: 800;
        color: #1a1a2e;
      }

      .stat-card p {
        font-size: 13px;
        color: #64748b;
        margin-top: 4px'
      }

      .welcome-card {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
        border-radius: 16px;
        padding: 32px; 
        color: white; 
      }

      .welcome-card h2 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
      }

      .welcome-card p {
        color: #94a3b8;
        font-size: 14px;
        max-width: 500px;
        line-height: 1.6;
      }
    </style>
  </head>
<bodY>

<div class = "sidebar">
  <div class = "sidebar-logo">Uni<span>Deals</span></div>
  <nav class = "sidebar-nav">
    <a href = "index.php" class = "active"><i class = "fas fa-chart-line"></i> Dashboard</a>
    <a href = "deals.php"><i class = "fas fa-tag"></i> Deals</a>
    <a href = "merchants.php"><i class = "fas fa-store"></i> Merchants</a>
  </nav>
  <div class = "sidebar-footer">
    <a href = "../index.php"><i class = "fas fa-eye"></i> View Site</a>
    <a href = "logout.php"><i class = "fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div> 

<div class = "main-content">
  <div class = "page-header">
    <div> 
      <h1>Dashboard</h1>
      <p>Welcome back, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?></p>
    </div>
    <a href = "add-deal.php" class = "btn-add"><i class = "fas fa-plus"></i> Add New Deal</a>
  </div>

  <div class = "stats-grid">
    <div class = "stat-card">
      <div class = "stat-icon"><i class = "fas fa-tag"></i></div>
      <h3><?php echo $totalDeals; ?></h3>
      <p>Total Deals</p>
    </div>
    <div class = "stat-card">
      <div class = "stat-icon"><i class = "fas fa-circle-check"></i></div> 
      <h3><?php echo $activeDeals; ?></h3>
      <p>Active Deals</p>
    </div>
    <div class = "stat-card">
      <div class = "stat-icon"><i class = "fas fa-store"></i></div> 
      <h3><?php echo $totalMerchants; ?></h3>
      <p>Merchants</p>
    </div>
    <div class = "stat-card">
      <div class = "stat-icon"><i class = "fas fa-users"></i></div> 
      <h3><?php echo $totalUsers; ?></h3>
      <p>Registered Students</p>
    </div>
  </div>

  <div class = "welcome-card">
    <h2>Manage UniDeals Malaysia</h2>
    <p>Add new deals, manage merchants, and keep discounts accurate for students across every university. Use the siebar to navigate between sections.</p>
  </div>
</div> 

</body>
</html>