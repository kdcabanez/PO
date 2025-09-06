<?php
require_once __DIR__ . '/../function/function.php';
$categories = getAllCategories();
?>
<div class="pagetitle">
  <h1>Categories</h1>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Add Category</h5>
          <form method="post" action="module/save_category.php">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <button class="btn btn-primary">Save</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">All Categories</h5>
          <ul class="list-group">
            <?php foreach ($categories as $c): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><?= htmlspecialchars($c['name']) ?></span>
                <span class="badge bg-secondary">#<?= (int)$c['id'] ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>


