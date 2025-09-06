<?php
require_once __DIR__ . '/../function/function.php';
$products = getAllProducts();
$categories = getAllCategories();
?>
<div class="pagetitle">
  <h1>Products</h1>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-5">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Add Product</h5>
          <form method="post" action="module/save_product.php">
            <div class="mb-2">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Price</label>
              <input type="number" name="price" step="0.01" min="0" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Category</label>
              <select name="category_id" class="form-select">
                <option value="">-- None --</option>
                <?php foreach ($categories as $c): ?>
                  <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <button class="btn btn-primary">Save</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">All Products</h5>
          <div class="table-responsive">
            <table class="table table-striped">
              <thead><tr><th>Name</th><th>Category</th><th class="text-end">Price</th></tr></thead>
              <tbody>
              <?php foreach ($products as $p): ?>
                <tr>
                  <td><?= htmlspecialchars($p['name']) ?></td>
                  <td><?= htmlspecialchars($p['category_name'] ?? '') ?></td>
                  <td class="text-end">₱ <?= number_format((float)$p['price'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


