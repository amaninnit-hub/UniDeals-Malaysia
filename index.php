<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$categoryFilter = isset($_GET['category']) ? $_GET['category'] : null;
$universityFilter = isset($_GET['university']) ? $_GET['university'] : null;
$searchFilter = isset($_GET['search']) ? trim($_GET['search']) : null;
?>

<section class = "hero">
  <div class = "hero-content">
    <h1>Student Deals Across <span>Malaysia</span></h1>
    <p>Exclusive discounts for university students - food, tech, transport and more.</p>
  </div>
</section>

<section class = "filters">
  <div class = "filters-container">
    <a href="<?php echo $basePath; ?>/index.php" class="filter-btn <?php echo !$categoryFilter ? 'active' : ''; ?>">
      <i class="fas fa-fire"></i> All Deals
    </a>
    <?php
    $categories = mysqli_query($conn, "SELECT * FROM categories");
    while ($cat = mysqli_fetch_assoc($categories)):
    ?>
    <a href="<?php echo $basePath; ?>/index.php?category=<?php echo $cat['id']; ?>" class="filter-btn <?php echo ($categoryFilter == $cat['id']) ? 'active' : ''; ?>">
      <i class="fas <?php echo $cat['icon']; ?>"></i>
      <?php echo $cat['name']; ?>
    </a>
    <?php endwhile; ?>
  </div>
</section>

<section class = "deals-section">
  <h2>Latest Deals</h2>
  <div class = "deals-grid" id = "dealsGrid">

<?php

$sql = "
    SELECT DISTINCT deals.*, merchants.name AS merchant_name, categories.name AS category_name, categories.icon AS category_icon
    FROM deals
    JOIN merchants ON deals.merchant_id = merchants.id
    JOIN categories ON deals.category_id = categories.id
";

$params = [];
$types = "";

if ($categoryFilter) {
    $sql .= " AND deals.category_id = ?";
    $params[] = intval($categoryFilter);
    $types .= "i";
}

if ($universityFilter) {
    $sql .= " AND deal_universities.university_id = ?";
    $params[] = intval($universityFilter);
    $types .= "i";
}

if ($searchFilter) {
    $sql .= " AND (deals.title LIKE ? OR merchants.name LIKE ?)";
    $searchTerm = "%" . $searchFilter . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

$sql .= " ORDER BY deals.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$deals = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($deals) == 0):
      ?>
      <div class = "empty-state">
        <i class = "fas fa-tag"></i>
        <p>No deals yet. Check back soon!</p>
      </div>
    <?php else: ?>
      <?php while ($deal = mysqli_fetch_assoc($deals)): ?>
        <a href="<?php echo $basePath; ?>/deal.php?id=<?php echo $deal['id']; ?>" class="deal-card" data-category = "<?php echo $deal['category_id']; ?>">
          <div class ="deal-card-image">
            <?php if ($deal['image_url']): ?>
              <img src = "<?php echo $deal['image_url']; ?>" alt = "<?php echo $deal['title']; ?>">
            <?php else: ?>
              <i class = "fas <?php echo $deal['category_icon']; ?>" style = "color:#cbd5e1"></i>
            <?php endif; ?>
          </div>
          <div class = "deal-card-body">
            <span class = "deal-badge"><?php echo $deal['category_name']; ?></span>
            <?php if ($deal['discount_percentage']): ?>
              <span class = "deal-discount"><?php echo $deal['discount_percentage']; ?>% OFF</span>
            <?php endif; ?>
            <h3><?php echo $deal['title']; ?></h3>
            <div class = "deal-card-merchant">
              <i class = "fas fa-store"></i>
              <?php echo $deal['merchant_name']; ?>
            </div>
            <div class = "deal-card-footer">
              <span class = "deal-expiry">
                <i class = "fas fa-clock"></i>
                <?php 
                if ($deal['expiry_date']) {
                  echo "Expires " . date("d M Y", strtotime($deal['expiry_date']));
                } else {
                  echo "No expiry";
                }
                ?>
              </span> 
              <button class = "save-btn" onclick = "event.preventDefault(); saveDeal(<?php echo $deal['id']; ?>, this)">
                <i class = "fas fa-bookmark"></i>
              </button>
            </div> 
          </div>
        </a> 
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</section>       
<?php require_once 'includes/footer.php'; ?>

