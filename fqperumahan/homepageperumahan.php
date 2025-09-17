<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" href="assets/img/logo1.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FixQuick</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/table.css">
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
            <a href="profilperumahan.html" class="profile-link">
                <i class="fas fa-user-circle menu-icon desktop-only" id="profil_warga"></i>
                <span class="tooltip">Profile</span>
            </a>
            <!-- <i class="fas fa-user-circle menu-icon desktop-only"></i> -->
            <span class="profile-link">
                <i class="fas fa-cog menu-icon desktop-only" onclick="redirectToDashboard()"></i>
                <span class="tooltip">Settings</span>
            </span>
        </div>
        <button class="hamburger-button" id="hamburger">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu hidden" id="mobileMenu">
        <a href="#" class="menu-link mobile-only">Hubungi kami</a>
        <a href="profilperumahan.html" class="profile-button mobile-only">Profil</a>
        <button class="setting-button mobile-only" onclick="redirectToDashboard()">Pengaturan</button>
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
            <p class="services-description">Anda bisa memilih salah satu pelayanan jasa yang kami <br>sediakan sesuai
                dengan kebutuhan anda saat ini</p>
        </div>
        <button class="tambahdatalayanan" onclick="redirectToTambahLayanan()" style="margin-top: 10px;">
            <i class="fas fa-plus"></i> Tambah Layanan
        </button><br>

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
                    <button class="order-button" onclick="redirectToPesanan()">Detail</button>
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
                <img src="https://storage.googleapis.com/a1aa/image/MAlZl96qD8amPR47kLZCmsMvSKw6VCplkAV5ylbaQaGnPl7E.jpg" alt="AC repair" class="card-image">
                <div class="card-footer">
                    <p class="card-price mr-3">Rp 50.000/jam</p>
                    <button class="order-button" onclick="redirectToPesanan()">Detail</button>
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
                <img src="https://storage.googleapis.com/a1aa/image/MAlZl96qD8amPR47kLZCmsMvSKw6VCplkAV5ylbaQaGnPl7E.jpg" alt="Electrical repair" class="card-image">
                <div class="card-footer">
                    <p class="card-price mr-3">Rp 60.000/jam</p>
                    <button class="order-button" onclick="redirectToPesanan()">Detail</button>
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
                <img src="https://storage.googleapis.com/a1aa/image/MAlZl96qD8amPR47kLZCmsMvSKw6VCplkAV5ylbaQaGnPl7E.jpg" alt="Plumbing repair" class="card-image">
                <div class="card-footer">
                    <p class="card-price mr-3">Rp 45.000/jam</p>
                    <button class="order-button">Detail</button>
                </div>
            </div>
        </div>

        <!-- Data Warga  -->
        <!-- Tabel daftar pesanan -->
        <div class="services-intro">
            <h1 class="services-title">Data Warga Aktif</h1>
            <p class="services-description">Berikut ini Daftar Warga perumahan anda yang sedang aktif.
            </p>
        </div><br>
        <div class="table-container">
            <div class="control-container">
                <!-- <button class="add-button" onclick="openModalWarga()"><span>Tambah Warga</span></button> -->
                <div class="search-container">
                    <input type="text" id="searchInputWarga" placeholder="Cari berdasarkan nama..." onkeyup="searchTableWarga()">
                </div>
            </div>

            <div class="pagination-container">
                <label for="rowsPerPageWarga">Tampilkan</label>
                <select id="rowsPerPageWarga" onchange="updateTable()">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="15">15</option>
                    <option value="20">20</option>
                </select>
                <span>baris per halaman</span>
            </div>
            <!-- <input type="text" id="searchInput" placeholder="Cari data..." class="search-input" onkeyup="searchTable()"> -->

            <table class="striped-table" id="dataTableWarga">
                <thead class="judultabel">
                    <tr>
                        <th>ID</th>
                        <th>Nama Warga</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>FQW1</td>
                        <td>John Doe</td>
                        <td>Tiban</td>
                        <td>089476293</td>
                        <td><span class="status-aktif">Aktif</span></td>
                    </tr>
                    <tr>
                        <td>FQW2</td>
                        <td>Jane Smith</td>
                        <td>Tiban</td>
                        <td>086381938</td>
                        <td><span class="status-aktif">Aktif</span></td>
                    </tr>
                    <tr>
                        <td>FQW3</td>
                        <td>Michael Johnson</td>
                        <td>Tiban</td>
                        <td>0821278674</td>
                        <td><span class="status-aktif">Aktif</span></td>
                    </tr>
                    <tr>
                        <td>FQW4</td>
                        <td>Emily Davis</td>
                        <td>Tiban</td>
                        <td>083786593</td>
                        <td><span class="status-aktif">Aktif</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- End tabel daftar pesanan -->
    </main><br>

    <!-- Modal for adding a resident -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModalWarga()">&times;</span>
            <h2>Tambah Data Warga</h2>
            <form id="addResidentForm">
                <input type="text" id="name" placeholder="Nama Warga" required>
                <input type="text" id="serviceProvider" placeholder="Penyedia Layanan" required>
                <input type="text" id="serviceType" placeholder="Jenis Layanan" required>
                <input type="date" id="orderDate" required>
                <button type="button" onclick="addResident()">Simpan</button>
            </form>
        </div>
    </div>

    <!-- Modal for resident details -->
    <div id="detailModalWarga" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDetailModalWarga()">&times;</span>
            <h2>Data Detail Warga</h2>
            <p><strong>Nama Warga:</strong> <span id="detailName"></span></p>
            <p><strong>Penyedia Layanan:</strong> <span id="detailServiceProvider"></span></p>
            <p><strong>Jenis Layanan:</strong> <span id="detailServiceType"></span></p>
            <p><strong>Tanggal Pesan:</strong> <span id="detailOrderDate"></span></p>
        </div>
    </div>
    <!--End Data Warga -->

    <main class="main-content">
        <!-- Start Ajuan Layanan Jasa  -->
        <div class="services-intro">
            <h1 class="services-title">Pengajuan Layanan Jasa</h1>
            <p class="services-description">Berikut ini adalah daftar pengajuan layanan jasa dari penyedia yang ingin
                bekerja sama di perumahan Anda.</p>
        </div><br>
        <div class="table-container">
            <div class="control-container-layanan">
                <div class="search-container">
                    <input type="text" id="searchInputLayanan" placeholder="Cari berdasarkan nama penyedia jasa..."
                        onkeyup="searchTableLayanan()">
                </div>
            </div>

            <div class="pagination-container">
                <label for="rowsPerPageLayanan">Tampilkan</label>
                <select id="rowsPerPageLayanan" onchange="updateTable()">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="15">15</option>
                    <option value="20">20</option>
                </select>
                <span>baris per halaman</span>
            </div>

            <table class="striped-table" id="dataTableLayanan">
                <thead class="judultabel">
                    <tr>
                        <th>ID Pengajuan</th>
                        <th>Nama Penyedia Jasa</th>
                        <th>Kategori Layanan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>PLJ001</td>
                        <td>Andi Service Elektronik</td>
                        <td>Perbaikan AC</td>
                        <td>12/11/2024</td>
                        <td>
                            <img src="assets/icons/iconmenunggu.svg" alt="Icon Menunggu" style="width: 16px; vertical-align: middle;">
                            Menunggu
                        </td>
                        <td><button onclick="openDetailModalLayanan('Andi Service Elektronik', 'andi@example.com', '08123456789', '123456', 'Jl. Mawar No. 5', 'Perbaikan AC', '12/11/2024', 'Deskripsi layanan perbaikan AC', 'Menunggu')">Detail</button></td>
                    </tr>
                    <tr>
                        <td>PLJ002</td>
                        <td>Rahma Laundry</td>
                        <td>Jasa Laundry</td>
                        <td>10/11/2024</td>
                        <td>
                            <img src="assets/icons/iconsetuju.svg" alt="Icon Disetujui" style="width: 16px; vertical-align: middle;">
                            Disetujui
                        </td>
                        <td><button onclick="openDetailModalLayanan('Rahma Laundry', 'rahma@example.com', '08129876543', '654321', 'Jl. Melati No. 8', 'Jasa Laundry', '10/11/2024', 'Deskripsi layanan laundry', 'Disetujui')">Detail</button></td>
                    </tr>
                    <tr>
                        <td>PLJ003</td>
                        <td>Ahmad Tukang Ledeng</td>
                        <td>Perbaikan Pipa</td>
                        <td>8/11/2024</td>
                        <td>
                            <img src="assets/icons/icontolak.svg" alt="Icon Ditolak" style="width: 16px; vertical-align: middle;">
                            Ditolak
                        </td>
                        <td><button onclick="openDetailModalLayanan('Ahmad Tukang Ledeng', 'ahmad@example.com', '08135678901', '789012', 'Jl. Kenanga No. 3', 'Perbaikan Pipa', '8/11/2024', 'Deskripsi perbaikan pipa', 'Ditolak')">Detail</button></td>
                    </tr>
                    <tr>
                        <td>PLJ004</td>
                        <td>Budi Taman</td>
                        <td>Perawatan Taman</td>
                        <td>5/11/2024</td>
                        <td>
                            <img src="assets/icons/iconmenunggu.svg" alt="Icon Menunggu" style="width: 16px; vertical-align: middle;">
                            Menunggu
                        </td>
                        <td><button onclick="openDetailModalLayanan('Budi Taman', 'budi@example.com', '08134567890', '890123', 'Jl. Cempaka No. 7', 'Perawatan Taman', '5/11/2024', 'Deskripsi perawatan taman', 'Menunggu')">Detail</button></td>
                    </tr>
                </tbody>
            </table>            
        </div>
    </main><br>

    <!-- Modal untuk Detail Pengajuan Layanan Jasa -->
    <div id="detailModalLayanan" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDetailModalLayanan()">&times;</span>
            <h2>Detail Pengajuan Layanan Jasa</h2>
            <p><strong>Nama Penyedia:</strong> <span id="detailNamaPenyedia"></span></p>
            <p><strong>Email:</strong> <span id="detailEmailPenyedia"></span></p>
            <p><strong>Nomor Telepon:</strong> <span id="detailNohpPenyedia"></span></p>
            <p><strong>No Izin Usaha:</strong> <span id="detailNoIzinUsaha"></span></p>
            <p><strong>Alamat:</strong> <span id="detailAlamatPenyedia"></span></p>
            <p><strong>Kategori Layanan:</strong> <span id="detailKategoriPenyedia"></span></p>
            <p><strong>Tanggal Pengajuan:</strong> <span id="detailTanggalPenyedia"></span></p>
            <p><strong>Deskripsi:</strong> <span id="detailDeskripsiPenyedia"></span></p>
            <p><strong>Status:</strong> <span id="detailStatusPenyedia"></span></p>
            <!-- Tombol Setuju dan Tolak -->
            <div class="modal-actions">
                <button id="approveButton" onclick="approveService()">Setuju</button>
                <button id="rejectButton" onclick="rejectService()">Tolak</button>
            </div>
        </div>
    </div>
    <!-- End Pengajuan layanan Jasa -->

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
        function updateTable(tableId, rowsPerPageId) {
            const rowsPerPage = parseInt(document.getElementById(rowsPerPageId).value, 10);
            const table = document.getElementById(tableId);
            const tr = table.getElementsByTagName("tr");
            let count = 0;

            for (let i = 1; i < tr.length; i++) {
                if (count < rowsPerPage) {
                    tr[i].style.display = "";
                    count++;
                } else {
                    tr[i].style.display = "none";
                }
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            updateTable("dataTableWarga", "rowsPerPageWarga"); // Initial load for Warga table
            updateTable("dataTableLayanan", "rowsPerPageLayanan"); // Initial load for Layanan table

            // Add event listeners for rows per page changes
            document.getElementById("rowsPerPageWarga").addEventListener("change", () => {
                updateTable("dataTableWarga", "rowsPerPageWarga");
            });

            document.getElementById("rowsPerPageLayanan").addEventListener("change", () => {
                updateTable("dataTableLayanan", "rowsPerPageLayanan");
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
    <script>
        function redirectToDashboard() {
            window.location.href = '../fqadminperumahan/index.html';
        }
    </script>
    <script>
        function redirectToTambahLayanan() {
            window.location.href = '../fqadminperumahan/index.html';
        }
    </script>
    <script src="js/spinner.js"></script>
    <script src="js/tabelpesanan.js"></script>
</body>

</html>