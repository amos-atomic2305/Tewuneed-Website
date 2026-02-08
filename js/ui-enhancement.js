/**
 * Tewuneed UI Enhancement
 * Script untuk meningkatkan pengalaman pengguna website Tewuneed
 */

// Back to Top Button
document.addEventListener('DOMContentLoaded', function() {
    // Buat tombol back-to-top
    const backToTopButton = document.createElement('button');
    backToTopButton.id = 'back-to-top-btn';
    backToTopButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTopButton.setAttribute('title', 'Kembali ke atas');
    backToTopButton.classList.add('back-to-top-btn');
    document.body.appendChild(backToTopButton);

    // Tampilkan/sembunyikan tombol berdasarkan scroll
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add('show');
        } else {
            backToTopButton.classList.remove('show');
        }
    });

    // Scroll ke atas saat tombol diklik
    backToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Generate Breadcrumbs
    generateBreadcrumbs();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize category filters
    initializeCategoryFilters();
});

// Fungsi untuk menghasilkan breadcrumbs berdasarkan URL saat ini
function generateBreadcrumbs() {
    const breadcrumbContainer = document.getElementById('breadcrumb-container');
    
    if (!breadcrumbContainer) return;
    
    const path = window.location.pathname;
    const filename = path.split('/').pop();
    const filenameWithoutExt = filename.replace('.html', '');
    
    let breadcrumbHTML = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    breadcrumbHTML += '<li class="breadcrumb-item"><a href="home.html">Home</a></li>';
    
    if (filename !== 'home.html') {
        const pageName = formatBreadcrumbName(filenameWithoutExt);
        breadcrumbHTML += `<li class="breadcrumb-item active" aria-current="page">${pageName}</li>`;
    }
    
    breadcrumbHTML += '</ol></nav>';
    
    breadcrumbContainer.innerHTML = breadcrumbHTML;
}

// Format nama halaman untuk breadcrumbs
function formatBreadcrumbName(name) {
    switch(name) {
        case 'keranjang':
            return 'Keranjang Belanja';
        case 'my_account':
            return 'Akun Saya';
        case 'order':
            return 'Pesanan Saya';
        case 'dairy':
            return 'Produk Susu';
        case 'vegetables':
            return 'Sayuran & Buah';
        case 'cosmetics':
            return 'Kosmetik & Perawatan';
        case 'olahraga':
            return 'Peralatan Olahraga';
        case 'medicine':
            return 'Obat-obatan';
        case 'Electronics':
            return 'Elektronik';
        case 'Products':
            return 'Semua Produk';
        case 'login':
            return 'Masuk';
        case 'signup':
            return 'Daftar';
        case 'reset':
            return 'Reset Password';
        default:
            return name.charAt(0).toUpperCase() + name.slice(1);
    }
}

// Inisialisasi tooltips Bootstrap
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    if (tooltipTriggerList.length > 0) {
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl, {
                trigger: 'hover'
            });
        });
    }
}

// Inisialisasi filter kategori untuk halaman produk
function initializeCategoryFilters() {
    const filterButtons = document.querySelectorAll('.category-filter');
    
    if (filterButtons.length === 0) return;
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            const productCards = document.querySelectorAll('.product-card');
            
            // Toggle active class
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            if (category === 'all') {
                // Tampilkan semua produk
                productCards.forEach(card => {
                    card.style.display = 'block';
                });
            } else {
                // Filter produk berdasarkan kategori
                productCards.forEach(card => {
                    if (card.getAttribute('data-category') === category) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
        });
    });
}

// Inisialisasi tab untuk semua halaman yang menggunakan tabs
function initializeTabs() {
    const triggerTabList = [].slice.call(document.querySelectorAll('.nav-tabs a'));
    triggerTabList.forEach(function (triggerEl) {
        const tabTrigger = new bootstrap.Tab(triggerEl);
        
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault();
            tabTrigger.show();
        });
    });
}

// Fungsi untuk membuat image gallery dengan lightbox
function initializeLightboxGallery() {
    const galleryImages = document.querySelectorAll('.gallery-image');
    
    if (galleryImages.length === 0) return;
    
    galleryImages.forEach(image => {
        image.addEventListener('click', function() {
            const src = this.getAttribute('src');
            const alt = this.getAttribute('alt');
            
            const modal = document.createElement('div');
            modal.classList.add('lightbox-modal');
            
            const modalContent = `
                <div class="lightbox-content">
                    <span class="lightbox-close">&times;</span>
                    <img src="${src}" alt="${alt}" class="lightbox-img">
                    <div class="lightbox-caption">${alt}</div>
                </div>
            `;
            
            modal.innerHTML = modalContent;
            document.body.appendChild(modal);
            
            // Tampilkan modal dengan animasi
            setTimeout(() => {
                modal.classList.add('show');
            }, 10);
            
            // Tutup modal saat klik tombol close
            const closeBtn = modal.querySelector('.lightbox-close');
            closeBtn.addEventListener('click', function() {
                modal.classList.remove('show');
                setTimeout(() => {
                    modal.remove();
                }, 300);
            });
            
            // Tutup modal saat klik di luar gambar
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('show');
                    setTimeout(() => {
                        modal.remove();
                    }, 300);
                }
            });
        });
    });
}
