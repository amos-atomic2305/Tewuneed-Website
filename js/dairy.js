// Fungsi untuk membuka modal produk
function openModal(modalId) {
  document.getElementById(modalId).style.display = 'block';
  document.body.style.overflow = 'hidden'; // Mencegah scroll di background
}

// Fungsi untuk menutup modal produk
function closeModal(modalId) {
  document.getElementById(modalId).style.display = 'none';
  document.body.style.overflow = 'auto'; // Mengembalikan scroll
}

// Tutup modal ketika mengklik di luar area modal
window.onclick = function(event) {
  if (event.target.className === 'product-modal') {
      event.target.style.display = 'none';
      document.body.style.overflow = 'auto';
  }
}

// Inisialisasi quantity selector untuk semua modal
document.addEventListener('DOMContentLoaded', function() {
  // Quantity selector functionality
  document.querySelectorAll('.quantity-selector').forEach(selector => {
      const decreaseBtn = selector.querySelector('.decrease');
      const increaseBtn = selector.querySelector('.increase');
      const qtyInput = selector.querySelector('.qty-input');
      
      decreaseBtn.addEventListener('click', () => {
          let value = parseInt(qtyInput.value);
          if (value > 1) {
              qtyInput.value = value - 1;
          }
      });
      
      increaseBtn.addEventListener('click', () => {
          let value = parseInt(qtyInput.value);
          qtyInput.value = value + 1;
      });
  });

  // Tambahkan event listener untuk semua tombol "Lihat Detail"
  document.querySelectorAll('.btn-detail').forEach(button => {
      button.addEventListener('click', function() {
          const productCard = this.closest('.product-card');
          const productTitle = productCard.querySelector('.product-title').textContent;
          
          // Cari modal yang sesuai berdasarkan judul produk
          const modals = document.querySelectorAll('.product-modal');
          modals.forEach(modal => {
              const modalTitle = modal.querySelector('.modal-product-title').textContent;
              if (modalTitle === productTitle) {
                  const modalId = modal.id;
                  openModal(modalId);
              }
          });
      });
  });

  // Update cart counter saat halaman dimuat
  updateCartCounter();
});

// Function to add to cart with selected quantity - dimodifikasi agar tidak memerlukan modalId
function addToCartWithQuantity(id, name, price, image) {
  // Mencari modal yang sedang terbuka
  const openModal = document.querySelector('.product-modal[style*="display: block"]');
  
  // Jika tidak ada modal yang terbuka, return
  if (!openModal) {
    console.error("Tidak ada modal yang sedang terbuka");
    return;
  }
  
  // Mengambil quantity dari modal yang sedang terbuka
  const quantity = parseInt(openModal.querySelector('.qty-input').value);
  
  // Ambil data keranjang dari localStorage atau buat baru jika kosong
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  
  // Cek apakah item sudah ada di keranjang
  const existingItem = cart.find(item => item.id === id);
  
  if (existingItem) {
      // Jika sudah ada, tambah quantity sesuai input
      existingItem.quantity += quantity;
  } else {
      // Jika belum ada, tambahkan item baru dengan quantity yang dipilih
      cart.push({
          id: id,
          name: name,
          price: price,
          image: image,
          quantity: quantity
      });
  }
  
  // Simpan ke localStorage
  localStorage.setItem('cart', JSON.stringify(cart));
  
  // Update counter keranjang
  updateCartCounter();
  
  // Tampilkan notifikasi yang menampilkan jumlah produk dengan benar
  showToast(`${quantity} ${name} telah ditambahkan ke keranjang`, 'success');
  
  // Tutup modal setelah ditambahkan ke keranjang
  closeModal(openModal.id);
}

