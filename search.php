<?php
include 'config/db_connect.php';

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = '';

if ($q !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $like = "%{$q}%";
    $params[] = $like; $params[] = $like;
    $types .= 'ss';
}

if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}

$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
?>

<?php include 'includes/header.php'; ?>
<h2>Search Results</h2>
<div class="product-grid">
  <?php foreach($products as $p): ?>
    <div class="product-card">
      <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
      <h3><?= htmlspecialchars($p['name']) ?></h3>
      <p>Rs <?= $p['price'] ?></p>
    </div>
  <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
