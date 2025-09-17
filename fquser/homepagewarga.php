<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/img/logo1.png">
    <title>FixQuick</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/table.css">
    <!-- <link rel="stylesheet" href="css/tambahan.css"> -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-DM Sans">

    <div class="loader" id="loader">
        <img src="assets/load/loader.gif" alt="Loading...">
    </div>

    <nav class="navbar">
        <div class="navbar-logo">
            <img src="assets/img/logo1.png" alt="FixQuick logo" class="logo">
            <span class="logo-text">FixQuick</span>
        </div>
        <div class="navbar-menu">
            <a href="#" class="menu-link">Hubungi kami</a>
            <button class="logout-button desktop-only" onclick="confirmLogout()">Keluar</button>
            <a href="profilwarga.html" class="profile-link">
                <i class="fas fa-user-circle menu-icon desktop-only" id="profil_warga"></i>
                <span class="tooltip">Profile</span>
            </a>
            <!-- <i class="fas fa-user-circle menu-icon desktop-only"></i> -->
            <i class="fas fa-cog menu-icon desktop-only"></i>
        </div>
        <button class="hamburger-button" id="hamburger">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu hidden" id="mobileMenu">
        <a href="#" class="menu-link mobile-only">Hubungi kami</a>
        <a href="profilwarga.html" class="profile-button mobile-only">Profil</a>
        <button class="setting-button mobile-only">Pengaturan</button>
        <button class="logout-button mobile-only" onclick="confirmLogout()">Keluar</button>
    </div>

    <main class="main-content">
        <div class="hero">
            <p class="hero-text">Pelayanan yang ramah dan handal</p>
            <h1 class="hero-title">Pelayanan</h1>
            <div class="hero-services">
                <div class="service-category">jasa</div>
                <h1 class="service-title">profesional</h1>
            </div>
            <p class="hero-description">Saat anda melakukan sesuatu yang penting atau sedang tidak bisa menangani
                masalah sendiri, kami akan sedia membantu segala sesuatu yang tidak bisa anda selesaikan</p>
        </div><br>

        <div class="services-intro">
            <h1 class="services-title">Pelayanan jasa <br>yang kami sediakan</h1>
            <p class="services-description">Anda bisa memilih salah satu pelayanan jasa yang kami sediakan sesuai dengan
                kebutuhan anda saat ini.</p>
            <p class="services-description">Pesan layanan yang tersedia dengan klik tombol pesan di bawah ini.</p>
        </div><br>
        <div class="search-box">
            <input type="text" placeholder="Cari Layanan yang tersedia...">
        </div><br>
        <div class="service-options">
            <span id="bersih-bersih" class="service-tab active">Layanan bersih-bersih</span>
            <span id="perbaikan-ac" class="service-tab">Layanan perbaikan AC</span>
            <span id="perbaikan-listrik" class="service-tab">Layanan perbaikan listrik</span>
            <span id="perbaikan-ledeng" class="service-tab">Layanan perbaikan ledeng</span>
        </div>
        <br>

        <div class="card-container">
            <!-- Card Layanan Bersih-bersih -->
            <div id="card-bersih-bersih" class="card service-card">
                <div class="card-header">
                    <h2 class="card-title">Ibu Fitriani</h2>
                    <div class="rating">
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                    </div>
                </div>
                <img src="https://storage.googleapis.com/a1aa/image/MAlZl96qD8amPR47kLZCmsMvSKw6VCplkAV5ylbaQaGnPl7E.jpg"
                    alt="A woman holding a basket of cleaning supplies" class="card-image">
                <div class="card-footer">
                    <p class="card-price mr-3">Rp 25.000/jam</p>
                    <button class="order-button" onclick="redirectToPesanan()">Pesan</button>
                </div>
            </div>

            <!-- Card Layanan Perbaikan AC -->
            <div id="card-perbaikan-ac" class="card service-card" style="display: none;">
                <div class="card-header">
                    <h2 class="card-title">Pak Joko</h2>
                    <div class="rating">
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                    </div>
                </div>
                <img src="https://example.com/ac-repair.jpg" alt="AC repair" class="card-image">
                <div class="card-footer">
                    <p class="card-price mr-3">Rp 50.000/jam</p>
                    <button class="order-button" onclick="redirectToPesanan()">Pesan</button>
                </div>
            </div>

            <!-- Card Layanan Perbaikan Listrik -->
            <div id="card-perbaikan-listrik" class="card service-card" style="display: none;">
                <div class="card-header">
                    <h2 class="card-title">Bapak Sugiarto</h2>
                    <div class="rating">
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                    </div>
                </div>
                <img src="https://example.com/electrical-repair.jpg" alt="Electrical repair" class="card-image">
                <div class="card-footer">
                    <p class="card-price mr-3">Rp 60.000/jam</p>
                    <button class="order-button" onclick="redirectToPesanan()">Pesan</button>
                </div>
            </div>

            <!-- Card Layanan Perbaikan Ledeng -->
            <div id="card-perbaikan-ledeng" class="card service-card" style="display: none;">
                <div class="card-header">
                    <h2 class="card-title">Ibu Rina</h2>
                    <div class="rating">
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                        <i class="fas fa-star star-icon"></i>
                    </div>
                </div>
                <img src="https://example.com/plumbing-repair.jpg" alt="Plumbing repair" class="card-image">
                <div class="card-footer">
                    <p class="card-price mr-3">Rp 45.000/jam</p>
                    <button class="order-button">Pesan</button>
                </div>
            </div>
        </div>

        <!-- Tabel daftar pesanan -->
        <div class="services-intro">
            <h1 class="services-title">Pesanan Real-Time</h1>
            <p class="services-description">Berikut ini Real-time data pesanan masuk terbaru FixQuick.</p>
        </div><br>
        <div class="table-container">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Masukkan Nomor Invoice Anda..."
                    onkeyup="searchTable()">
            </div>
            <!-- <input type="text" id="searchInput" placeholder="Cari data..." class="search-input" onkeyup="searchTable()"> -->
            <table class="striped-table">
                <thead class="judultabel">
                    <tr>
                        <th>Nomor Invoice</th>
                        <th>Nama Warga</th>
                        <th>Penyedia Layanan</th>
                        <th>Jenis Layanan</th>
                        <th>Tanggal pesan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>FQ4B8D1X24</td>
                        <td>John Doe</td>
                        <td>Ibu Fitriani</td>
                        <td>Engineer</td>
                        <td>12/11/2024</td>
                        <td><span class="status-in-process">Dalam Proses</span></td>
                    </tr>
                    <tr>
                        <td>FQ456D1X24</td>
                        <td>Jane Smith</td>
                        <td>Ibu Fitriani</td>
                        <td>Designer</td>
                        <td>6/11/2024</td>
                        <td><span class="status-in-process">Dalam Proses</span></td>
                    </tr>
                    <tr>
                        <td>FQ3B8C3X24</td>
                        <td>Michael Johnson</td>
                        <td>Ibu Fitriani</td>
                        <td>Developer</td>
                        <td>3/11/2024</td>
                        <td><span class="status-in-process">Dalam Proses</span></td>
                    </tr>
                    <tr>
                        <td>FQ4TTD1X24</td>
                        <td>Emily Davis</td>
                        <td>Ibu Fitriani</td>
                        <td>Teacher</td>
                        <td>5/10/2024</td>
                        <td><span class="status-in-process">Dalam Proses</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- End tabel daftar pesanan -->
    </main><br>



    <footer class="py-8" style="border-top: 2px solid #bdbebf;">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-between items-center">
                <!-- Social media icons: will stack on small screens -->
                <div class="flex space-x-4 mb-4 md:mb-0 w-full md:w-auto">
                    <a href="#" class="text-gray-800"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-gray-800"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-gray-800"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-gray-800"><i class="fab fa-linkedin-in"></i></a>
                </div>

                <!-- Company, Services, and Support sections: will stack on small screens -->
                <div class="flex space-x-16 w-full md:w-auto">
                    <div class="mb-4 md:mb-0 w-full md:w-auto">
                        <h5 class="font-bold text-gray-800 mb-2">COMPANY</h5>
                        <ul class="space-y-1">
                            <li><a href="#" class="text-gray-800">About Us</a></li>
                            <li><a href="#" class="text-gray-800">Career</a></li>
                            <li><a href="#" class="text-gray-800">Press</a></li>
                            <li><a href="#" class="text-gray-800">Blog</a></li>
                        </ul>
                    </div>
                    <div class="mb-4 md:mb-0 w-full md:w-auto">
                        <h5 class="font-bold text-gray-800 mb-2">SERVICES</h5>
                        <ul class="space-y-1">
                            <li><a href="#" class="text-gray-800">Residential</a></li>
                            <li><a href="#" class="text-gray-800">Office Cleaning</a></li>
                            <li><a href="#" class="text-gray-800">Commercial Cleaning</a></li>
                        </ul>
                    </div>
                    <!-- Support section will move to the bottom on small screens -->
                    <div class="w-full md:w-auto">
                        <h5 class="font-bold text-gray-800 mb-2">SUPPORT</h5>
                        <ul class="space-y-1">
                            <li><a href="#" class="text-gray-800">Contact Us</a></li>
                            <li><a href="#" class="text-gray-800">FAQ's</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-8 text-left text-gray-500 text-sm">
                © FixQuick. All rights reserved. · <a href="#" class="text-gray-500">Terms of Service</a> · <a href="#"
                    class="text-gray-500">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <script>
        const tabs = document.querySelectorAll('.service-tab');
        const cards = document.querySelectorAll('.service-card');

        tabs.forEach(tab => {
            tab.addEventListener('click', function () {
                // Sembunyikan semua card
                cards.forEach(card => card.style.display = 'none');

                // Tampilkan card sesuai layanan yang diklik
                const serviceId = `card-${this.id}`;
                document.getElementById(serviceId).style.display = 'block';

                // Tambahkan kelas active pada tab yang dipilih
                tabs.forEach(tab => tab.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        // Toggle mobile menu visibility
        hamburger.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
    <script>
        function redirectToPesanan() {
            window.location.href = 'pesananwarga.html';
        }
    </script>
    <script>
        function confirmLogout() {
        // Menampilkan SweetAlert untuk konfirmasi
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari akun Anda!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#009688',
                cancelButtonColor: '#93c7c2',
                confirmButtonText: 'Iya, Keluar',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'php/logout.php';
                }
            });
        }
    </script>
    <script src="js/spinner.js"></script>
    <script src="js/tabelpesanan.js"></script>
    <script src="js/carilayanan.js"></script>
</body>

</html>