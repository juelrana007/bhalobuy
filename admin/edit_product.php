<?php
$pageTitle = 'প্রোডাক্ট এডিট';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') { unset($_SESSION['admin_id']); redirect(ADMIN_URL . '/index.php'); }

$productId = (int) ($_GET['id'] ?? 0);
if (!$productId) redirect(ADMIN_URL . '/products.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name']);
    $slug = !empty($_POST['slug']) ? clean($_POST['slug']) : createSlug($name);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $brand_id = !empty($_POST['brand_id']) ? (int)$_POST['brand_id'] : null;
    $description = $_POST['description'];
    $short_description = clean($_POST['short_description']);
    $price = (float) $_POST['price'];
    $sale_price = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $cost_price = !empty($_POST['cost_price']) ? (float)$_POST['cost_price'] : null;
    $sku = clean($_POST['sku']);
    $stock = (int) $_POST['stock'];
    $min_stock_alert = (int) ($_POST['min_stock_alert'] ?? 5);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_hot = isset($_POST['is_hot']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $meta_title = clean($_POST['meta_title']);
    $meta_description = clean($_POST['meta_description']);

    $imageName = $_POST['existing_image'] ?? '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = 'product_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }

    $stmt = $pdo->prepare("UPDATE products SET name=?, slug=?, category_id=?, brand_id=?, description=?, short_description=?, price=?, sale_price=?, cost_price=?, sku=?, stock=?, min_stock_alert=?, image=?, is_featured=?, is_new=?, is_hot=?, is_active=?, meta_title=?, meta_description=?, updated_at=NOW() WHERE id=?");
    $stmt->execute([$name, $slug, $category_id, $brand_id, $description, $short_description, $price, $sale_price, $cost_price, $sku, $stock, $min_stock_alert, $imageName, $is_featured, $is_new, $is_hot, $is_active, $meta_title, $meta_description, $productId]);

    logActivity('edit_product', "প্রোডাক্ট এডিট: {$name}");
    setFlash('success', 'প্রোডাক্ট আপডেট হয়েছে!');
    redirect(ADMIN_URL . '/products.php');
}

$product = getProductById($productId);
if (!$product) { setFlash('danger', 'প্রোডাক্ট পাওয়া যায়নি'); redirect(ADMIN_URL . '/products.php'); }

$categories = getCategories(false);
$brands = $pdo->query("SELECT * FROM brands WHERE is_active = 1 ORDER BY name")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<a href="<?= ADMIN_URL ?>/products.php" class="back-link"><i class="fas fa-arrow-left"></i> প্রোডাক্ট তালিকায় ফিরুন</a>

<form method="POST" action="" enctype="multipart/form-data">
    <div class="row-2">
        <div>
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-info-circle"></i> প্রোডাক্ট তথ্য</h3></div>
                <div class="card-body">
                    <div class="form-group"><label>প্রোডাক্ট নাম <span class="required">*</span></label><input type="text" name="name" value="<?= clean($product['name']) ?>" class="form-control" required></div>
                    <div class="form-group"><label>স্লাগ</label><input type="text" name="slug" value="<?= clean($product['slug']) ?>" class="form-control"></div>
                    <div class="form-row">
                        <div class="form-group"><label>ক্যাটাগরি</label><select name="category_id" class="form-control"><option value="">সিলেক্ট করুন</option><?php foreach ($categories as $cat): ?><option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= clean($cat['name']) ?></option><?php endforeach; ?></select></div>
                        <div class="form-group"><label>ব্র্যান্ড</label><select name="brand_id" class="form-control"><option value="">সিলেক্ট করুন</option><?php foreach ($brands as $brand): ?><option value="<?= $brand['id'] ?>" <?= $product['brand_id'] == $brand['id'] ? 'selected' : '' ?>><?= clean($brand['name']) ?></option><?php endforeach; ?></select></div>
                    </div>
                    <div class="form-group"><label>ছোট বিবরণ</label><textarea name="short_description" class="form-control" rows="2"><?= clean($product['short_description']) ?></textarea></div>
                    <div class="form-group"><label>বিস্তারিত বিবরণ</label><textarea name="description" class="form-control" rows="8"><?= $product['description'] ?></textarea></div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-image"></i> ইমেজ</h3></div>
                <div class="card-body">
                    <?php if ($product['image']): ?>
                        <img src="<?= getProductImage($product) ?>" style="width:120px;height:120px;border-radius:10px;object-fit:cover;margin-bottom:10px;">
                    <?php endif; ?>
                    <input type="hidden" name="existing_image" value="<?= clean($product['image']) ?>">
                    <div class="form-group"><label>নতুন ইমেজ (বাদ দিলে আগেরটা থাকবে)</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                </div>
            </div>
        </div>
        <div>
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-money-bill"></i> মূল্য ও স্টক</h3></div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group"><label>নিয়মিত মূল্য <span class="required">*</span></label><input type="number" name="price" value="<?= $product['price'] ?>" class="form-control" step="0.01" required></div>
                        <div class="form-group"><label>অফার মূল্য</label><input type="number" name="sale_price" value="<?= $product['sale_price'] ?>" class="form-control" step="0.01"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>ক্রয়মূল্য</label><input type="number" name="cost_price" value="<?= $product['cost_price'] ?>" class="form-control" step="0.01"></div>
                        <div class="form-group"><label>SKU</label><input type="text" name="sku" value="<?= clean($product['sku']) ?>" class="form-control"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>স্টক পরিমাণ</label><input type="number" name="stock" value="<?= $product['stock'] ?>" class="form-control"></div>
                        <div class="form-group"><label>স্টক অ্যালার্ট</label><input type="number" name="min_stock_alert" value="<?= $product['min_stock_alert'] ?>" class="form-control"></div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-cog"></i> অপশন</h3></div>
                <div class="card-body">
                    <div class="form-check"><input type="checkbox" name="is_active" <?= $product['is_active'] ? 'checked' : '' ?>><label>সক্রিয়</label></div>
                    <div class="form-check"><input type="checkbox" name="is_featured" <?= $product['is_featured'] ? 'checked' : '' ?>><label>ফিচার্ড</label></div>
                    <div class="form-check"><input type="checkbox" name="is_new" <?= $product['is_new'] ? 'checked' : '' ?>><label>নতুন</label></div>
                    <div class="form-check"><input type="checkbox" name="is_hot" <?= $product['is_hot'] ? 'checked' : '' ?>><label>হট</label></div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-search"></i> SEO</h3></div>
                <div class="card-body">
                    <div class="form-group"><label>মেটা টাইটেল</label><input type="text" name="meta_title" value="<?= clean($product['meta_title']) ?>" class="form-control"></div>
                    <div class="form-group"><label>মেটা ডিসক্রিপশন</label><textarea name="meta_description" class="form-control" rows="3"><?= clean($product['meta_description']) ?></textarea></div>
                </div>
            </div>
        </div>
    </div>
    <div style="display:flex; gap:10px; margin-top:10px;">
        <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> আপডেট সংরক্ষণ</button>
        <a href="<?= ADMIN_URL ?>/products.php" class="btn btn-outline btn-lg">বাতিল</a>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