// Modified addToCart function to prevent redirection
function addToCart(event, id, name, price, image, stock = null) {
  // Prevent the default behavior (redirection)
  event.preventDefault();
  
  // Replace local image paths with online URLs
  if (image.startsWith('Images/')) {
    // Map local paths to online URLs
    const imageMap = {
      'Images/Dairy/milk1.jpeg': 'https://i.ibb.co/hRDmxjK/milk1.jpg',
      'Images/Dairy/milk2.jpeg': 'https://i.ibb.co/23QqW38/milk2.jpg',
      'Images/Dairy/milk3.jpeg': 'https://i.ibb.co/4m2B6Hy/milk3.jpg',
      'Images/Dairy/milk4.webp': 'https://i.ibb.co/TTvkDyt/milk4.jpg',
      'Images/Dairy/milk5.webp': 'https://i.ibb.co/TwvRWjN/milk5.jpg',
      'Images/Dairy/milk6.webp': 'https://i.ibb.co/xX8gRsL/milk6.jpg',
      'Images/Dairy/milk7.jpg': 'https://i.ibb.co/DDt9SRZ/milk7.jpg',
      'Images/Dairy/cheese1.jpg': 'https://i.ibb.co/dJ9yXWF/cheese1.jpg'
    };
    
    // Try to find matching URL, or use placeholder
    image = imageMap[image] || 'https://i.ibb.co/4KN8Q5G/placeholder.jpg';
  }
  
  // Cari modal yang sedang terbuka
  let openModal;
  
  // Check if the button was clicked from Bootstrap modal
  if (event.target.closest('.modal')) {
    openModal = event.target.closest('.modal');
  } else {
    // Check for custom modal
    openModal = document.querySelector('.product-modal[style*="display: block"]');
  }
  
  if (openModal) {
    // Mengambil quantity dari modal yang sedang terbuka
    const qtyInput = openModal.querySelector('.qty-input');
    
    if (qtyInput) {
      const quantity = parseInt(qtyInput.value);
      
      // Check if the quantity is valid and within stock limits
      if (quantity <= 0) {
        showToast("Jumlah produk tidak valid", "danger");
        return;
      }
      
      if (stock && quantity > stock) {
        showToast(`Stok tidak mencukupi! Tersedia: ${stock}`, "danger");
        return;
      }
      
      // Gunakan quantity dari modal
      let cart = JSON.parse(localStorage.getItem('cart')) || [];
      const existingItem = cart.find(item => item.id === id);
      
      if (existingItem) {
        // Check if adding this quantity would exceed stock
        if (stock && (existingItem.quantity + quantity) > stock) {
          showToast(`Stok tidak mencukupi! Tersedia: ${stock}`, "danger");
          return;
        }
        existingItem.quantity += quantity;
      } else {
        cart.push({
          id: id,
          name: name,
          price: price,
          image: image,
          quantity: quantity
        });
      }
      
      localStorage.setItem('cart', JSON.stringify(cart));
      updateCartCounter();
      showToast(`${quantity} ${name} telah ditambahkan ke keranjang`, 'success');
      
      // Close Bootstrap modal if applicable
      if (event.target.closest('.modal')) {
        const bsModal = bootstrap.Modal.getInstance(openModal);
        if (bsModal) {
          bsModal.hide();
        }
      } else {
        // Close custom modal
        closeModal(openModal.id);
      }
    }
  } else {
    // Jika tidak ada modal yang terbuka, tambahkan 1 item
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existingItem = cart.find(item => item.id === id);
    
    // Check stock before adding
    if (stock && existingItem && (existingItem.quantity + 1) > stock) {
      showToast(`Stok tidak mencukupi! Tersedia: ${stock}`, "danger");
      return;
    }
    
    if (existingItem) {
      existingItem.quantity += 1;
    } else {
      cart.push({
        id: id,
        name: name,
        price: price,
        image: image,
        quantity: 1
      });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCounter();
    showToast(`1 ${name} telah ditambahkan ke keranjang`, 'success');
  }
}

// Fungsi untuk update counter keranjang
function updateCartCounter() {
  const cart = JSON.parse(localStorage.getItem('cart')) || [];
  const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
  const cartCountElements = document.querySelectorAll('.cart-count');
  
  if (cartCountElements) {
      cartCountElements.forEach(element => {
          element.textContent = totalItems;
      });
  }
}

// Fungsi untuk menampilkan notifikasi
function showToast(message, type) {
  let background = '';
  switch(type) {
      case 'success':
          background = 'linear-gradient(to right, #00b09b, #96c93d)';
          break;
      case 'danger':
          background = 'linear-gradient(to right, #ff416c, #ff4b2b)';
          break;
      default:
          background = 'linear-gradient(to right, #00b09b, #96c93d)';
  }
  
  Toastify({
      text: message,
      duration: 3000,
      close: true,
      gravity: "top",
      position: "right",
      backgroundColor: background,
      stopOnFocus: true
  }).showToast();
}

// Fungsi untuk search produk (jika diperlukan)
function searchProducts() {
  const searchTerm = document.querySelector('.search-bar').value.toLowerCase();
  const productCards = document.querySelectorAll('.product-card');
  
  productCards.forEach(card => {
      const title = card.querySelector('.product-title').textContent.toLowerCase();
      if (title.includes(searchTerm)) {
          card.style.display = 'block';
      } else {
          card.style.display = 'none';
      }
  });
}

// Event listener untuk search bar 
const searchBar = document.querySelector('.search-bar');
if (searchBar) {
  searchBar.addEventListener('keyup', function(event) {
      if (event.key === 'Enter') {
          searchProducts();
      }
  });
  
  const searchIcon = document.querySelector('.fa-search');
  if (searchIcon) {
      searchIcon.addEventListener('click', searchProducts);
  }
}