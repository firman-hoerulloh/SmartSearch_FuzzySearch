<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Search System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; padding: 20px; }
        .search-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        .suggestion-item { cursor: pointer; padding: 10px 12px; border-bottom: 1px solid #eee; transition: all 0.2s; }
        .suggestion-item:hover { background-color: #f0f7ff; border-left: 3px solid #0d6efd; }
        .result-item { border-left: 4px solid #0d6efd; transition: all 0.2s; }
        .result-item:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .click-indicator { color: #0d6efd; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-4">
                    <h1 class="text-primary">
                        <i class="fas fa-search me-2"></i>Failure Search Testing
                    </h1>
                    <p class="text-muted">Cari failure berdasarkan kategori area, jenis mesin, dan jenis failure</p>
                </div>
                
                <div class="search-container">
                    <form id="searchForm">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-industry me-1"></i> Kategori Area
                                </label>
                                <select class="form-select" id="areaSelect" name="area" required>
                                    <option value="">Pilih Area...</option>
                                    @foreach($areas as $area)
                                        <option value="{{ $area }}">{{ $area }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-cogs me-1"></i> Jenis Mesin
                                </label>
                                <select class="form-select" id="mesinSelect" name="mesin" required disabled>
                                    <option value="">Pilih Mesin...</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Jenis Failure
                                </label>
                                <select class="form-select" id="failureSelect" name="failure" required disabled>
                                    <option value="">Pilih Failure...</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-keyboard me-1"></i> Kata Kunci Pencarian
                            </label>
                            <div class="input-group">
                                <input type="text" 
                                       class="form-control" 
                                       id="searchInput" 
                                       name="query" 
                                       placeholder="Ketik failure yang dicari..."
                                       required
                                       autocomplete="off">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search me-1"></i> Cari
                                </button>
                            </div>
                            
                            <div id="suggestionsBox" class="mt-2" style="display: none;">
                                <div class="card">
                                    <div class="card-body py-2">
                                        <small class="text-muted">
                                            <i class="fas fa-lightbulb me-1"></i> Rekomendasi:
                                        </small>
                                        <div id="suggestionsList"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <div id="resultsSection" style="display: none;">
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 id="resultsCount"></h5>
                            <div class="spinner-border spinner-border-sm text-primary" id="loadingSpinner" style="display: none;"></div>
                        </div>
                        
                        <div id="resultsContainer"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Area select change
            $('#areaSelect').change(function() {
                const area = $(this).val();
                
                if (area) {
                    $('#mesinSelect').prop('disabled', true).html('<option value="">Loading...</option>');
                    $('#failureSelect').prop('disabled', true).html('<option value="">Pilih Failure...</option>');
                    
                    $.get('/filter-options', { area: area }, function(data) {
                        if (data.status === 'success') {
                            const mesins = data.data.mesins || [];
                            let options = '<option value="">Pilih Mesin...</option>';
                            
                            mesins.forEach(mesin => {
                                options += `<option value="${mesin}">${mesin}</option>`;
                            });
                            
                            $('#mesinSelect').html(options).prop('disabled', false);
                        }
                    });
                } else {
                    $('#mesinSelect, #failureSelect').prop('disabled', true)
                        .html('<option value="">Pilih...</option>');
                }
            });
            
            // Mesin select change
            $('#mesinSelect').change(function() {
                const area = $('#areaSelect').val();
                const mesin = $(this).val();
                
                if (area && mesin) {
                    $('#failureSelect').prop('disabled', true).html('<option value="">Loading...</option>');
                    
                    $.get('/filter-options', { area: area, mesin: mesin }, function(data) {
                        if (data.status === 'success') {
                            const failures = data.data.failures || [];
                            let options = '<option value="">Pilih Failure...</option>';
                            
                            failures.forEach(failure => {
                                options += `<option value="${failure}">${failure}</option>`;
                            });
                            
                            $('#failureSelect').html(options).prop('disabled', false);
                        }
                    });
                }
            });
            
            // Search input for suggestions
            let suggestionTimeout;
            $('#searchInput').on('input', function() {
                clearTimeout(suggestionTimeout);
                
                const query = $(this).val().trim();
                const area = $('#areaSelect').val();
                const mesin = $('#mesinSelect').val();
                const failure = $('#failureSelect').val();
                
                if (query.length >= 2 && area && mesin && failure) {
                    suggestionTimeout = setTimeout(() => {
                        $.get('/suggestions', { 
                            q: query,
                            area: area,
                            mesin: mesin,
                            failure: failure
                        }, function(data) {
                            if (data.suggestions && data.suggestions.length > 0) {
                                $('#suggestionsList').empty();
                                data.suggestions.forEach((suggestion) => {
                                    $('#suggestionsList').append(`
                                        <div class="suggestion-item" 
                                             data-id="${suggestion.id || ''}" 
                                             data-text="${suggestion.text || suggestion}">
                                            <i class="fas fa-search me-2 text-muted"></i>
                                            ${suggestion.text || suggestion}
                                            <span class="float-end click-indicator">
                                                <i class="fas fa-external-link-alt me-1"></i>klik
                                            </span>
                                        </div>
                                    `);
                                });
                                $('#suggestionsBox').show();
                            } else {
                                $('#suggestionsBox').hide();
                            }
                        });
                    }, 300);
                } else {
                    $('#suggestionsBox').hide();
                }
            });
            
            // Click on suggestion - Redirect to dummy page
            $(document).on('click', '.suggestion-item', function() {
                const itemId = $(this).data('id');
                const itemText = $(this).data('text');
                
                // Simpan data ke sessionStorage
                sessionStorage.setItem('clickedItem', JSON.stringify({
                    id: itemId,
                    text: itemText,
                    type: 'suggestion',
                    timestamp: new Date().toISOString()
                }));
                
                // Redirect ke halaman dummy
                window.location.href = '/dummy';
            });
            
            // Submit form
            $('#searchForm').submit(function(e) {
                e.preventDefault();
                
                const area = $('#areaSelect').val();
                const mesin = $('#mesinSelect').val();
                const failure = $('#failureSelect').val();
                const query = $('#searchInput').val().trim();
                
                if (!area || !mesin || !failure || !query) {
                    alert('Harap lengkapi semua field!');
                    return;
                }
                
                $('#suggestionsBox').hide();
                $('#loadingSpinner').show();
                
                $('#resultsContainer').html('<div class="text-center py-4"><p>Mencari...</p></div>');
                $('#resultsSection').show();
                
                $.ajax({
                    url: '/search',
                    type: 'POST',
                    data: {
                        _token: $('input[name="_token"]').val(),
                        area: area,
                        mesin: mesin,
                        failure: failure,
                        query: query
                    },
                    success: function(response) {
                        $('#loadingSpinner').hide();
                        
                        if (response.status === 'success') {
                            displayResults(response);
                        } else {
                            $('#resultsContainer').html(`
                                <div class="alert alert-danger">
                                    Error: ${response.message || 'Unknown error'}
                                </div>
                            `);
                        }
                    },
                    error: function() {
                        $('#loadingSpinner').hide();
                        $('#resultsContainer').html(`
                            <div class="alert alert-danger">
                                Terjadi kesalahan server
                            </div>
                        `);
                    }
                });
            });
            
            // Display results dengan link ke dummy page
            function displayResults(data) {
                const count = data.count || 0;
                const results = data.results || [];
                
                $('#resultsCount').html(`
                    <i class="fas fa-search me-2"></i> Ditemukan ${count} hasil
                    <small class="text-muted ms-2">(klik item untuk melihat detail)</small>
                `);
                
                if (count > 0) {
                    let html = '<div class="list-group">';
                    
                    results.forEach((result, index) => {
                        const matchScore = Math.round(result.fuzzy_score || 0);
                        const rankScore = Math.round(result.rank_score || 0);
                        
                        let scoreColor = 'danger';
                        if (matchScore >= 80) scoreColor = 'success';
                        else if (matchScore >= 60) scoreColor = 'warning';
                        
                        html += `
                            <div class="list-group-item list-group-item-action result-item" 
                                 data-result='${JSON.stringify(result)}'>
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">${result['Search String']}</h6>
                                    <span class="badge bg-primary">${rankScore}</span>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4">
                                        <small class="text-muted">Match Score: </small>
                                        <div class="progress" style="height: 6px; width: 100px; display: inline-block;">
                                            <div class="progress-bar bg-${scoreColor}" style="width: ${matchScore}%"></div>
                                        </div>
                                        <small> ${matchScore}%</small>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Frekuensi: ${result['Frekuensi']}</small>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <small class="text-muted">${result['Kategori Area']} → ${result['Jenis Mesin']} → ${result['Jenis Failure']}</small>
                                    </div>
                                </div>
                                <div class="mt-2 text-end click-indicator">
                                    <small>
                                        <i class="fas fa-external-link-alt me-1"></i>Klik untuk melihat halaman detail (dummy)
                                    </small>
                                </div>
                            </div>
                        `;
                    });
                    
                    html += '</div>';
                    $('#resultsContainer').html(html);
                    
                    // Add click handler for result items
                    $('.result-item').click(function() {
                        const resultData = $(this).data('result');
                        
                        // Simpan data ke sessionStorage
                        sessionStorage.setItem('clickedItem', JSON.stringify({
                            id: resultData.ID,
                            text: resultData['Search String'],
                            type: 'search_result',
                            data: resultData,
                            timestamp: new Date().toISOString()
                        }));
                        
                        // Redirect ke halaman dummy
                        window.location.href = '/dummy';
                    });
                } else {
                    $('#resultsContainer').html(`
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle me-2"></i>Tidak ditemukan hasil</h5>
                            <p>Coba gunakan kata kunci yang berbeda</p>
                        </div>
                    `);
                }
            }
        });
    </script>
</body>
</html>