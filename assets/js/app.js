const shell = document.querySelector('.app-shell');
if (shell) {
  const mode = localStorage.getItem('theme') || 'light';
  shell.dataset.theme = mode;
  document.addEventListener('keydown', (e) => {
    if (e.key.toLowerCase() === 'd' && e.altKey) {
      shell.dataset.theme = shell.dataset.theme === 'dark' ? 'light' : 'dark';
      localStorage.setItem('theme', shell.dataset.theme);
    }
  });
}

const posApp = document.getElementById('posApp');
if (posApp) {
  const cart = [];
  const cartItems = document.getElementById('cartItems');
  const summary = document.getElementById('paymentSummary');
  const upiArea = document.getElementById('upiQrArea');
  const csrf = document.querySelector('input[name="csrf_token"]')?.value || '';

  function render() {
    cartItems.innerHTML = cart.map((c, i) => `<div>${c.name} x ${c.qty} = ₹${(c.price * c.qty).toFixed(2)} <button onclick="window.removeItem(${i})">x</button></div>`).join('');
    const sub = cart.reduce((a, c) => a + c.price * c.qty, 0);
    const discountVal = parseFloat(document.getElementById('discountValue').value || '0');
    const discountType = document.getElementById('discountType').value;
    const discount = discountType === 'percent' ? (sub * discountVal / 100) : discountVal;
    const taxEnabled = posApp.dataset.taxEnabled === '1';
    const tax = taxEnabled ? ((sub - discount) * (parseFloat(posApp.dataset.tax) / 100)) : 0;
    const total = Math.max(0, sub - discount + tax);
    summary.innerHTML = `Subtotal: ₹${sub.toFixed(2)}<br>Discount: ₹${discount.toFixed(2)}<br>Tax: ₹${tax.toFixed(2)}<br><strong>Grand Total: ₹${total.toFixed(2)}</strong>`;

    const mode = document.getElementById('paymentMode').value;
    if (mode === 'UPI') {
      const upiId = encodeURIComponent(posApp.dataset.upiId || '');
      const uri = `upi://pay?pa=${upiId}&pn=FINCROP%20TECHNOLOGY&am=${total.toFixed(2)}&cu=INR`;
      upiArea.innerHTML = `<p>UPI QR (configured ID: ${posApp.dataset.upiId})</p><img alt="UPI QR" src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=${encodeURIComponent(uri)}">`;
    } else {
      upiArea.innerHTML = '';
    }
    return { total, discount, tax, sub };
  }

  document.querySelectorAll('.product-btn').forEach((btn) => btn.addEventListener('click', () => {
    const id = parseInt(btn.dataset.id, 10);
    const item = cart.find(c => c.product_id === id);
    if (item) item.qty += 1;
    else cart.push({ product_id: id, name: btn.dataset.name, qty: 1, price: parseFloat(btn.dataset.price) });
    render();
  }));

  window.removeItem = (i) => { cart.splice(i, 1); render(); };
  ['discountValue', 'discountType', 'paymentMode'].forEach(id => document.getElementById(id).addEventListener('change', render));

  document.getElementById('suspendBtn').addEventListener('click', () => {
    localStorage.setItem('suspended_order', JSON.stringify(cart));
    alert('Order suspended');
  });
  document.getElementById('resumeBtn').addEventListener('click', () => {
    const data = JSON.parse(localStorage.getItem('suspended_order') || '[]');
    cart.length = 0; cart.push(...data); render();
  });

  document.getElementById('payNowBtn').addEventListener('click', async () => {
    const totals = render();
    if (!cart.length) return alert('Cart empty');
    if (!confirm('Confirm payment?')) return;
    const amountPaid = parseFloat(document.getElementById('amountPaid').value || '0');
    const mode = document.getElementById('paymentMode').value;
    const payload = {
      csrf_token: csrf,
      customer_id: document.getElementById('customerId').value,
      items: cart.map(c => ({ product_id: c.product_id, quantity: c.qty })),
      discount: totals.discount,
      payment_mode: mode,
      amount_paid: amountPaid || totals.total
    };
    const res = await fetch('/api/checkout.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) });
    const json = await res.json();
    if (json.success) {
      cart.length = 0;
      localStorage.removeItem('suspended_order');
      window.location.href = json.invoice_url;
    } else {
      alert(json.error || 'Payment failed');
    }
  });

  render();
}
