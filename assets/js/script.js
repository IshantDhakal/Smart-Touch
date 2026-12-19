function getAppUrl(path) {
  const base = (window.SMARTTOUCH_BASE_URL || '').replace(/\/+$/, '');
  return base ? `${base}/${path}` : path;
}

// ============ Cart count badge ============
function refreshCartCount() {
  const badge = document.getElementById('cart-count');
  if (!badge) return;
  fetch(getAppUrl('cart_count.php'))
    .then(res => res.json())
    .then(data => {
      badge.textContent = data.count > 0 ? data.count : '';
    })
    .catch(() => {});
}

// ============ Wishlist count badge ============
function refreshWishlistCount() {
  const badge = document.getElementById('wishlist-count');
  if (!badge) return;
  fetch(getAppUrl('wishlist_count.php'))
    .then(res => res.json())
    .then(data => {
      badge.textContent = data.count > 0 ? data.count : '';
    })
    .catch(() => {});
}

document.addEventListener('DOMContentLoaded', function () {
  refreshCartCount();
  refreshWishlistCount();
});

// ============ Quantity +/- buttons (product detail & cart) ============
document.addEventListener('click', function (e) {
  if (e.target.matches('.qty-plus')) {
    const input = e.target.parentElement.querySelector('input[type=number]');
    input.value = parseInt(input.value || 1) + 1;
  }
  if (e.target.matches('.qty-minus')) {
    const input = e.target.parentElement.querySelector('input[type=number]');
    input.value = Math.max(1, parseInt(input.value || 1) - 1);
  }
});

// ============ Add / remove wishlist via AJAX ============
document.addEventListener('click', function (e) {
  if (e.target.matches('.wishlist-btn')) {
    e.preventDefault();
    const btn = e.target;
    const productId = btn.dataset.id;

    fetch(getAppUrl('toggle_wishlist.php'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `product_id=${encodeURIComponent(productId)}`
    })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'login_required') {
          window.location.href = 'login.php';
          return;
        }
        if (data.status === 'added') {
          btn.textContent = 'Remove from Wishlist';
          btn.dataset.active = '1';
          refreshWishlistCount();
        } else if (data.status === 'removed') {
          btn.textContent = 'Add to Wishlist';
          btn.dataset.active = '0';
          refreshWishlistCount();
          // If we're on the wishlist page itself, remove the whole card
          if (window.location.pathname.endsWith('wishlist.php')) {
            const card = btn.closest('.product-card');
            if (card) card.remove();
          }
        } else {
          alert(data.message || 'Something went wrong.');
        }
      })
      .catch(() => alert('Network error. Please try again.'));
  }
});

// ============ Add to cart via AJAX on product grid ============
document.addEventListener('click', function (e) {
  if (e.target.matches('.add-to-cart-btn')) {
    e.preventDefault();
    const btn = e.target;
    const productId = btn.dataset.id;

    fetch(getAppUrl('add_to_cart.php'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `product_id=${encodeURIComponent(productId)}&quantity=1`
    })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'login_required') {
          window.location.href = 'login.php';
          return;
        }
        if (data.status === 'ok') {
          btn.textContent = 'Added';
          setTimeout(() => (btn.textContent = 'Add to Cart'), 1200);
          refreshCartCount();
        } else {
          alert(data.message || 'Could not add to cart.');
        }
      })
      .catch(() => alert('Network error. Please try again.'));
  }
});
