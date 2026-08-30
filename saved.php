<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$stmt = mysqli_prepare($conn, "
    SELECT deals.*, merchants.name AS merchant_name, categories.name AS category_name, categories.icon AS category_icon
    FROM saved_deals
    JOIN deals ON saved_deals.deal_id = deals.id
    JOIN merchants ON deals.merchant_id = merchants.id
    JOIN categories ON deals.category_id = categories.id
    WHERE saved_deals.user_id = ? AND deals.is_active = 1
    ORDER BY saved_deals.saved_at DESC
");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$savedDeals = mysqli_stmt_get_result($stmt);
?>

<section class="deals-section">
    <h2><i class="fas fa-bookmark"></i> Your Saved Deals</h2>
    <div class="deals-grid">
        <?php if (mysqli_num_rows($savedDeals) == 0): ?>
            <div class="empty-state">
                <i class="fas fa-bookmark"></i>
                <p>No saved deals yet. Browse deals and tap the bookmark icon to save them here.</p>
            </div>
        <?php else: ?>
            <?php while ($deal = mysqli_fetch_assoc($savedDeals)): ?>
            <a href="<?php echo $basePath; ?>/deal.php?id=<?php echo $deal['id']; ?>" class="deal-card">
                <div class="deal-card-image">
                    <?php if ($deal['image_url']): ?>
                        <img src="<?php echo $deal['image_url']; ?>" alt="<?php echo htmlspecialchars($deal['title']); ?>">
                    <?php else: ?>
                        <i class="fas <?php echo $deal['category_icon']; ?>" style="color:#cbd5e1"></i>
                    <?php endif; ?>
                </div>
                <div class="deal-card-body">
                    <span class="deal-badge"><?php echo htmlspecialchars($deal['category_name']); ?></span>
                    <?php if ($deal['discount_percentage']): ?>
                        <span class="deal-discount"><?php echo $deal['discount_percentage']; ?>% OFF</span>
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($deal['title']); ?></h3>
                    <div class="deal-card-merchant">
                        <i class="fas fa-store"></i>
                        <?php echo htmlspecialchars($deal['merchant_name']); ?>
                    </div>
                    <div class="deal-card-footer">
                        <span class="deal-expiry">
                            <i class="fas fa-clock"></i>
                            <?php
                            if ($deal['expiry_date']) {
                                echo "Expires " . date("d M Y", strtotime($deal['expiry_date']));
                            } else {
                                echo "No expiry";
                            }
                            ?>
                        </span>
                        <button class="save-btn saved" onclick="event.preventDefault(); saveDeal(<?php echo $deal['id']; ?>, this)">
                            <i class="fas fa-bookmark"></i>
                        </button>
                    </div>
                </div>
            </a>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>