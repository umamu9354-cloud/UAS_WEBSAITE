// Update real-time clock
function updateTime() {
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };
    document.getElementById('currentTime').textContent = now.toLocaleDateString('id-ID', options);
}

setInterval(updateTime, 1000);
updateTime();

// Search functionality
const searchInput = document.getElementById('searchInput');
if (searchInput) {
    let searchTimeout;
    searchInput.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            applyFilter();
        }, 500);
    });
}

// Apply filters
function applyFilter() {
    const search = document.getElementById('searchInput').value;
    const kelas = document.getElementById('kelasFilter').value;
    const gender = document.getElementById('genderFilter').value;
    
    let url = '?';
    if (search) url += 'search=' + encodeURIComponent(search) + '&';
    if (kelas) url += 'kelas=' + encodeURIComponent(kelas) + '&';
    if (gender) url += 'gender=' + encodeURIComponent(gender) + '&';
    
    window.location.href = url;
}

// Reset filters
function resetFilter() {
    window.location.href = 'index.php';
}

// Export to Excel (simple version)
function exportData() {
    alert('📊 Fitur export Excel akan segera hadir!\n\nUntuk sementara, Anda bisa copy data dari tabel dan paste ke Excel.');
}

// Open modal
function openModal(action) {
    document.getElementById('formModal').style.display = 'block';
    document.getElementById('santriForm').reset();
    
    if (action === 'add') {
        document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Tambah Santri Baru';
        document.getElementById('formAction').value = 'add';
        document.getElementById('santriId').value = '';
    }
}

// Close modal
function closeModal() {
    document.getElementById('formModal').style.display = 'none';
}

// Close card modal
function closeCardModal() {
    document.getElementById('cardModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const formModal = document.getElementById('formModal');
    const cardModal = document.getElementById('cardModal');
    
    if (event.target == formModal) {
        closeModal();
    }
    if (event.target == cardModal) {
        closeCardModal();
    }
}

// Show notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add notification styles
const style = document.createElement('style');
style.textContent = `
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        z-index: 9999;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        transform: translateX(400px);
        transition: transform 0.3s ease;
        font-size: 14px;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }
    
    .notification-error {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }
    
    .notification i {
        font-size: 20px;
    }
`;
document.head.appendChild(style);

// Submit form
const santriForm = document.getElementById('santriForm');
if (santriForm) {
    santriForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Validasi
        const nis = document.getElementById('nis').value.trim();
        const nama = document.getElementById('nama_lengkap').value.trim();
        const jk = document.getElementById('jenis_kelamin').value;
        const agama = document.getElementById('agama').value.trim();
        const kelas = document.getElementById('kelas').value.trim();
        const alamat = document.getElementById('alamat').value.trim();
        const wali = document.getElementById('nama_wali').value.trim();
        const telp = document.getElementById('no_telp').value.trim();
        
        if (!nis || !nama || !jk || !agama || !kelas || !alamat || !wali || !telp) {
            showNotification('⚠️ Semua field wajib diisi!', 'error');
            return;
        }
        
        if (!/^[0-9]+$/.test(telp)) {
            showNotification('⚠️ Nomor telepon hanya boleh berisi angka!', 'error');
            return;
        }
        
        if (telp.length < 10 || telp.length > 15) {
            showNotification('⚠️ Nomor telepon harus 10-15 digit!', 'error');
            return;
        }
        
        const formData = new FormData(this);
        
        try {
            const response = await fetch('process.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('✅ ' + result.message, 'success');
                closeModal();
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification('❌ ' + result.message, 'error');
            }
        } catch (error) {
            showNotification('❌ Terjadi kesalahan: ' + error.message, 'error');
        }
    });
}

// Edit santri
async function editSantri(id) {
    try {
        const response = await fetch(`get_santri.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const santri = data.data;
            
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Data Santri';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('santriId').value = santri.id;
            document.getElementById('nis').value = santri.nis;
            document.getElementById('nama_lengkap').value = santri.nama_lengkap;
            document.getElementById('jenis_kelamin').value = santri.jenis_kelamin;
            document.getElementById('agama').value = santri.agama;
            document.getElementById('kelas').value = santri.kelas;
            document.getElementById('alamat').value = santri.alamat;
            document.getElementById('nama_wali').value = santri.nama_wali;
            document.getElementById('no_telp').value = santri.no_telp;
            
            document.getElementById('formModal').style.display = 'block';
        } else {
            showNotification('❌ ' + data.message, 'error');
        }
    } catch (error) {
        showNotification('❌ Terjadi kesalahan: ' + error.message, 'error');
    }
}

// Delete santri
async function deleteSantri(id, nama) {
    if (confirm(`🗑️ Hapus data ${nama}?\n\nData yang dihapus tidak dapat dikembalikan!`)) {
        try {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            
            const response = await fetch('process.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('✅ ' + result.message, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                showNotification('❌ ' + result.message, 'error');
            }
        } catch (error) {
            showNotification('❌ Terjadi kesalahan: ' + error.message, 'error');
        }
    }
}

// View card
async function viewCard(id) {
    try {
        const response = await fetch(`get_santri.php?id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const santri = data.data;
            const avatarImage = santri.jenis_kelamin === 'Laki-laki' 
                ? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'
                : 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png';
            
            const cardHTML = `
                <div class="student-card">
                    <div class="card-header">
                        <h2>🎓 KARTU SANTRI</h2>
                        <p>Pondok Pesantren Modern</p>
                    </div>
                    
                    <div class="card-photo">
                        <img src="${avatarImage}" alt="Foto ${santri.nama_lengkap}">
                    </div>
                    
                    <div class="card-info">
                        <div class="info-row">
                            <span class="info-label">📋 NIS:</span>
                            <span class="info-value">${santri.nis}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">👤 Nama:</span>
                            <span class="info-value">${santri.nama_lengkap}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">⚧ Jenis Kelamin:</span>
                            <span class="info-value">${santri.jenis_kelamin}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">🕌 Agama:</span>
                            <span class="info-value">${santri.agama}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">🏫 Kelas:</span>
                            <span class="info-value">${santri.kelas}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">📍 Alamat:</span>
                            <span class="info-value">${santri.alamat}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">👨‍👩 Wali:</span>
                            <span class="info-value">${santri.nama_wali}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">📞 Telepon:</span>
                            <span class="info-value">${santri.no_telp}</span>
                        </div>
                    </div>
                    
                    <div style="text-align: center; margin-top: 20px; padding-top: 15px; border-top: 2px solid rgba(255,255,255,0.3); font-size: 12px; opacity: 0.9;">
                        Kartu ini adalah identitas resmi santri
                    </div>
                </div>
            `;
            
            document.getElementById('cardContent').innerHTML = cardHTML;
            document.getElementById('cardModal').style.display = 'block';
        } else {
            showNotification('❌ ' + data.message, 'error');
        }
    } catch (error) {
        showNotification('❌ Terjadi kesalahan: ' + error.message, 'error');
    }
}

// Print card
function printCard() {
    window.print();
}

// Add table row animation on load
window.addEventListener('load', () => {
    const rows = document.querySelectorAll('.table-row');
    rows.forEach((row, index) => {
        row.style.animation = `fadeInUp 0.5s ease ${index * 0.05}s both`;
    });
});