<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET["delete"])) {
    $deal_id = $_GET["delete"];

    $stmt = mysqli_prepare($conn, "DELETE FROM deal_universities WHERE deal_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $deal_id);
    mysqli_stmt_execute($stmt);

    $stmt2 = mysqli_prepare($conn, "DELETE FROM saved_deals WHERE deal_id = ?");
    mysqli_stmt_bind_param($stmt2, "i", $deal_id);
    mysqli_stmt_execute($stmt2);

    $stmt3 = mysqli_prepare($conn, "DELETE FROM deals WHERE id = ?");
    mysqli_stmt_bind_param($stmt3, "i", $deal_id);
    mysqli_stmt_execute($stmt3);

    header("Location: deals.php?deleted=1");
    exit();
}

if (isset($_GET["toggle"])) {
    $deal_id = $_GET["toggle"];
    $stmt = mysqli_prepare($conn, "UPDATE deals SET is_active = NOT is_active WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $deal_id);
    mysqli_stmt_execute($stmt);
    header("Location: deals.php");
    exit();
}

$deals = mysqli_query($conn, "
    SELECT deals.*, merchants.name AS merchant_name, categories.name AS category_name
    FROM deals
    JOIN merchants ON deals.merchant_id = merchants.id
    JOIN categories ON deals.category_id = categories.id
    ORDER BY deals.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Deals - UniDeals Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 26px;
            font-weight: 800;
            color: #1a1a2e;
        }

        .btn-add {
            background-color: #f97316;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover { background-color: #ea6c0a; }

        .alert-success {
            background-color: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .deals-table {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #f8f9fa;
        }

        th {
            text-align: left;
            padding: 14px 20px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px 20px;
            font-size: 14px;
            color: #1a1a2e;
            border-top: 1px solid #f1f5f9;
        }

        .deal-title-cell {
            font-weight: 600;
        }

        .deal-merchant-cell {
            color: #64748b;
            font-size: 13px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background-color: #dcfce7;
            color: #16a34a;
        }

        .status-inactive {
            background-color: #f1f5f9;
            color: #64748b;
        }

        .action-links {
            display: flex;
            gap: 14px;
        }

        .action-links a {
            color: #64748b;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .action-links a.edit-link:hover { color: #2563eb; }
        .action-links a.toggle-link:hover { color: #d97706; }
        .action-links a.delete-link:hover { color: #dc2626; }

        .empty-row {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-logo">Uni<span>Deals</span></div>
    <nav class="sidebar-nav">
        <a href="index.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="deals.php" class="active"><i class="fas fa-tag"></i> Deals</a>
        <a href="merchants.php"><i class="fas fa-store"></i> Merchants</a>
    </nav>
    <div class="sidebar-footer">
        <a href="../index.php"><i class="fas fa-eye"></i> View Site</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="page-header">
        <h1>Manage Deals</h1>
        <a href="add-deal.php" class="btn-add"><i class="fas fa-plus"></i> Add New Deal</a>
    </div>

    <?php if (isset($_GET["deleted"])): ?>
        <div class="alert-success">Deal deleted successfully.</div>
    <?php endif; ?>

    <div class="deals-table">
        <table>
            <thead>
                <tr>
                    <th>Deal</th>
                    <th>Category</th>
                    <th>Discount</th>
                    <th>Status</th>
                    <th>Expiry</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($deals) == 0): ?>
                    <tr>
                        <td colspan="6" class="empty-row">No deals yet. Add your first one!</td>
                    </tr>
                <?php else: ?>
                    <?php while ($deal = mysqli_fetch_assoc($deals)): ?>
                    <tr>
                        <td>
                            <div class="deal-title-cell"><?php echo htmlspecialchars($deal['title']); ?></div>
                            <div class="deal-merchant-cell"><?php echo htmlspecialchars($deal['merchant_name']); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($deal['category_name']); ?></td>
                        <td><?php echo $deal['discount_percentage'] ? $deal['discount_percentage'] . '%' : '-'; ?></td>
                        <td>
                            <?php if ($deal['is_active']): ?>
                                <span class="status-badge status-active"><i class="fas fa-circle" style="font-size:6px"></i> Active</span>
                            <?php else: ?>
                                <span class="status-badge status-inactive"><i class="fas fa-circle" style="font-size:6px"></i> Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $deal['expiry_date'] ? date("d M Y", strtotime($deal['expiry_date'])) : '-'; ?></td>
                        <td>
                            <div class="action-links">
                                <a href="edit-deal.php?id=<?php echo $deal['id']; ?>" class="edit-link"><i class="fas fa-pen"></i> Edit</a>
                                <a href="deals.php?toggle=<?php echo $deal['id']; ?>" class="toggle-link"><i class="fas fa-power-off"></i> Toggle</a>
                                <a href="deals.php?delete=<?php echo $deal['id']; ?>" class="delete-link" onclick="return confirm('Delete this deal permanently?')"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>                