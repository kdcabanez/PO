<?php
require_once __DIR__ . '/../function/function.php';
$orders = fetchAll("SELECT id, total_amount, paid_amount, created_at FROM orders ORDER BY id DESC LIMIT 100");
?>
<div class="pagetitle">
  <h1>Orders</h1>
  <p class="text-muted">Most recent 100 orders</p>
  </div>

<section class="section">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Order History</h5>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th class="text-end">Total</th>
              <th class="text-end">Paid</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td><?= (int)$o['id'] ?></td>
                <td class="text-end">₱ <?= number_format((float)$o['total_amount'], 2) ?></td>
                <td class="text-end">₱ <?= number_format((float)$o['paid_amount'], 2) ?></td>
                <td><?= htmlspecialchars($o['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>


