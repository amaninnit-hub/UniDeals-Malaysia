<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$deal_id = $_GET["id"];

$stmt = mysqli_prepare($conn, "
    SELECT deals.*, merchants.name AS merchant_name, merchants.website_url, categories.name AS category_name, categories.icon AS category_icon
    FROM deals
    JOIN merchants ON deals.merchant_id = merchants.id
    JOIN categories ON deals.category_id = categories.id
    WHERE deals.id = ?
");
mysqli_stmt_bind_param($stmt, "i", $deal_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$deal = mysqli_fetch_assoc($result);

if (!$deal) {
    header("Location: index.php");
    exit();
}

$stmt2 = mysqli_prepare($conn, "
    SELECT universities.name
    FROM deal_universities
    JOIN universities ON deal_universities.university_id = universities.id
    WHERE deal_universities.deal_id = ?
");
mysqli_stmt_bind_param($stmt2, "i", $deal_id);
mysqli_stmt_execute($stmt2);
$uniResult = mysqli_stmt_get_result($stmt2);

$isSaved = false;
if (isset($_SESSION["user_id"])) {
    $stmt3 = mysqli_prepare($conn, "SELECT id FROM saved_deals WHERE user_id = ? AND deal_id = ?");
    mysqli_stmt_bind_param($stmt3, "ii", $_SESSION["user_id"], $deal_id);
    mysqli_stmt_execute($stmt3);
    $savedResult = mysqli_stmt_get_result($stmt3);
    $isSaved = mysqli_num_rows($savedResult) > 0;
}
?>

<section class="deal-detail-section">
    <div class="deal-detail-container">
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to deals</a>

        <div class="deal-detail-card">
            <div class="deal-detail-image">
                <?php if ($deal['image_url']): ?>
                    <img src="<?php echo $deal['image_url']; ?>" alt="<?php echo htmlspecialchars($deal['title']); ?>">
                <?php else: ?>
                    <i class="fas <?php echo $deal['category_icon']; ?>"></i>
                <?php endif; ?>
            </div>

            <div class="deal-detail-body">
                <div class="deal-detail-tags">
                    <span class="deal-badge"><?php echo htmlspecialchars($deal['category_name']); ?></span>
                    <?php if ($deal['discount_percentage']): ?>
                        <span class="deal-discount"><?php echo $deal['discount_percentage']; ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <h1><?php echo htmlspecialchars($deal['title']); ?></h1>

                <div class="deal-detail-merchant">
                    <i class="fas fa-store"></i> <?php echo htmlspecialchars($deal['merchant_name']); ?>
                </div>

                <?php if ($deal['description']): ?>
                    <p class="deal-detail-desc"><?php echo htmlspecialchars($deal['description']); ?></p>
                <?php endif; ?>

                <div class="deal-detail-meta">
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <?php
                        if ($deal['expiry_date']) {
                            echo "Expires " . date("d M Y", strtotime($deal['expiry_date']));
                        } else {
                            echo "No expiry date";
                        }
                        ?>
                    </div>
                </div>

                <?php if (mysqli_num_rows($uniResult) > 0): ?>
                    <div class="deal-detail-unis">
                        <h4>Available at:</h4>
                        <div class="uni-tags">
                            <?php while ($uni = mysqli_fetch_assoc($uniResult)): ?>
                                <span class="uni-tag"><?php echo htmlspecialchars($uni['name']); ?></span>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="deal-detail-actions">
                    <?php if ($deal['deal_url']): ?>
                        <?php if (isset($_SESSION["user_id"])): ?>
                            <a href="<?php echo htmlspecialchars($deal['deal_url']); ?>" target="_blank" class="btn-claim">
                                <i class="fas fa-external-link-alt"></i> Claim This Deal
                            </a>
                        <?php else: ?>
                            <a href="<?php echo $basePath; ?>/login.php" class="btn-claim">
                                <i class="fas fa-lock"></i> Log In to Claim
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <button class="btn-save-large <?php echo $isSaved ? 'saved' : ''; ?>" onclick="saveDeal(<?php echo $deal['id']; ?>, this)">
                        <i class="fas fa-bookmark"></i> <?php echo $isSaved ? 'Saved' : 'Save Deal'; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>