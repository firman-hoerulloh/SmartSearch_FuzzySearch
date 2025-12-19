<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Belum Tersedia - Smart Search</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .dummy-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
        }
        .dummy-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            color: white;
            padding: 30px;
        }
        .dummy-content {
            padding: 30px;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .placeholder-item {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .placeholder-item:hover {
            background: #e9ecef;
            border-color: #adb5bd;
        }
        .btn-back {
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="dummy-card">
            <!-- Header -->
            <div class="dummy-header text-center">
                <div class="display-1 mb-3">🔍</div>
                <h1 id="pageTitle" class="h2 mb-2">Data Belum Tersedia</h1>
                <p class="mb-0 opacity-75">Ini hanya halaman dummy untuk simulasi</p>
            </div>
            
            <!-- Content -->
            <div class="dummy-content">
                <!-- Informasi Item yang Diklik -->
                <div class="info-box">
                    <h5 class="mb-2">
                        <i class="fas fa-mouse-pointer me-2"></i>Item yang Diklik:
                    </h5>
                    <div id="clickedItemInfo" class="text-muted">
                        Menunggu data...
                    </div>
                </div>
                
                <!-- Pesan Informasi -->
                <div class="alert alert-info mb-4">
                    <div class="d-flex">
                        <i class="fas fa-info-circle fa-2x me-3 mt-1"></i>
                        <div>
                            <h5 class="alert-heading">Simulasi Fitur</h5>
                            <p class="mb-2">
                                Pada implementasi nyata, halaman ini akan menampilkan detail lengkap dari failure yang dipilih, 
                                termasuk deskripsi, solusi, sparepart yang dibutuhkan, dan informasi teknis lainnya.
                            </p>
                            <small class="text-muted">
                                <i class="fas fa-code me-1"></i>
                                Fitur ini sedang dalam pengembangan untuk versi produksi.
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Placeholder Sections -->
                <h4 class="mb-3">
                    <i class="fas fa-cubes me-2"></i>Data yang Akan Ditampilkan:
                </h4>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="placeholder-item">
                            <div class="display-4 mb-3 text-muted">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h5>Deskripsi Lengkap</h5>
                            <p class="text-muted mb-0 small">Data deskripsi failure akan ditampilkan di sini</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="placeholder-item">
                            <div class="display-4 mb-3 text-muted">
                                <i class="fas fa-tools"></i>
                            </div>
                            <h5>Solusi & Perbaikan</h5>
                            <p class="text-muted mb-0 small">Langkah-langkah perbaikan akan ditampilkan di sini</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="placeholder-item">
                            <div class="display-4 mb-3 text-muted">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h5>Sparepart Dibutuhkan</h5>
                            <p class="text-muted mb-0 small">Daftar sparepart akan ditampilkan di sini</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="placeholder-item">
                            <div class="display-4 mb-3 text-muted">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h5>Estimasi Waktu</h5>
                            <p class="text-muted mb-0 small">Estimasi waktu perbaikan akan ditampilkan di sini</p>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="text-center mt-4 pt-3 border-top">
                    <a href="/" class="btn btn-primary btn-back me-3">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Pencarian
                    </a>
                    <button onclick="simulateData()" class="btn btn-outline-success btn-back">
                        <i class="fas fa-play me-2"></i> Simulasikan Data
                    </button>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="border-top p-3 text-center">
                <small class="text-muted">
                    <i class="fas fa-laptop-code me-1"></i>
                    Smart Search System - Versi Simulasi | 
                    <span id="currentDate"></span>
                </small>
            </div>
        </div>
    </div>
    
    <script>
        // Set tanggal saat ini
        document.getElementById('currentDate').textContent = new Date().toLocaleDateString('id-ID');
        
        // Tampilkan informasi item yang diklik dari sessionStorage
        document.addEventListener('DOMContentLoaded', function() {
            const clickedItem = sessionStorage.getItem('clickedItem');
            
            if (clickedItem) {
                try {
                    const item = JSON.parse(clickedItem);
                    
                    // Update judul halaman
                    if (item.text) {
                        document.getElementById('pageTitle').innerHTML = 
                            `"${item.text}" <br><small class="h4">Data Belum Tersedia</small>`;
                    }
                    
                    // Update info box
                    let infoHtml = `
                        <div class="mb-2">
                            <strong>Teks:</strong> ${item.text || 'Tidak ada data'}
                        </div>
                        <div class="mb-2">
                            <strong>Tipe:</strong> ${item.type === 'suggestion' ? 'Rekomendasi' : 'Hasil Pencarian'}
                        </div>
                        <div class="mb-2">
                            <strong>ID:</strong> ${item.id || 'Tidak ada ID'}
                        </div>
                        <div>
                            <strong>Waktu klik:</strong> ${new Date(item.timestamp).toLocaleTimeString('id-ID')}
                        </div>
                    `;
                    
                    if (item.data) {
                        infoHtml += `
                            <div class="mt-3 p-2 bg-light rounded">
                                <small>
                                    <strong>Detail tambahan:</strong><br>
                                    Area: ${item.data['Kategori Area'] || '-'}<br>
                                    Mesin: ${item.data['Jenis Mesin'] || '-'}<br>
                                    Failure: ${item.data['Jenis Failure'] || '-'}<br>
                                    Frekuensi: ${item.data['Frekuensi'] || 0}<br>
                                    Match Score: ${item.data['fuzzy_score'] || 0}%
                                </small>
                            </div>
                        `;
                    }
                    
                    document.getElementById('clickedItemInfo').innerHTML = infoHtml;
                    
                    // Clear sessionStorage setelah ditampilkan
                    sessionStorage.removeItem('clickedItem');
                    
                } catch (e) {
                    console.log('Error parsing clicked item:', e);
                    document.getElementById('clickedItemInfo').innerHTML = 
                        '<div class="text-danger">Error memuat data yang diklik</div>';
                }
            } else {
                document.getElementById('clickedItemInfo').innerHTML = 
                    '<div class="text-muted">Tidak ada data item yang diklik</div>';
            }
        });
        
        // Fungsi simulasi data (hanya untuk demo)
        function simulateData() {
            const placeholders = document.querySelectorAll('.placeholder-item');
            
            placeholders.forEach((placeholder, index) => {
                const icon = placeholder.querySelector('.display-4 i');
                const title = placeholder.querySelector('h5');
                const text = placeholder.querySelector('p');
                
                // Ubah warna dan tambah animasi
                placeholder.style.background = '#d1ecf1';
                placeholder.style.borderColor = '#0dcaf0';
                placeholder.style.borderStyle = 'solid';
                
                // Animasi icon
                icon.classList.add('text-info');
                
                // Ubah teks untuk simulasi
                if (index === 0) {
                    text.textContent = 'Deskripsi failure yang terdeteksi...';
                } else if (index === 1) {
                    text.textContent = 'Prosedur perbaikan standar...';
                } else if (index === 2) {
                    text.textContent = 'Daftar sparepart yang diperlukan...';
                } else if (index === 3) {
                    text.textContent = 'Estimasi waktu: 2-4 jam...';
                }
                
                // Tambah efek loading
                setTimeout(() => {
                    text.innerHTML = `<span class="text-success">
                        <i class="fas fa-check-circle me-1"></i>
                        Data berhasil disimulasikan
                    </span>`;
                }, 800);
            });
            
            // Tampilkan alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show mt-3';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                <strong>Simulasi berhasil!</strong> Data dummy telah ditampilkan.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.querySelector('.dummy-content').insertBefore(alertDiv, document.querySelector('.text-center'));
        }
    </script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>