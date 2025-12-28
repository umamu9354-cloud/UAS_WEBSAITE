<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'add':
            addSantri();
            break;
        case 'edit':
            editSantri();
            break;
        case 'delete':
            deleteSantri();
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
    }
}

function addSantri() {
    global $conn;
    
    // Validasi semua field tidak boleh kosong
    $required_fields = ['nis', 'nama_lengkap', 'alamat', 'jenis_kelamin', 'agama', 'kelas', 'nama_wali', 'no_telp'];
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi!']);
            return;
        }
    }
    
    $nis = mysqli_real_escape_string($conn, trim($_POST['nis']));
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $jenis_kelamin = mysqli_real_escape_string($conn, trim($_POST['jenis_kelamin']));
    $agama = mysqli_real_escape_string($conn, trim($_POST['agama']));
    $kelas = mysqli_real_escape_string($conn, trim($_POST['kelas']));
    $nama_wali = mysqli_real_escape_string($conn, trim($_POST['nama_wali']));
    $no_telp = mysqli_real_escape_string($conn, trim($_POST['no_telp']));
    
    // Validasi nama wali harus ada awalan Bapak/Ibu
    if (!preg_match('/^(Bapak|Ibu)\s+/i', $nama_wali)) {
        echo json_encode(['success' => false, 'message' => 'Nama wali harus diawali dengan "Bapak" atau "Ibu". Contoh: Bapak Ahmad atau Ibu Siti']);
        return;
    }
    
    // Validasi panjang nama minimal
    if (strlen($nama_lengkap) < 3) {
        echo json_encode(['success' => false, 'message' => 'Nama lengkap minimal 3 karakter']);
        return;
    }
    
    // Validasi nomor telepon
    if (!preg_match('/^[0-9]+$/', $no_telp)) {
        echo json_encode(['success' => false, 'message' => 'Nomor telepon hanya boleh berisi angka']);
        return;
    }
    
    if (strlen($no_telp) < 10 || strlen($no_telp) > 15) {
        echo json_encode(['success' => false, 'message' => 'Nomor telepon harus antara 10-15 digit']);
        return;
    }
    
    // Check if NIS already exists
    $check = mysqli_query($conn, "SELECT id, nama_lengkap FROM santri WHERE nis = '$nis'");
    if (mysqli_num_rows($check) > 0) {
        $existing = mysqli_fetch_assoc($check);
        echo json_encode([
            'success' => false, 
            'message' => 'NIS "' . $nis . '" sudah terdaftar atas nama ' . $existing['nama_lengkap'] . '! Gunakan NIS yang berbeda.'
        ]);
        return;
    }
    
    // Check if nama lengkap already exists (case insensitive)
    $check_nama = mysqli_query($conn, "SELECT id, nis FROM santri WHERE LOWER(nama_lengkap) = LOWER('$nama_lengkap')");
    if (mysqli_num_rows($check_nama) > 0) {
        $existing = mysqli_fetch_assoc($check_nama);
        echo json_encode([
            'success' => false, 
            'message' => 'Nama "' . $nama_lengkap . '" sudah terdaftar dengan NIS ' . $existing['nis'] . '! Pastikan nama berbeda atau cek kembali data santri.'
        ]);
        return;
    }
    
    // Check if no telepon already exists
    $check_telp = mysqli_query($conn, "SELECT id, nama_lengkap FROM santri WHERE no_telp = '$no_telp'");
    if (mysqli_num_rows($check_telp) > 0) {
        $existing = mysqli_fetch_assoc($check_telp);
        echo json_encode([
            'success' => false, 
            'message' => 'Nomor telepon "' . $no_telp . '" sudah terdaftar atas nama ' . $existing['nama_lengkap'] . '!'
        ]);
        return;
    }
    
    // Check if combination of nama_lengkap and kelas exists (kemungkinan data duplikat)
    $check_combo = mysqli_query($conn, "SELECT id FROM santri WHERE LOWER(nama_lengkap) = LOWER('$nama_lengkap') AND kelas = '$kelas'");
    if (mysqli_num_rows($check_combo) > 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Santri dengan nama "' . $nama_lengkap . '" di kelas "' . $kelas . '" sudah terdaftar! Data kemungkinan duplikat.'
        ]);
        return;
    }
    
    $query = "INSERT INTO santri (nis, nama_lengkap, alamat, jenis_kelamin, agama, kelas, nama_wali, no_telp) 
              VALUES ('$nis', '$nama_lengkap', '$alamat', '$jenis_kelamin', '$agama', '$kelas', '$nama_wali', '$no_telp')";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Data santri "' . $nama_lengkap . '" berhasil ditambahkan!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan data: ' . mysqli_error($conn)]);
    }
}

