<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"])) {
    header("Location: deals.php");
    exit();
}

$deal_id = $_GET["id"];
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $merchant_id = $_POST["merchant_id"];
    $category_id = $_POST["category_id"];
    $title = $_POST["title"];
    $description = $_POST["description"];
    $discount = $_POST["discount_percentage"];
    $deal_url = $_POST["deal_url"];
    $image_url = $_POST["image_url"];
    $expiry_date = !empty($_POST["expiry_date"]) ? $_POST["expiry_date"] : null;
    $universities = isset($_POST["universities"]) ? $_POST["universities"] : [];

    $sql = "UPDATE deals SET merchant_id=?, category_id=?, title=?, description=?, discount_percentage=?, deal_url=?, image_url=?, expiry_date=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iissssssi", $merchant_id, $category_id, $title, $description, $discount, $deal_url, $image_url, $expiry_date, $deal_id);

    if (mysqli_stmt_execute($stmt)) {
        // Clear existing university links and re-insert selected ones
        $stmt2 = mysqli_prepare($conn, "DELETE FROM deal_universities WHERE deal_id = ?");
        mysqli_stmt_bind_param($stmt2, "i", $deal_id);
        mysqli_stmt_execute($stmt2);

        foreach ($universities as $uni_id) {
            $stmt3 = mysqli_prepare($conn, "INSERT INTO deal_universities (deal_id, university_id) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt3, "ii", $deal_id, $uni_id);
            mysqli_stmt_execute($stmt3);
        }

        $success = "Deal updated successfully!";
    } else {
        $error = "Error updating deal: " . mysqli_error($conn);
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM deals WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $deal_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$deal = mysqli_fetch_assoc($result);

if (!$deal) {
    header("Location: deals.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT university_id FROM deal_universities WHERE deal_id = ?");
mysqli_stmt_bind_param($stmt, "i", $deal_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$selectedUnis = [];
while ($row = mysqli_fetch_assoc($result)) {
    $selectedUnis[] = $row["university_id"];
}

$merchants = mysqli_query($conn, "SELECT * FROM merchants ORDER BY name");
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
$universities = mysqli_query($conn, "SELECT * FROM universities ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Deal - UniDeals Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f8f9fa; }

        .top-bar {
            background: white;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .top-bar a {
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
        }

        .top-bar h1 {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a2e;
        }

        .form-wrapper {
            max-width: 640px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .field-group { margin-bottom: 20px; }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .field-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .field-group input,
        .field-group select,
        .field-group textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            color: #1a1a2e;
            outline: none;
        }

        .field-group input:focus,
        .field-group select:focus,
        .field-group textarea:focus {
            border-color: #f97316;
        }

        .field-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .uni-checkboxes {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
        }

        .uni-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #374151;
        }

        .uni-checkbox input { width: auto; }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background-color: #f97316;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
        }

        .btn-submit:hover { background-color: #ea6c0a; }

        .alert-success {
            background-color: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .alert-error {
            background-color: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="top-bar">
    <a href="deals.php"><i class="fas fa-arrow-left"></i></a>
    <h1>Edit Deal</h1>
</div>

<div class="form-wrapper">
    <div class="form-card">

        <?php if ($success): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field-group">
                <label>Deal Title *</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($deal['title']); ?>" required>
            </div>

            <div class="field-row">
                <div class="field-group">
                    <label>Merchant *</label>
                    <select name="merchant_id" required>
                        <?php while ($m = mysqli_fetch_assoc($merchants)): ?>
                            <option value="<?php echo $m['id']; ?>" <?php echo ($m['id'] == $deal['merchant_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="field-group">
                    <label>Category *</label>
                    <select name="category_id" required>
                        <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $deal['category_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="field-group">
                <label>Description</label>
                <textarea name="description"><?php echo htmlspecialchars($deal['description']); ?></textarea>
            </div>

            <div class="field-row">
                <div class="field-group">
                    <label>Discount Percentage</label>
                    <input type="number" name="discount_percentage" value="<?php echo $deal['discount_percentage']; ?>" min="0" max="100">
                </div>
                <div class="field-group">
                    <label>Expiry Date</label>
                    <input type="date" name="expiry_date" value="<?php echo $deal['expiry_date']; ?>">
                </div>
            </div>

            <div class="field-group">
                <label>Deal URL</label>
                <input type="url" name="deal_url" value="<?php echo htmlspecialchars($deal['deal_url']); ?>">
            </div>

            <div class="field-group">
                <label>Image URL</label>
                <input type="url" name="image_url" value="<?php echo htmlspecialchars($deal['image_url']); ?>">
            </div>

            <div class="field-group">
                <label>Applicable Universities</label>
                <div class="uni-checkboxes">
                    <?php while ($u = mysqli_fetch_assoc($universities)): ?>
                        <label class="uni-checkbox">
                            <input type="checkbox" name="universities[]" value="<?php echo $u['id']; ?>"
                                <?php echo in_array($u['id'], $selectedUnis) ? 'checked' : ''; ?>>
                            <?php echo htmlspecialchars($u['name']); ?>
                        </label>
                    <?php endwhile; ?>
                </div>
            </div>

            <button type="submit" class="btn-submit">Update Deal</button>
        </form>
    </div>
</div>

</body>
</html>