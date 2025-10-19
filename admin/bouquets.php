<?php
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/init_db.php';

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Add bouquet
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_bouquet'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    $stmt = $pdo->prepare("INSERT INTO bouquets (title, description, price, category_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $desc, $price, $category_id]);
    header("Location: bouquets.php");
    exit;
}

// Delete bouquet
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM bouquets WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: bouquets.php");
    exit;
}

// Fetch all bouquets
$stmt = $pdo->query("SELECT b.*, c.name AS category_name FROM bouquets b LEFT JOIN categories c ON b.category_id = c.id ORDER BY b.id DESC");
$bouquets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bouquets | RoseFlora Admin</title>
    <link href="css/admin.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<div class="container mt-4">
    <h3 class="text-success mb-3">💐 Manage Bouquets</h3>

    <form method="post" class="row g-2 mb-3">
        <div class="col-md-3"><input type="text" name="title" class="form-control" placeholder="Bouquet name" required></div>
        <div class="col-md-3"><input type="text" name="description" class="form-control" placeholder="Description"></div>
        <div class="col-md-2"><input type="number" step="0.01" name="price" class="form-control" placeholder="Price"></div>
        <div class="col-md-2">
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" name="add_bouquet" class="btn btn-success w-100">Add</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-success">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Price (LKR)</th>
                <th width="100">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($bouquets as $b): ?>
            <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['category_name'] ?? 'Uncategorized') ?></td>
                <td><?= number_format($b['price'], 2) ?></td>
                <td>
                    <a href="?delete=<?= $b['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this bouquet?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