function editSantri() {
    global $conn;
    
    // Validasi semua field tidak boleh kosong
    $required_fields = ['id', 'nis', 'nama_lengkap', 'alamat', 'jenis_kelamin', 'agama', 'kelas', 'nama_wali', 'no_telp'];
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
            echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi!']);
            return;
        }
    }
    
    $id = mysqli_real_escape_string($conn, trim($_POST['id']));
    $nis = mysqli_real_escape_string($conn, trim($_POST['nis']));
    $nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $alamat = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $jenis_kelamin = mysqli_real_escape_string($conn, trim($_POST['jenis_kelamin']));
    $agama = mysqli_real_escape_string($conn, trim($_POST['agama']));
    $kelas = mysqli_real_escape_string($conn, trim($_POST['kelas']));
    $nama_wali = mysqli_real_escape_string($conn, trim($_POST['nama_wali']));
    $no_telp = mysqli_real_escape_string($conn, trim($_POST['no_telp']));
    
    // Validasi nama wali harus ada awalan Bapak/Ibu
    if (!preg_match('/^(Bapak|Ibu)\s+/i', $nama_wali)) {
        echo json_encode(['success' => false, 'message' => 'Nama wali harus diawali dengan "Bapak" atau "Ibu". Contoh: Bapak Ahmad atau Ibu Siti']);
        return;
    }
    
    // Validasi panjang nama minimal
    if (strlen($nama_lengkap) < 3) {
        echo json_encode(['success' => false, 'message' => 'Nama lengkap minimal 3 karakter']);
        return;
    }
    
    // Validasi nomor telepon
    if (!preg_match('/^[0-9]+$/', $no_telp)) {
        echo json_encode(['success' => false, 'message' => 'Nomor telepon hanya boleh berisi angka']);
        return;
    }
    
    if (strlen($no_telp) < 10 || strlen($no_telp) > 15) {
        echo json_encode(['success' => false, 'message' => 'Nomor telepon harus antara 10-15 digit']);
        return;
    }
    
    // Check if NIS already exists for other records
    $check = mysqli_query($conn, "SELECT id, nama_lengkap FROM santri WHERE nis = '$nis' AND id != '$id'");
    if (mysqli_num_rows($check) > 0) {
        $existing = mysqli_fetch_assoc($check);
        echo json_encode([
            'success' => false, 
            'message' => 'NIS "' . $nis . '" sudah digunakan oleh santri lain (' . $existing['nama_lengkap'] . ')!'
        ]);
        return;
    }
    
    // Check if nama lengkap already exists for other records
    $check_nama = mysqli_query($conn, "SELECT id, nis FROM santri WHERE LOWER(nama_lengkap) = LOWER('$nama_lengkap') AND id != '$id'");
    if (mysqli_num_rows($check_nama) > 0) {
        $existing = mysqli_fetch_assoc($check_nama);
        echo json_encode([
            'success' => false, 
            'message' => 'Nama "' . $nama_lengkap . '" sudah digunakan oleh santri lain dengan NIS ' . $existing['nis'] . '!'
        ]);
        return;
    }
    
    // Check if no telepon already exists for other records
    $check_telp = mysqli_query($conn, "SELECT id, nama_lengkap FROM santri WHERE no_telp = '$no_telp' AND id != '$id'");
    if (mysqli_num_rows($check_telp) > 0) {
        $existing = mysqli_fetch_assoc($check_telp);
        echo json_encode([
            'success' => false, 
            'message' => 'Nomor telepon "' . $no_telp . '" sudah digunakan oleh ' . $existing['nama_lengkap'] . '!'
        ]);
        return;
    }
    
    // Check if combination exists for other records
    $check_combo = mysqli_query($conn, "SELECT id FROM santri WHERE LOWER(nama_lengkap) = LOWER('$nama_lengkap') AND kelas = '$kelas' AND id != '$id'");
    if (mysqli_num_rows($check_combo) > 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Santri dengan nama "' . $nama_lengkap . '" di kelas "' . $kelas . '" sudah terdaftar!'
        ]);
        return;
    }
    
    $query = "UPDATE santri SET 
              nis = '$nis',
              nama_lengkap = '$nama_lengkap',
              alamat = '$alamat',
              jenis_kelamin = '$jenis_kelamin',
              agama = '$agama',
              kelas = '$kelas',
              nama_wali = '$nama_wali',
              no_telp = '$no_telp'
              WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true, 'message' => 'Data santri "' . $nama_lengkap . '" berhasil diperbarui!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data: ' . mysqli_error($conn)]);
    }
}

function deleteSantri() {
    global $conn;
    
    if (!isset($_POST['id']) || trim($_POST['id']) === '') {
        echo json_encode(['success' => false, 'message' => 'ID santri tidak valid']);
        return;
    }
    
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    
    // Get santri name before delete
    $get_name = mysqli_query($conn, "SELECT nama_lengkap FROM santri WHERE id = '$id'");
    if (mysqli_num_rows($get_name) > 0) {
        $santri = mysqli_fetch_assoc($get_name);
        $nama = $santri['nama_lengkap'];
        
        $query = "DELETE FROM santri WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            echo json_encode(['success' => true, 'message' => 'Data santri "' . $nama . '" berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus data: ' . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Data santri tidak ditemukan']);
    }
}
?>