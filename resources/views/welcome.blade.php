<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AyatOutdoor - Peralatan Pendaki Gunung Berkualitas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #f8f9fa;
        }

        /* Color Variables */
        :root {
            --primary: #1a472a;
            --primary-light: #2d5a3d;
            --accent: #c67c4e;
            --accent-light: #d99066;
            --neutral-light: #f5f5f5;
            --neutral-dark: #333;
            --border: #e0e0e0;
        }

        /* Header & Navigation */
        header {
            background-color: #fff;
            padding: 1.5rem 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 2px;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--neutral-dark);
            font-weight: 500;
            transition: color 0.3s;
        }

        nav a:hover {
            color: var(--accent);
        }

        .nav-btn {
            background-color: transparent;
            border: none;
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            transition: color 0.3s;
        }

        .nav-btn:hover {
            color: var(--accent);
        }

        .cart-icon {
            width: 24px;
            height: 24px;
            background-color: var(--accent);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 6rem 2rem;
            text-align: center;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .btn-primary {
            display: inline-block;
            padding: 0.75rem 2.5rem;
            background-color: var(--accent);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background-color: var(--accent-light);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        .hero-image {
        background: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1200&q=80')
        center/cover no-repeat;
        height: 400px;
        border-radius: 12px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        /* Products Section */
        .products {
            padding: 4rem 2rem;
            background-color: white;
        }

        .products-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .section-header p {
            font-size: 1.1rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .product-image {
            height: 250px;
            background: url('/placeholder.svg?height=250&width=280') center/cover;
            background-color: var(--neutral-light);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-category {
            color: var(--accent);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .product-name {
            font-size: 1.3rem;
            color: var(--neutral-dark);
            margin: 0.5rem 0;
        }

        .product-description {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .btn-add {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }

        .btn-add:hover {
            background-color: var(--accent);
        }

        /* Features Section */
        .features {
            padding: 4rem 2rem;
            background-color: var(--neutral-light);
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-item {
            background-color: white;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .feature-item h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .feature-item p {
            color: #666;
            font-size: 0.95rem;
        }

        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .cta-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .cta h2 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
        }

        .cta p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        /* Footer */
        footer {
            background-color: #1a1a1a;
            color: #ccc;
            padding: 3rem 2rem;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            color: white;
            margin-bottom: 1rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: var(--accent);
        }

        .footer-bottom {
            border-top: 1px solid #333;
            padding-top: 2rem;
            text-align: center;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background-color: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 400px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .modal-header h2 {
            color: var(--primary);
            font-size: 1.8rem;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
            transition: color 0.3s;
        }

        .close-btn:hover {
            color: var(--neutral-dark);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--neutral-dark);
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(198, 124, 78, 0.1);
        }

        .modal-button {
            width: 100%;
            padding: 0.9rem;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }

        .modal-button:hover {
            background-color: var(--primary-light);
            transform: translateY(-2px);
        }

        .toggle-form {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
        }

        .toggle-form button {
            background: none;
            border: none;
            color: var(--accent);
            font-weight: 600;
            cursor: pointer;
            transition: color 0.3s;
        }

        .toggle-form button:hover {
            color: var(--accent-light);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-container {
                grid-template-columns: 1fr;
                padding: 3rem 0;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            nav ul {
                gap: 1rem;
                font-size: 0.9rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .section-header h2 {
                font-size: 2rem;
            }

            .cta h2 {
                font-size: 1.8rem;
            }

            .hero-image {
                height: 300px;
            }

            /* Modal Responsive Styles */
            .modal-content {
                width: 95%;
                padding: 2rem;
            }

            .modal-header h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">AyatOutdoor</div>
            <nav>
                <ul>
                    <li><a href="#home">Beranda</a></li>
                    <li><a href="#products">Produk</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#contact">Kontak</a></li>
                    <li><button class="nav-btn" id="loginBtn">Masuk</button></li>
                    <li><button class="nav-btn" id="registerBtn">Daftar</button></li>
                    <li><div class="cart-icon">0</div></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-container">
            <div class="hero-content">
                <h1>Jelajahi Petualangan Anda dengan alat-alat ini</h1>
                <p>Perlengkapan pendaki gunung berkualitas tinggi untuk semua level petualang. Dipercaya oleh ribuan pendaki di seluruh Indonesia.</p>
                <button class="btn-primary">Mulai Belanja</button>
            </div>
            <div class="hero-image"></div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products" id="products">
        <div class="products-container">
            <div class="section-header">
                <h2>Koleksi Unggulan</h2>
                <p>Pilih dari berbagai perlengkapan hiking dan pendakian berkualitas premium</p>
            </div>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <div class="product-category">Backpack</div>
                        <h3 class="product-name">Summit Pro 60L</h3>
                        <p class="product-description">Tas hiking dengan kapasitas besar untuk petualangan di alam liar.</p>
                        <div class="product-footer">
                            <span class="price">Rp 2.199.000</span>
                            <button class="btn-add">+ Keranjang</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <div class="product-category">Sepatu</div>
                        <h3 class="product-name">Mountain Trek Boots</h3>
                        <p class="product-description">Sepatu hiking dengan grip maksimal dan daya tahan di medan berat.</p>
                        <div class="product-footer">
                            <span class="price">Rp 1.299.000</span>
                            <button class="btn-add">+ Keranjang</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <div class="product-category">Pakaian</div>
                        <h3 class="product-name">Thermal Base Layer</h3>
                        <p class="product-description">Lapisan dalam berkualitas tinggi untuk menjaga kehangatan di ketinggian.</p>
                        <div class="product-footer">
                            <span class="price">Rp 649.000</span>
                            <button class="btn-add">+ Keranjang</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <div class="product-category">Aksesoris</div>
                        <h3 class="product-name">Climbing Rope 50m</h3>
                        <p class="product-description">Tali pendakian berkualitas dengan sertifikasi keamanan internasional.</p>
                        <div class="product-footer">
                            <span class="price">Rp 1.299.000</span>
                            <button class="btn-add">+ Keranjang</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <div class="product-category">Camping</div>
                        <h3 class="product-name">Lightweight Tent 3 Orang</h3>
                        <p class="product-description">Tenda camping tahan cuaca dengan desain minimalis dan ringan.</p>
                        <div class="product-footer">
                            <span class="price">Rp 1.599.000</span>
                            <button class="btn-add">+ Keranjang</button>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <div class="product-info">
                        <div class="product-category">Kesehatan</div>
                        <h3 class="product-name">First Aid Kit Premium</h3>
                        <p class="product-description">Perlengkapan P3K lengkap untuk perjalanan hiking dan outdoor adventure.</p>
                        <div class="product-footer">
                            <span class="price">Rp 399.000</span>
                            <button class="btn-add">+ Keranjang</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="about">
        <div class="features-container">
            <div class="section-header">
                <h2>Mengapa Pilih Kami?</h2>
                <p>Komitmen kami adalah memberikan pengalaman terbaik untuk petualangan Anda</p>
            </div>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">✓</div>
                    <h3>Kualitas Terjamin</h3>
                    <p>Semua produk melalui quality control ketat dan tersertifikasi internasional.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🚚</div>
                    <h3>Pengiriman Cepat</h3>
                    <p>Gratis ongkir untuk pembelian di atas Rp 500.000 ke seluruh Indonesia.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">💬</div>
                    <h3>Konsultasi Gratis</h3>
                    <p>Tim expert kami siap membantu memilih peralatan yang tepat untuk Anda.</p>
                </div>
                <div class="feature-item">
                    <div class="feature-icon">🔄</div>
                    <h3>Garansi & Return</h3>
                    <p>Garansi resmi dan kebijakan return 30 hari tanpa pertanyaan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="contact">
        <div class="cta-container">
            <h2>Siap untuk Petualangan Berikutnya?</h2>
            <p>Dapatkan penawaran eksklusif dan tips pendakian langsung ke email Anda</p>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <input type="email" placeholder="Masukkan email Anda" style="flex: 1; padding: 0.8rem; border-radius: 50px; border: none; font-size: 1rem;">
                <button class="btn-primary" style="background-color: var(--accent);">Berlangganan</button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>AyatOutdoor</h3>
                    <p style="margin-top: 0.5rem;">Perlengkapan pendaki gunung terpercaya sejak 2025.</p>
                </div>
                <div class="footer-section">
                    <h3>Produk</h3>
                    <ul>
                        <li><a href="#">Backpack</a></li>
                        <li><a href="#">Sepatu Hiking</a></li>
                        <li><a href="#">Tenda</a></li>
                        <li><a href="#">Aksesori</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Perusahaan</h3>
                    <ul>
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Legal</h3>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Kebijakan Pengembalian</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 AyatOutdoor. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Modal Structure -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Masuk</h2>
                <button class="close-btn" onclick="closeLoginModal()">&times;</button>
            </div>
            <form id="loginForm" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" name="email" required placeholder="your@email.com">
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" required placeholder="Masukkan password Anda">
                </div>
                <button type="submit" class="modal-button">Masuk</button>
            </form>
            <div class="toggle-form">
                Belum punya akun? <button onclick="toggleToRegister()">Daftar sekarang</button>
            </div>
        </div>
    </div>

    <div class="modal" id="registerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Daftar</h2>
                <button class="close-btn" onclick="closeRegisterModal()">&times;</button>
            </div>
            <form id="registerForm" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label for="registerName">Nama Lengkap</label>
                    <input type="text" id="registerName" name="name" required placeholder="Nama Anda">
                </div>
                <div class="form-group">
                    <label for="registerEmail">Email</label>
                    <input type="email" id="registerEmail" name="email" required placeholder="your@email.com">
                </div>
                <div class="form-group">
                    <label for="registerPassword">Password</label>
                    <input type="password" id="registerPassword" name="password" required placeholder="Minimal 6 karakter">
                </div>
                <div class="form-group">
                    <label for="confirmPassword">Konfirmasi Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Ulangi password Anda">
                </div>
                <button type="submit" class="modal-button">Daftar</button>
            </form>
            <div class="toggle-form">
                Sudah punya akun? <button onclick="toggleToLogin()">Masuk di sini</button>
            </div>
        </div>
    </div>

    <script>
        // Simple add to cart functionality
        const addButtons = document.querySelectorAll('.btn-add');
        const cartIcon = document.querySelector('.cart-icon');
        let cartCount = 0;

        addButtons.forEach(button => {
            button.addEventListener('click', function() {
                cartCount++;
                cartIcon.textContent = cartCount;
                cartIcon.style.backgroundColor = '#c67c4e';
                
                // Show feedback
                const originalText = this.textContent;
                this.textContent = '✓ Ditambahkan';
                setTimeout(() => {
                    this.textContent = originalText;
                }, 1500);
            });
        });

        // Modal functionality
        const loginBtn = document.getElementById('loginBtn');
        const registerBtn = document.getElementById('registerBtn');
        const loginModal = document.getElementById('loginModal');
        const registerModal = document.getElementById('registerModal');

        // Open login modal
        loginBtn.addEventListener('click', function() {
            loginModal.classList.add('active');
        });

        // Open register modal
        registerBtn.addEventListener('click', function() {
            registerModal.classList.add('active');
        });

        // Close login modal
        function closeLoginModal() {
            loginModal.classList.remove('active');
        }

        // Close register modal
        function closeRegisterModal() {
            registerModal.classList.remove('active');
        }

        // Toggle to register from login
        function toggleToRegister() {
            closeLoginModal();
            registerModal.classList.add('active');
        }

        // Toggle to login from register
        function toggleToLogin() {
            closeRegisterModal();
            loginModal.classList.add('active');
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target === loginModal) {
                closeLoginModal();
            }
            if (event.target === registerModal) {
                closeRegisterModal();
            }
        });

        // Handle login form submission
        function handleLogin(event) {
            event.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            console.log('Login attempt with email:', email);
            alert(`Terima kasih telah masuk, ${email}!`);
            
            // Reset form
            document.getElementById('loginForm').reset();
            closeLoginModal();
        }

        // Handle register form submission
        function handleRegister(event) {
            event.preventDefault();
            const name = document.getElementById('registerName').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Validate passwords match
            if (password !== confirmPassword) {
                alert('Password dan konfirmasi password tidak cocok!');
                return;
            }
            
            console.log('Registration with email:', email);
            alert(`Selamat bergabung, ${name}! Akun Anda telah dibuat.`);
            
            // Reset form
            document.getElementById('registerForm').reset();
            closeRegisterModal();
        }
    </script>
</body>
</html>
