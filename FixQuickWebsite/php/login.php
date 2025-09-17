<?php
session_start();
// Include database connection
include('php/connection_db.php');


try {
    // Validasi input umum
    if (empty($_POST['role'])) {
        echo "<script>
            alert('Peran wajib dipilih.');
            window.location.href = '../login.php';
        </script>";
        exit;
    }

    $role = htmlspecialchars($_POST['role']);
    $redirects = [
        'resident' => '../../fquser/homepagewarga.php',
        'admin' => '../../fqperumahan/homepageperumahan.php',
        'provider' => '../../fqpelayanan/homepagejasa.php'
    ];

    if (!isset($redirects[$role])) {
        echo "<script>
            alert('Peran tidak valid.');
            window.location.href = '../login.php';
        </script>";
        exit;
    }

    // Validasi input spesifik berdasarkan role
    if ($role === 'resident') {
        if (empty($_POST['name']) || empty($_POST['phone'])) {
            echo "<script>
                alert('Nama dan No Telepon wajib diisi untuk Warga.');
                window.location.href = '../login.php';
            </script>";
            exit;
        }
        $name = htmlspecialchars($_POST['name']);
        $phone = htmlspecialchars($_POST['phone']);
    } elseif (empty($_POST['email']) || empty($_POST['password'])) {
        echo "<script>
            alert('Email dan kata sandi wajib diisi.');
            window.location.href = '../login.php';
        </script>";
        exit;
    }

    // Variabel umum
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? ''; // Jangan hash ulang kata sandi di sisi login

    // Query berdasarkan role
    $query = null;
    if ($role === 'resident') {
        $query = $conn->prepare("SELECT * FROM warga WHERE nama_warga=? AND no_telepon=? AND is_aktif='aktif'");
        $query->bind_param("ss", $name, $phone);
    } elseif ($role === 'admin') {
        $query = $conn->prepare("SELECT * FROM perumahan WHERE email=? AND is_aktif='aktif'");
        $query->bind_param("s", $email);
    } elseif ($role === 'provider') {
        $query = $conn->prepare("SELECT * FROM pelayanan_jasa WHERE email=? AND is_aktif='aktif'");
        $query->bind_param("s", $email);
    }

    $query->execute();
    $result = $query->get_result();

    // Proses hasil query
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($role !== 'resident' && password_verify($password, $user['kata_sandi'])) {
            echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <style>
                /* Menambahkan font DM Sans */
                @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&display=swap');
                .swal2-popup {
                    font-family: 'DM Sans', sans-serif !important;
                }
                </style>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Login Berhasil!',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '{$redirects[$role]}'; 
                        });
                    });
                </script>";
            exit;
        } elseif ($role === 'resident') {
            echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <style>
                /* Menambahkan font DM Sans */
                @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&display=swap');
                .swal2-popup {
                    font-family: 'DM Sans', sans-serif !important;
                }
                </style>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'success',
                            title: 'Login Berhasil!',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '{$redirects[$role]}'; 
                        });
                    });
                </script>";
            exit;
        } else {
            error_log("Kata sandi salah untuk email: $email.");
            echo "<script>
                alert('Kata sandi salah.');
                window.location.href = '../login.php';
            </script>";
            exit;
        }
    } else {
        if ($role === 'resident') {
            error_log("Tidak ada akun aktif dengan nama: $name dan no telepon: $phone.");
        } else {
            error_log("Tidak ada akun aktif dengan email: $email.");
        }
        echo "<script>
            alert('Data tidak ditemukan atau akun tidak aktif.');
            window.location.href = '../login.php';
        </script>";
        exit;
    }
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    echo "<script>
        alert('Terjadi kesalahan pada sistem.');
        window.location.href = '../login.php';
    </script>";
    exit;
} finally {
    if (isset($query)) {
        $query->close();
    }
    $conn->close();
}
?>
