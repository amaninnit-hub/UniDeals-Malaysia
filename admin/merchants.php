<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $website_url = $_POST["website_url"];
    $logo_url = $_POST["logo_url"];

    if (isset($_POST["merchant_id"]) && $_POST["merchant_id"] != "") {
        $id = $_POST["merchant_id"];
        $stmt = mysqli_prepare($conn, "UPDATE merchants SET name=?, website_url=?, logo_url=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $name, $website_url, $logo_url, $id);
        mysqli_stmt_execute($stmt);
        $success = "Merchant updated!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO merchants (name, website_url, logo_url) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $name, $website_url, $logo_url);
        mysqli_stmt_execute($stmt);
        $success = "Merchant added!";
    }
}

if (isset($_GET["delete"])) {
    $id = $_GET["delete"];
    $stmt = mysqli_prepare($conn, "DELETE FROM merchants WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: merchants.php?deleted=1");
    exit();
}

$editMerchant = null;
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $stmt = mysqli_prepare($conn, "SELECT * FROM merchants WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $editMerchant = mysqli_fetch_assoc($result);
}

$merchants = mysqli_query($conn, "SELECT * FROM merchants ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Merchants - UniDeals Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f8f9fa; display: flex; min-height: 100vh; }

        .sidebar { width: 240px; background-color: #1a1a2e; padding: 24px 16px; display: flex; flex-direction: column; }
        .sidebar-logo { font-size: 20px; font-weight: 800; color: white; padding: 0 12px 24px; margin-bottom: 12px; border-bottom: 1px solid #2d2d44; }
        .sidebar-logo span { color: #f97316; }
        .sidebar-nav a { display: flex; align-items: center; gap: 12px; color: #94a3b8; text-decoration: none; padding: 11px 12px; border-radius: 8px; font-size: 14px; font-weight: 500; margin-bottom: 4px; transition: all 0.2s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background-color: #2d2d44; color: white; }
        .sidebar-nav a.active { color: #f97316; }
        .sidebar-footer { margin-top: auto; padding-top: 16px; border-top: 1px solid #2d2d44; }
        .sidebar-footer a { display: flex; align-items: center; gap: 12px; color: #94a3b8; text-decoration: none; padding: 11px 12px; font-size: 14px; font-weight: 500; }
        .sidebar-footer a:hover { color: #ef4444; }

        .main-content { flex: 1; padding: 32px 40px; display: grid; grid-template-columns: 1fr 340px; gap: 28px; align-items: start; }

        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-size: 26px; font-weight: 800; color: #1a1a2e; }

        .alert-success { background-color: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; padding: 12px 16px; border-radius: 10px; font-size: 14px; margin-bottom: 20px; grid-column: 1 / -1; }

        .merchants-table { background: white; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        thead { background-color: #f8f9fa; }
        th { text-align: left; padding: 14px 20px; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; }
        td { padding: 14px 20px; font-size: 14px; color: #1a1a2e; border-top: 1px solid #f1f5f9; }
        .merchant-name { font-weight: 600; }
        .merchant-url { color: #64748b; font-size: 13px; }
        .action-links { display: flex; gap: 14px; }
        .action-links a { color: #64748b; text-decoration: none; font-size: 13px; font-weight: 600; }
        .action-links a.edit-link:hover { color: #2563eb; }
        .action-links a.delete-link:hover { color: #dc2626; }
        .empty-row { text-align: center; padding: 40px 20px; color: #94a3b8; }

        .form-card { background: white; border-radius: 14px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); position: sticky; top: 32px; }
        .form-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 18px; color: #1a1a2e; }
        .field-group { margin-bottom: 16px; }
        .field-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .field-group input { width: 100%; padding: 10px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: 'Inter', sans-serif; outline: none; }
        .field-group input:focus { border-color: #f97316; }
        .btn-submit { width: 100%; padding: 12px; background-color: #f97316; color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; }
        .btn-submit:hover { background-color: #ea6c0a; }
        .btn-cancel { display: block; text-align: center; margin-top: 10px; color: #64748b; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">Uni<span>Deals</span></div>
    <nav class="sidebar-nav">
        <a href="index.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="deals.php"><i class="fas fa-tag"></i> Deals</a>
        <a href="merchants.php" class="active"><i class="fas fa-store"></i> Merchants</a>
    </nav>
    <div class="sidebar-footer">
        <a href="../index.php"><i class="fas fa-eye"></i> View Site</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div>
        <div class="page-header"><h1>Manage Merchants</h1></div>

        <?php if ($success): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if (isset($_GET["deleted"])): ?>
            <div class="alert-success">Merchant deleted.</div>
        <?php endif; ?>

        <div class="merchants-table">
            <table>
                <thead>
                    <tr><th>Name</th><th>Website</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($merchants) == 0): ?>
                        <tr><td colspan="3" class="empty-row">No merchants yet.</td></tr>
                    <?php else: ?>
                        <?php while ($m = mysqli_fetch_assoc($merchants)): ?>
                        <tr>
                            <td class="merchant-name"><?php echo htmlspecialchars($m['name']); ?></td>
                            <td class="merchant-url"><?php echo htmlspecialchars($m['website_url']); ?></td>
                            <td>
                                <div class="action-links">
                                    <a href="merchants.php?edit=<?php echo $m['id']; ?>" class="edit-link"><i class="fas fa-pen"></i> Edit</a>
                                    <a href="merchants.php?delete=<?php echo $m['id']; ?>" class="delete-link" onclick="return confirm('Delete this merchant?')"><i class="fas fa-trash"></i> Delete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="form-card">
        <h3><?php echo $editMerchant ? 'Edit Merchant' : 'Add New Merchant'; ?></h3>
        <form method="POST">
            <?php if ($editMerchant): ?>
                <input type="hidden" name="merchant_id" value="<?php echo $editMerchant['id']; ?>">
            <?php endif; ?>

            <div class="field-group">
                <label>Merchant Name *</label>
                <input type="text" name="name" value="<?php echo $editMerchant ? htmlspecialchars($editMerchant['name']) : ''; ?>" required>
            </div>
            <div class="field-group">
                <label>Website URL</label>
                <input type="url" name="website_url" value="<?php echo $editMerchant ? htmlspecialchars($editMerchant['website_url']) : ''; ?>">
            </div>
            <div class="field-group">
                <label>Logo URL</label>
                <input type="url" name="logo_url" value="<?php echo $editMerchant ? htmlspecialchars($editMerchant['logo_url']) : ''; ?>">
            </div>

            <button type="submit" class="btn-submit"><?php echo $editMerchant ? 'Update Merchant' : 'Add Merchant'; ?></button>
            <?php if ($editMerchant): ?>
                <a href="merchants.php" class="btn-cancel">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

</body>
</html>