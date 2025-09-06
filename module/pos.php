<?php
require_once __DIR__ . '/../function/function.php';
$products = getAllProducts();
?>
<div class="pagetitle">
  <h1>Point of Sale</h1>
</div>

<section class="section">
  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Menu</h5>
          <div class="row g-2">
            <?php foreach ($products as $p): ?>
              <div class="col-6 col-md-4">
                <button class="btn btn-outline-primary w-100 add-item" data-id="<?= (int)$p['id'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= (float)$p['price'] ?>">
                  <div class="fw-bold"><?= htmlspecialchars($p['name']) ?></div>
                  <div class="small">₱ <?= number_format((float)$p['price'], 2) ?></div>
                </button>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Cart</h5>
          <div class="table-responsive">
            <table class="table table-sm" id="cart-table">
              <thead>
                <tr><th>Item</th><th class="text-end">Qty</th><th class="text-end">Price</th><th class="text-end">Sub</th><th></th></tr>
              </thead>
              <tbody></tbody>
              <tfoot>
                <tr><th colspan="3" class="text-end">Total</th><th class="text-end" id="cart-total">₱ 0.00</th><th></th></tr>
              </tfoot>
            </table>
          </div>
          <div class="mb-2">
            <label class="form-label">Paid amount</label>
            <input type="number" step="0.01" class="form-control" id="paid-amount" placeholder="0.00">
          </div>
          <div class="mb-2">
            <label class="form-label">Note</label>
            <input type="text" class="form-control" id="order-note" placeholder="Optional note">
          </div>
          <button class="btn btn-primary w-100" id="btn-checkout">Checkout</button>
          <div class="mt-2 small text-muted" id="checkout-status"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
(function(){
  const cart = new Map();
  const tbody = document.querySelector('#cart-table tbody');
  const totalEl = document.getElementById('cart-total');

  function render(){
    tbody.innerHTML = '';
    let total = 0;
    for (const [id, item] of cart) {
      const sub = item.price * item.qty;
      total += sub;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${item.name}</td>
        <td class="text-end"><input type="number" min="1" value="${item.qty}" data-id="${id}" class="form-control form-control-sm qty-input" style="width:80px; margin-left:auto"></td>
        <td class="text-end">₱ ${item.price.toFixed(2)}</td>
        <td class="text-end">₱ ${sub.toFixed(2)}</td>
        <td class="text-end"><button class="btn btn-sm btn-outline-danger remove-item" data-id="${id}"><i class="bi bi-x"></i></button></td>`;
      tbody.appendChild(tr);
    }
    totalEl.textContent = '₱ ' + total.toFixed(2);
  }

  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('.add-item');
    if (btn){
      const id = btn.dataset.id;
      const name = btn.dataset.name;
      const price = parseFloat(btn.dataset.price);
      const entry = cart.get(id) || { name, price, qty: 0 };
      entry.qty += 1;
      cart.set(id, entry);
      render();
    }
    const rm = e.target.closest('.remove-item');
    if (rm){ cart.delete(rm.dataset.id); render(); }
  });

  document.addEventListener('input', (e)=>{
    if (e.target.classList.contains('qty-input')){
      const id = e.target.getAttribute('data-id');
      const qty = Math.max(1, parseInt(e.target.value||'1',10));
      const entry = cart.get(id);
      if (entry){ entry.qty = qty; render(); }
    }
  });

  document.getElementById('btn-checkout').addEventListener('click', async ()=>{
    const items = Array.from(cart.entries()).map(([id, it])=>({ product_id: parseInt(id,10), quantity: it.qty }));
    const paid_amount = parseFloat(document.getElementById('paid-amount').value||'0');
    const note = document.getElementById('order-note').value||'';
    const statusEl = document.getElementById('checkout-status');
    if (items.length === 0){ statusEl.textContent = 'Cart is empty.'; return; }
    statusEl.textContent = 'Processing...';
    try{
      const resp = await fetch('module/save_order.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ items, paid_amount, note }) });
      const data = await resp.json();
      if (data.success){
        statusEl.textContent = `Order #${data.order_id} saved. Total ₱ ${data.total.toFixed(2)}`;
        cart.clear(); render();
      } else {
        statusEl.textContent = 'Failed: ' + (data.error||data.error_message||'Unknown error');
      }
    }catch(err){ statusEl.textContent = 'Error: ' + err.message; }
  });
})();
</script>


