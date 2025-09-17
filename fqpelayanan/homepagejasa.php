<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/img/logo1.png">
    <title>FixQuick</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/table.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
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
            <a href="profiljasa.html" class="profile-link">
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
        <a href="profiljasa.html" class="profile-button mobile-only">Profil</a>
        <button class="setting-button mobile-only">Pengaturan</button>
        <button class="logout-button mobile-only" onclick="redirectToWebsite()">Keluar</button>
    </div>

    <main class="main-content">
        <div class="hero">
            <p class="hero-text">Pelayanan yang ramah dan handal</p>
            <h1 class="hero-title">Pelayanan</h1>
            <div class="hero-services">
                <div class="service-category">jasa</div>
                <h1 class="service-title">profesional</h1>
            </div>
            <p class="hero-description">Saat anda melakukan sesuatu yang penting atau sedang tidak bisa menangani masalah sendiri, kami akan sedia membantu segala sesuatu yang tidak bisa anda selesaikan</p>
        </div><br>

         <!-- Tabel daftar pesanan -->
         <div class="services-intro">
            <h1 class="services-title">Data Perumahan Terdaftar</h1>
            <p class="services-description">Berikut ini daftar perumahan yang terdaftar pada FixQuick. <br> Anda bisa mengajukan layanan jasa dengan klik detail kemudian ajukan pelayanan</p>
        </div><br>
        <div class="table-container">
            <div class="search-container">
                <input type="text" id="searchInput" placeholder="Cari Perumahan..." onkeyup="searchTable()">
            </div>
            <div class="pagination-container">
                <label for="rowsPerPagePerumahan">Tampilkan</label>
                <select id="rowsPerPagePerumahan" onchange="updateTable()">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="15">15</option>
                    <option value="20">20</option>
                </select>
                <span>baris per halaman</span>
            </div>
            <!-- <input type="text" id="searchInput" placeholder="Cari data..." class="search-input" onkeyup="searchTable()"> -->
            <table class="striped-table" id="dataTablePerumahan">
                <thead class="judultabel">
                    <tr>
                        <th>Nama Perumahan</th>
                        <th>Kecamatan</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pusopkar</td>
                        <td>Batu Aji</td>
                        <td>Puskopkar@gmail.com</td>
                        <td><button type="button" class="btn btn-info" onclick="showModal('Pusopkar', 'Batu Aji', 'Puskopkar@gmail.com')">Detail</button></td>
                    </tr>
                    <tr>
                        <td>Taman Indah</td>
                        <td>Ciledug</td>
                        <td>0812-3456-7890</td>
                        <td><button type="button" class="btn btn-info" onclick="showModal('Taman Indah', 'Ciledug', '0812-3456-7890')">Detail</button></td>
                    </tr>
                    <tr>
                        <td>Griya Asri</td>
                        <td>Serpong Utara</td>
                        <td>0812-1234-5678</td>
                        <td><button type="button" class="btn btn-info" onclick="showModal('Griya Asri', 'Serpong Utara', '0812-1234-5678')">Detail</button></td>
                    </tr>
                    <tr>
                        <td>Merapi Subur</td>
                        <td>Sagulung</td>
                        <td>MerBur@gmail.com</td>
                        <td><button type="button" class="btn btn-info" onclick="showModal('Merapi Subur', 'Sagulung', 'MerBur@gmail.com')">Detail</button></td>
                    </tr>
                </tbody>
            </table>          
        </div>        
        <!-- End tabel daftar pesanan -->
    </main><br>

       <!-- Struktur Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <div class="modal-header">Detail Perumahan</div>
            <div class="modal-body">
                <!-- Foto di bagian atas -->
                <img id="modalFoto" src="" alt="Foto Perumahan" class="modal-foto">
                
                <!-- Deskripsi di bawah foto -->
                <div class="modal-detail">
                    <p><strong>Nama Perumahan:</strong> <span id="modalNama"></span></p>
                    <p><strong>Kecamatan:</strong> <span id="modalKecamatan"></span></p>
                    <p><strong>Kontak:</strong> <span id="modalKontak"></span></p>
                    <p><strong>Maps:</strong> <span> link maps perumahan</span></p>
                    <p><strong>Deskripsi:</strong> Perumahan nyaman dengan fasilitas lengkap.</p>
                    <button id="ajukanPelayananBtn" onclick="redirectToServicePage()" class="ajukan-pelayanan-btn">Ajukan Pelayanan</button>
                </div>
            </div>
        </div>
    </div>

    <main class="main-content">
        <!-- Start Ajuan Layanan Jasa  -->
        <div class="services-intro">
            <h1 class="services-title">Status Pengajuan Layanan Jasa</h1>
            <p class="services-description">Lihat status pengajuan Anda disini.</p>
        </div><br>
        <div class="table-container">
            <div class="control-container">
                <div class="search-container">
                    <input type="text" id="searchInputPengajuan" placeholder="Masukkan ID pengajuan jasa Anda..." onkeyup="searchTablePengajuan()">
                </div>
            </div>

            <div class="pagination-container">
                <label for="rowsPerPagePengajuan">Tampilkan</label>
                <select id="rowsPerPagePengajuan" onchange="updateTable()">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="15">15</option>
                    <option value="20">20</option>
                </select>
                <span>baris per halaman</span>
            </div>

            <table class="striped-table" id="dataTablePengajuan">
                <thead class="judultabel">
                    <tr>
                        <th>ID Pengajuan</th>
                        <th>Nama Penyedia Jasa</th>
                        <th>Kategori Layanan</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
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
                    </tr>
                </tbody>
            </table>            
        </div>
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
                © FixQuick. All rights reserved. · <a href="#" class="text-gray-500">Terms of Service</a> · <a href="#" class="text-gray-500">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <script>
        // Fungsi untuk menampilkan modal dengan informasi spesifik
        function showModal(nama, kecamatan, kontak, fotoUrl) {
            document.getElementById("modalNama").innerText = nama;
            document.getElementById("modalKecamatan").innerText = kecamatan;
            document.getElementById("modalKontak").innerText = kontak;
            document.getElementById("modalFoto").src = "assets/img/contohrumah.jpg";
            document.getElementById("myModal").style.display = "block";
        }
            
        // Fungsi untuk menutup modal
        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }
    
        // Menutup modal saat pengguna mengklik di luar konten modal
        window.onclick = function(event) {
            var modal = document.getElementById("myModal");
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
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
            updateTable("dataTablePerumahan", "rowsPerPagePerumahan"); // Initial load for Perumahan table
            updateTable("dataTablePengajuan", "rowsPerPagePengajuan"); // Initial load for Pengajuan table

            // Add event listeners for rows per page changes
            document.getElementById("rowsPerPagePerumahan").addEventListener("change", () => {
                updateTable("dataTablePerumahan", "rowsPerPagePerumahan");
            });

            document.getElementById("rowsPerPagePengajuan").addEventListener("change", () => {
                updateTable("dataTablePengajuan", "rowsPerPagePengajuan");
            });
        });
    </script>
    <script>
        function redirectToServicePage() {
            window.location.href = "ajukanpelayanan.html";
        }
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
    <script src="js/tabelpelayanan.js"></script>
</body>
</html>
