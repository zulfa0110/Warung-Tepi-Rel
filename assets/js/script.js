// ========================================
// WARLOK TEPI REL
// ========================================

// Format Rupiah
function formatRupiah(angka) {
  return "Rp " + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Parse Rupiah to Number
function parseRupiah(str) {
  return parseInt(str.replace(/[^0-9]/g, "")) || 0;
}

// Cart Management
let cart = [];

// Add to Cart
function addToCart(id, nama, harga, stok) {
  if (stok <= 0) {
    showAlert("Stok habis!", "danger");
    return;
  }

  const existingItem = cart.find((item) => item.id === id);

  if (existingItem) {
    if (existingItem.qty >= stok) {
      showAlert("Stok tidak mencukupi!", "danger");
      return;
    }
    existingItem.qty++;
    existingItem.subtotal = existingItem.qty * existingItem.harga;
  } else {
    cart.push({
      id: id,
      nama: nama,
      harga: harga,
      qty: 1,
      subtotal: harga,
      stok: stok,
    });
  }

  updateCartUI();
  highlightMenuCard(id);
}

// Update Quantity
function updateQty(id, action) {
  const item = cart.find((item) => item.id === id);

  if (!item) return;

  if (action === "plus") {
    if (item.qty >= item.stok) {
      showAlert("Stok tidak mencukupi!", "danger");
      return;
    }
    item.qty++;
  } else if (action === "minus") {
    item.qty--;
    if (item.qty <= 0) {
      cart = cart.filter((i) => i.id !== id);
    }
  }

  if (item.qty > 0) {
    item.subtotal = item.qty * item.harga;
  }

  updateCartUI();
}

// Remove from Cart
function removeFromCart(id) {
  cart = cart.filter((item) => item.id !== id);
  updateCartUI();
}

// Clear Cart
function clearCart() {
  cart = [];
  updateCartUI();
}

// Update Cart UI
function updateCartUI() {
  const cartItemsEl = document.getElementById("cart-items");
  const cartCountEl = document.getElementById("cart-count");
  const totalEl = document.getElementById("cart-total");

  if (!cartItemsEl) return;

  let total = 0;

  if (cart.length === 0) {
    cartItemsEl.innerHTML = `
            <div class="cart-empty">
                <i class="bi bi-cart-x"></i>
                <p>Keranjang kosong</p>
            </div>
        `;
  } else {
    cartItemsEl.innerHTML = cart
      .map((item) => {
        total += item.subtotal;
        return `
                <div class="cart-item" data-id="${item.id}">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.nama}</div>
                        <div class="cart-item-price">${formatRupiah(item.harga)}</div>
                    </div>
                    <div class="cart-item-qty">
                        <button class="qty-btn minus" onclick="updateQty(${item.id}, 'minus')">
                            <i class="bi bi-dash"></i>
                        </button>
                        <span class="qty-value">${item.qty}</span>
                        <button class="qty-btn plus" onclick="updateQty(${item.id}, 'plus')">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <div class="cart-item-subtotal">${formatRupiah(item.subtotal)}</div>
                </div>
            `;
      })
      .join("");
  }

  if (cartCountEl)
    cartCountEl.textContent = cart.reduce((sum, item) => sum + item.qty, 0);
  if (totalEl) totalEl.textContent = formatRupiah(total);

  // Update hidden input for form
  const cartDataInput = document.getElementById("cart-data");
  if (cartDataInput) {
    cartDataInput.value = JSON.stringify(cart);
  }

  // Update kembalian
  calculateKembalian();
}

// Calculate Kembalian
function calculateKembalian() {
  const bayarInput = document.getElementById("bayar");
  const kembalianEl = document.getElementById("kembalian");

  if (!bayarInput || !kembalianEl) return;

  const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
  const bayar = parseRupiah(bayarInput.value);
  const kembalian = bayar - total;

  kembalianEl.textContent = formatRupiah(Math.max(0, kembalian));

  if (kembalian < 0 && bayar > 0) {
    kembalianEl.parentElement.classList.add("minus");
    kembalianEl.textContent = "Kurang " + formatRupiah(Math.abs(kembalian));
  } else {
    kembalianEl.parentElement.classList.remove("minus");
  }
}

// Set Quick Cash
function setQuickCash(amount) {
  const bayarInput = document.getElementById("bayar");
  if (bayarInput) {
    bayarInput.value = formatRupiah(amount);
    calculateKembalian();
  }
}

// Highlight Menu Card
function highlightMenuCard(id) {
  const card = document.querySelector(`.menu-card[data-id="${id}"]`);
  if (card) {
    card.classList.add("selected");
    setTimeout(() => {
      card.classList.remove("selected");
    }, 300);
  }
}

// Filter Menu by Category
function filterCategory(kategoriId) {
  const menuCards = document.querySelectorAll(".menu-card");
  const tabs = document.querySelectorAll(".category-tab");

  tabs.forEach((tab) => tab.classList.remove("active"));
  event.target.closest(".category-tab").classList.add("active");

  menuCards.forEach((card) => {
    if (
      kategoriId === "all" ||
      card.dataset.kategori === kategoriId.toString()
    ) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}

// Search Menu
function searchMenu(query) {
  const menuCards = document.querySelectorAll(".menu-card");
  query = query.toLowerCase();

  menuCards.forEach((card) => {
    const nama = card.dataset.nama.toLowerCase();
    if (nama.includes(query)) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}

// Show Alert
function showAlert(message, type = "success") {
  const alertContainer = document.getElementById("alert-container");
  if (!alertContainer) return;

  const alert = document.createElement("div");
  alert.className = `alert alert-${type}`;
  alert.innerHTML = `
        <i class="bi bi-${type === "success" ? "check-circle" : "exclamation-circle"}"></i>
        ${message}
    `;

  alertContainer.appendChild(alert);

  setTimeout(() => {
    alert.remove();
  }, 3000);
}

// Modal Functions
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add("active");
  }
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.remove("active");
  }
}

// Close modal on overlay click
document.addEventListener("click", function (e) {
  if (e.target.classList.contains("modal-overlay")) {
    e.target.classList.remove("active");
  }
});

// Confirm Delete
function confirmDelete(url, message = "Yakin ingin menghapus data ini?") {
  if (confirm(message)) {
    window.location.href = url;
  }
}

function processTransaction() {
  if (cart.length === 0) {
    showAlert("Keranjang masih kosong!", "danger");
    return false;
  }

  const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
  const bayarInput = document.getElementById("bayar");
  const bayar = parseRupiah(bayarInput.value);

  if (bayar < total) {
    showAlert("Pembayaran kurang!", "danger");
    bayarInput.focus();
    return false;
  }

  // Set nilai sebelum submit
  document.getElementById("bayar-value").value = bayar;

  // Submit form
  document.getElementById("transaction-form").submit();
}

// Format input as Rupiah
function formatInputRupiah(input) {
  let value = input.value.replace(/[^0-9]/g, "");
  if (value) {
    input.value = formatRupiah(parseInt(value));
  }
}

// Toggle Sidebar Mobile
function toggleSidebar() {
  const sidebar = document.querySelector(".sidebar");
  if (sidebar) {
    sidebar.classList.toggle("active");
  }
}

// Initialize
document.addEventListener("DOMContentLoaded", function () {
  // Initialize tooltips, etc.

  // Auto-hide alerts after 5 seconds
  const alerts = document.querySelectorAll(".alert");
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0";
      setTimeout(() => alert.remove(), 300);
    }, 5000);
  });
});
