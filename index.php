<?php
// Cek autentikasi
require_once 'auth_check.php';
require_once 'config.php';

// Get statistics
$total_santri = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM santri"));
$total_laki = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM santri WHERE jenis_kelamin = 'Laki-laki'"));
$total_perempuan = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM santri WHERE jenis_kelamin = 'Perempuan'"));

// Get filter
$kelas_filter = isset($_GET['kelas']) ? mysqli_real_escape_string($conn, $_GET['kelas']) : '';
$gender_filter = isset($_GET['gender']) ? mysqli_real_escape_string($conn, $_GET['gender']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build query
$query = "SELECT * FROM santri WHERE 1=1";

if ($search) {
    $query .= " AND (nis LIKE '%$search%' OR nama_lengkap LIKE '%$search%' OR kelas LIKE '%$search%')";
}
if ($kelas_filter) {
    $query .= " AND kelas = '$kelas_filter'";
}
if ($gender_filter) {
    $query .= " AND jenis_kelamin = '$gender_filter'";
}

$query .= " ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Get unique classes
$kelas_result = mysqli_query($conn, "SELECT DISTINCT kelas FROM santri ORDER BY kelas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Santri - Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-mosque"></i>
                </div>
                <div class="logo-text">
                    <h1>Pondok Pesantren Darul Umam</h1>
                    <p>Sistem Manajemen Data Santri</p>
                </div>
            </div>
            <div class="header-right">
                <div class="header-time" id="currentTime"></div>
                <div class="user-menu">
                    <button class="user-btn" onclick="toggleUserMenu()">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="dropdown-header">
                            <i class="fas fa-user-circle"></i>
                            <div>
                                <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                                <small>Administrator</small>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-user-cog"></i>
                            <span>Profil Saya</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Pengaturan</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" class="dropdown-item logout-item" onclick="return confirm('Yakin ingin keluar dari sistem?')">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <!-- Statistics Section -->
        <div class="stats-section">
            <div class="stat-card purple">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h2><?php echo $total_santri; ?></h2>
                    <p>Total Santri</p>
                    <div class="stat-trend">
                        <i class="fas fa-arrow-up"></i> Aktif
                    </div>
                </div>
            </div>

            <div class="stat-card blue">
                <div class="stat-icon">
                    <i class="fas fa-mars"></i>
                </div>
                <div class="stat-info">
                    <h2><?php echo $total_laki; ?></h2>
                    <p>Santri Putra</p>
                    <div class="stat-trend">
                        <i class="fas fa-male"></i> Laki-laki
                    </div>
                </div>
            </div>

            <div class="stat-card pink">
                <div class="stat-icon">
                    <i class="fas fa-venus"></i>
                </div>
                <div class="stat-info">
                    <h2><?php echo $total_perempuan; ?></h2>
                    <p>Santri Putri</p>
                    <div class="stat-trend">
                        <i class="fas fa-female"></i> Perempuan
                    </div>
                </div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-info">
                    <h2><?php echo mysqli_num_rows($kelas_result); ?></h2>
                    <p>Total Kelas</p>
                    <div class="stat-trend">
                        <i class="fas fa-chalkboard"></i> Aktif
                    </div>
                </div>
            </div>
        </div>

        <!-- Control Panel -->
        <div class="control-panel">
            <div class="panel-left">
                <button class="btn-action btn-add" onclick="openModal('add')">
                    <i class="fas fa-user-plus"></i>
                    <span>Tambah Santri</span>
                </button>
                
                <button class="btn-action btn-export" onclick="exportData()">
                    <i class="fas fa-file-excel"></i>
                    <span>Export Excel</span>
                </button>
            </div>

            <div class="panel-right">
                <div class="filter-group">
                    <div class="filter-item">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari santri..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div class="filter-item">
                        <i class="fas fa-chalkboard"></i>
                        <select id="kelasFilter" onchange="applyFilter()">
                            <option value="">Semua Kelas</option>
                            <?php
                            mysqli_data_seek($kelas_result, 0);
                            while($k = mysqli_fetch_assoc($kelas_result)) {
                                $selected = ($kelas_filter == $k['kelas']) ? 'selected' : '';
                                echo "<option value='{$k['kelas']}' $selected>{$k['kelas']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="filter-item">
                        <i class="fas fa-venus-mars"></i>
                        <select id="genderFilter" onchange="applyFilter()">
                            <option value="">Semua Gender</option>
                            <option value="Laki-laki" <?php echo $gender_filter == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="Perempuan" <?php echo $gender_filter == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>

                    <button class="btn-reset" onclick="resetFilter()">
                        <i class="fas fa-redo"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="data-table-container">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Foto</th>
                            <th>Nama Lengkap</th>
                            <th>JK</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                            <th>Wali</th>
                            <th>No. HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                $avatar = $row['jenis_kelamin'] == 'Laki-laki' 
                                    ? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'
                                    : 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png';
                                ?>
                                <tr class="table-row">
                                    <td><?php echo $no++; ?></td>
                                    <td><span class="badge badge-nis"><?php echo $row['nis']; ?></span></td>
                                    <td>
                                        <img src="<?php echo $avatar; ?>" alt="Avatar" class="avatar-img">
                                    </td>
                                    <td><strong><?php echo $row['nama_lengkap']; ?></strong></td>
                                    <td>
                                        <?php if($row['jenis_kelamin'] == 'Laki-laki'): ?>
                                            <span class="badge badge-male"><i class="fas fa-male"></i> L</span>
                                        <?php else: ?>
                                            <span class="badge badge-female"><i class="fas fa-female"></i> P</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge badge-kelas"><?php echo $row['kelas']; ?></span></td>
                                    <td><?php echo substr($row['alamat'], 0, 30) . '...'; ?></td>
                                    <td><?php echo $row['nama_wali']; ?></td>
                                    <td><i class="fas fa-phone-alt"></i> <?php echo $row['no_telp']; ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn-icon btn-view" onclick="viewCard(<?php echo $row['id']; ?>)" title="Lihat Kartu">
                                                <i class="fas fa-id-card"></i>
                                            </button>
                                            <button class="btn-icon btn-edit" onclick="editSantri(<?php echo $row['id']; ?>)" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-delete" onclick="deleteSantri(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nama_lengkap']); ?>')" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="10" class="no-data">
                                    <i class="fas fa-inbox"></i>
                                    <p>Tidak ada data santri</p>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Form -->
    <div id="formModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle"><i class="fas fa-user-plus"></i> Tambah Santri Baru</h2>
                <button class="btn-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="santriForm">
                <input type="hidden" id="santriId" name="id">
                <input type="hidden" id="formAction" name="action" value="add">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-id-badge"></i> NIS <span style="color: red;">*</span></label>
                        <input type="text" id="nis" name="nis" placeholder="Contoh: 20240001" required>
                        <small style="color: #6b7280; font-size: 11px;">Nomor Induk Santri harus unik</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-chalkboard"></i> Kelas <span style="color: red;">*</span></label>
                        <input type="text" id="kelas" name="kelas" placeholder="Contoh: X-A, XI-B" required>
                        <small style="color: #6b7280; font-size: 11px;">Kelas santri saat ini</small>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap <span style="color: red;">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Nama lengkap santri" required>
                    <small style="color: #6b7280; font-size: 11px;">Nama lengkap sesuai dokumen resmi</small>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-venus-mars"></i> Jenis Kelamin <span style="color: red;">*</span></label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-mosque"></i> Agama <span style="color: red;">*</span></label>
                        <input type="text" id="agama" name="agama" value="Islam" required>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Alamat Lengkap <span style="color: red;">*</span></label>
                    <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap santri dengan RT/RW dan Kelurahan" required></textarea>
                    <small style="color: #6b7280; font-size: 11px;">Alamat tempat tinggal santri</small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-user-tie"></i> Nama Wali <span style="color: red;">*</span></label>
                    <input type="text" id="nama_wali" name="nama_wali" placeholder='Harus diawali "Bapak" atau "Ibu". Contoh: Bapak Ahmad' required>
                    <small style="color: #059669; font-size: 11px; font-weight: 600;">
                        <i class="fas fa-info-circle"></i> Wajib diawali dengan "Bapak" atau "Ibu"
                    </small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-phone"></i> No. Telepon Wali <span style="color: red;">*</span></label>
                    <input type="text" id="no_telp" name="no_telp" pattern="[0-9]+" placeholder="08xxxxxxxxxx" required>
                    <small style="color: #6b7280; font-size: 11px;">Nomor telepon yang dapat dihubungi (10-15 digit)</small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kartu -->
    <div id="cardModal" class="modal">
        <div class="modal-content modal-card">
            <button class="btn-close" onclick="closeCardModal()">
                <i class="fas fa-times"></i>
            </button>
            <div id="cardContent"></div>
            <div class="card-footer-btns">
                <button class="btn-primary" onclick="printCard()">
                    <i class="fas fa-print"></i> Cetak Kartu
                </button>
                <button class="btn-secondary" onclick="closeCardModal()">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Toggle user menu
        function toggleUserMenu() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(event) {
            if (!event.target.matches('.user-btn') && !event.target.closest('.user-btn')) {
                const dropdowns = document.getElementsByClassName('user-dropdown');
                for (let i = 0; i < dropdowns.length; i++) {
                    dropdowns[i].classList.remove('show');
                }
            }
        });
    </script>
</body>
</html>