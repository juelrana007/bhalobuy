<?php
$pageTitle = 'নতুন প্রোডাক্ট যোগ';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    redirect(ADMIN_URL . '/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name']);
    $slug = !empty($_POST['slug']) ? clean($_POST['slug']) : createSlug($name);
    $category_id = (int) ($_POST['category_id'] ?: null);
    $brand_id = (int) ($_POST['brand_id'] ?: null);
    $description = $_POST['description'];
    $short_description = clean($_POST['short_description']);
    $price = (float) $_POST['price'];
    $sale_price = !empty($_POST['sale_price']) ? (float) $_POST['sale_price'] : null;
    $cost_price = !empty($_POST['cost_price']) ? (float) $_POST['cost_price'] : null;
    $sku = clean($_POST['sku']);
    $stock = (int) $_POST['stock'];
    $min_stock_alert = (int) ($_POST['min_stock_alert'] ?? 5);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_hot = isset($_POST['is_hot']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $meta_title = clean($_POST['meta_title']);
    $meta_description = clean($_POST['meta_description']);
    
    // Handle main image
    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = 'product_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }
    
    // Handle gallery images
    $gallery = [];
    if (!empty($_FILES['gallery']['name'][0])) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/bhalobuy/uploads/products/';
        foreach ($_FILES['gallery']['name'] as $key => $gName) {
            if ($_FILES['gallery']['error'][$key] === 0) {
                $ext = pathinfo($gName, PATHINFO_EXTENSION);
                $gFilename = 'gallery_' . time() . '_' . $key . '.' . $ext;
                move_uploaded_file($_FILES['gallery']['tmp_name'][$key], $uploadDir . $gFilename);
                $gallery[] = $gFilename;
            }
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO products (name, slug, category_id, brand_id, description, short_description, price, sale_price, cost_price, sku, stock, min_stock_alert, image, gallery, is_featured, is_new, is_hot, is_active, meta_title, meta_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->execute([
        $name, $slug, $category_id ?: null, $brand_id ?: null, $description, $short_description,
        $price, $sale_price, $cost_price, $sku, $stock, $min_stock_alert,
        $imageName, json_encode($gallery), $is_featured, $is_new, $is_hot, $is_active,
        $meta_title, $meta_description
    ]);
    
    logActivity('add_product', "নতুন প্রোডাক্ট যোগ: {$name}");
    setFlash('success', 'প্রোডাক্ট সফলভাবে যোগ হয়েছে!');
    redirect(ADMIN_URL . '/products.php');
}

$categories = getCategories(false);
$brands = $pdo->query("SELECT * FROM brands WHERE is_active = 1 ORDER BY name")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<a href="<?= ADMIN_URL ?>/products.php" class="back-link">
    <i class="fas fa-arrow-left"></i> প্রোডাক্ট তালিকায় ফিরুন
</a>

<form method="POST" action="" enctype="multipart/form-data">
    <div class="row-2">
        <!-- Left Column -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-info-circle"></i> প্রোডাক্ট তথ্য</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>প্রোডাক্ট নাম <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>স্লাগ (URL)</label>
                        <input type="text" name="slug" class="form-control" placeholder="অটো জেনারেট হবে">
                        <div class="form-hint">খালি রাখলে নাম থেকে অটো তৈরি হবে</div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>ক্যাটাগরি</label>
                            <select name="category_id" class="form-control">
                                <option value="">ক্যাটাগরি সিলেক্ট করুন</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= clean($cat['name']) ?></option>
                                    <?php foreach (getSubCategories($cat['id']) as $sub): ?>
                                        <option value="<?= $sub['id'] ?>>&nbsp;&nbsp;<?= clean($sub['name']) ?></option>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>ব্র্যান্ড</label>
                            <select name="brand_id" class="form-control">
                                <option value="">ব্র্যান্ড সিলেক্ট করুন</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>"><?= clean($brand['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>ছোট বিবরণ</label>
                        <textarea name="short_description" class="form-control" rows="2"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>বিস্তারিত বিবরণ</label>
                        <textarea name="description" class="form-control" rows="8"></textarea>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-image"></i> ইমেজ</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>মূল ইমেজ</label>
                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this, 'mainImagePreview')">
                        <img id="mainImagePreview" class="img-preview" style="display:none;">
                    </div>
                    <div class="form-group">
                        <label>গ্যালারি ইমেজ (একাধিক)</label>
                        <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                        <div class="form-hint">একাধিক ইমেজ সিলেক্ট করতে Ctrl চেপে রাখুন</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-money-bill"></i> মূল্য ও স্টক</h3>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label>নিয়মিত মূল্য <span class="required">*</span></label>
                            <input type="number" name="price" class="form-control" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>অফার মূল্য</label>
                            <input type="number" name="sale_price" class="form-control" step="0.01">
                            <div class="form-hint">অফার না থাকলে খালি রাখুন</div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>ক্রয়মূল্য</label>
                            <input type="number" name="cost_price" class="form-control" step="0.01">
                        </div>
                        <div class="form-group">
                            <label>SKU</label>
                            <input type="text" name="sku" class="form-control" placeholder="যেমন: PROD-001">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>স্টক পরিমাণ <span class="required">*</span></label>
                            <input type="number" name="stock" class="form-control" value="0" required>
                        </div>
                        <div class="form-group">
                            <label>স্টক অ্যালার্ট</label>
                            <input type="number" name="min_stock_alert" class="form-control" value="5">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-cog"></i> অপশন</h3>
                </div>
                <div class="card-body">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" checked>
                        <label for="is_active">সক্রিয়</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_featured" id="is_featured">
                        <label for="is_featured">ফিচার্ড প্রোডাক্ট</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_new" id="is_new">
                        <label for="is_new">নতুন প্রোডাক্ট</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_hot" id="is_hot">
                        <label for="is_hot">হট প্রোডাক্ট</label>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-search"></i> SEO</h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>মেটা টাইটেল</label>
                        <input type="text" name="meta_title" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>মেটা ডিসক্রিপশন</label>
                        <textarea name="meta_description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div style="display:flex; gap:10px; margin-top:10px;">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-save"></i> প্রোডাক্ট সংরক্ষণ করুন
        </button>
        <a href="<?= ADMIN_URL ?>/products.php" class="btn btn-outline btn-lg">বাতিল</a>
    </div>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>
