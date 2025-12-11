<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Produk</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #7c3aed;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
        }
        
        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px 15px;
        }
        
        .form-wrapper {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(30deg);
        }
        
        .header-section h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 10px;
            position: relative;
        }
        
        .header-section p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
        }
        
        .form-section {
            padding: 40px;
        }
        
        .form-card {
            background: #f8fafc;
            border-radius: 15px;
            padding: 30px;
            border: 1px solid #e2e8f0;
        }
        
        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .required::after {
            content: " *";
            color: var(--danger);
        }
        
        .form-control, .form-select {
            padding: 14px 16px;
            border: 2px solid #cbd5e1;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            outline: none;
        }
        
        .is-invalid {
            border-color: var(--danger) !important;
        }
        
        .is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }
        
        .is-valid {
            border-color: var(--success) !important;
        }
        
        .invalid-feedback {
            color: var(--danger);
            font-size: 0.875rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .valid-feedback {
            color: var(--success);
            font-size: 0.875rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            padding: 16px 32px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            color: white;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        }
        
        .btn-reset {
            background: white;
            border: 2px solid #cbd5e1;
            color: #64748b;
            padding: 16px 32px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .btn-reset:hover {
            background: #f1f5f9;
            border-color: var(--primary);
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .form-section {
                padding: 25px;
            }
            
            .form-card {
                padding: 20px;
            }
            
            .header-section {
                padding: 30px 20px;
            }
            
            .header-section h1 {
                font-size: 2rem;
            }
            
            body {
                padding: 15px 10px;
            }
        }
        
        /* Animasi */
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .shake {
            animation: shake 0.3s ease-in-out;
        }
        
        /* Input group untuk harga */
        .input-group-text {
            background: #f1f5f9;
            border: 2px solid #cbd5e1;
            border-right: none;
            color: #475569;
        }
        
        .category-option {
            padding: 8px 12px;
            border-radius: 6px;
            margin: 2px 0;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .category-option:hover {
            background: #f1f5f9;
        }
    </style>
</head>
<body>
    <div class="form-wrapper">
        <!-- Header -->
        <div class="header-section">
            <h1><i class="fas fa-box-open"></i> Input Data Produk</h1>
            <p>Isi form di bawah untuk menambahkan produk baru ke sistem</p>
        </div>
        
        <!-- Form Section -->
        <div class="form-section">
            <div class="form-card">
                <form id="productForm" novalidate>
                    <!-- Nama Produk -->
                    <div class="mb-4">
                        <label for="productName" class="form-label required">
                            <i class="fas fa-tag"></i> Nama Produk
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="productName" 
                            placeholder="Contoh: Laptop ASUS ROG Strix"
                            required
                        >
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i> Nama produk harus diisi
                        </div>
                        <div class="valid-feedback">
                            <i class="fas fa-check-circle"></i> Nama produk valid
                        </div>
                    </div>
                    
                    <!-- Harga -->
                    <div class="mb-4">
                        <label for="productPrice" class="form-label required">
                            <i class="fas fa-money-bill-wave"></i> Harga Produk
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="productPrice" 
                                placeholder="Contoh: 15000000"
                                min="1000"
                                required
                            >
                        </div>
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i> Harga minimal Rp 1.000
                        </div>
                        <div class="valid-feedback">
                            <i class="fas fa-check-circle"></i> Harga valid
                        </div>
                    </div>
                    
                    <!-- Stok -->
                    <div class="mb-4">
                        <label for="productStock" class="form-label required">
                            <i class="fas fa-boxes"></i> Stok Produk
                        </label>
                        <input 
                            type="number" 
                            class="form-control" 
                            id="productStock" 
                            placeholder="Contoh: 25"
                            min="1"
                            required
                        >
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i> Stok minimal 1 unit
                        </div>
                        <div class="valid-feedback">
                            <i class="fas fa-check-circle"></i> Stok valid
                        </div>
                    </div>
                    
                    <!-- Kategori -->
                    <div class="mb-4">
                        <label for="productCategory" class="form-label required">
                            <i class="fas fa-list"></i> Kategori Produk
                        </label>
                        <select class="form-select" id="productCategory" required>
                            <option value="" selected disabled>-- Pilih Kategori --</option>
                            <option value="electronics">Elektronik</option>
                            <option value="fashion">Fashion</option>
                            <option value="food">Makanan & Minuman</option>
                            <option value="books">Buku</option>
                            <option value="sports">Olahraga</option>
                            <option value="beauty">Kecantikan</option>
                            <option value="home">Perabotan Rumah</option>
                            <option value="other">Lainnya</option>
                        </select>
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle"></i> Pilih kategori produk
                        </div>
                        <div class="valid-feedback">
                            <i class="fas fa-check-circle"></i> Kategori valid
                        </div>
                    </div>
                    
                                      
                    <!-- Tombol Aksi -->
                    <div class="row g-3 mt-4">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-paper-plane"></i> Simpan 
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-reset" id="resetBtn">
                                <i class="fas fa-redo"></i> Reset Form
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Info -->
            <div class="text-center mt-4">
                <p class="text-muted small">
                    <i class="fas fa-info-circle me-2"></i>
                    Data produk akan ditampilkan dalam popup setelah berhasil disimpan
                </p>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // DOM Elements
    const productForm = document.getElementById('productForm');
    const resetBtn = document.getElementById('resetBtn');
    
    // Mapping untuk kategori
    const categoryNames = {
        'electronics': 'Elektronik',
        'fashion': 'Fashion',
        'food': 'Makanan & Minuman',
        'books': 'Buku',
        'sports': 'Olahraga',
        'beauty': 'Kecantikan',
        'home': 'Perabotan Rumah',
        'other': 'Lainnya'
    };

    const categoryIcons = {
        'electronics': 'fas fa-laptop',
        'fashion': 'fas fa-tshirt',
        'food': 'fas fa-utensils',
        'books': 'fas fa-book',
        'sports': 'fas fa-futbol',
        'beauty': 'fas fa-spa',
        'home': 'fas fa-home',
        'other': 'fas fa-box'
    };

    // Format Rupiah
    function formatRupiah(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }

    // Validasi form
    function validateForm() {
        let isValid = true;
        const requiredFields = productForm.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            field.classList.remove('is-valid', 'is-invalid', 'shake');
        });

        requiredFields.forEach(field => {
            const value = field.value.trim();
            let fieldValid = true;
            
            if (!value) fieldValid = false;

            if (field.id === 'productPrice' && value && parseInt(value) < 1000) {
                fieldValid = false;
            }

            if (field.id === 'productStock' && value && parseInt(value) < 1) {
                fieldValid = false;
            }

            if (fieldValid) {
                field.classList.add('is-valid');
            } else {
                field.classList.add('is-invalid', 'shake');
                if (isValid === true) field.focus();
                isValid = false;
            }
        });

        return isValid;
    }

    // Reset form
    function resetForm() {
        productForm.reset();
        const fields = productForm.querySelectorAll('input, select');
        fields.forEach(field => {
            field.classList.remove('is-valid', 'is-invalid', 'shake');
        });

        Swal.fire({
            title: 'Form Telah Direset',
            text: 'Semua data telah dikosongkan',
            icon: 'info',
            timer: 1500,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });

        document.getElementById('productName').focus();
    }

    // SweetAlert tampilkan detail produk
    function showProductAlert(productData) {
        const categoryName = categoryNames[productData.category] || 'Lainnya';
        const categoryIcon = categoryIcons[productData.category] || 'fas fa-box';
        const totalValue = productData.price * productData.stock;

        Swal.fire({
            title: '✨ Data Produk Berhasil Disimpan!',
            html: `
                <div style="text-align: left;">
                    <div style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                <i class="${categoryIcon}"></i>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-weight: 700;">${productData.name}</h3>
                                <p style="margin: 5px 0 0; opacity: 0.9; font-size: 14px;">
                                    <i class="fas fa-tag"></i> ${categoryName}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 20px;">
                        <div style="background: #f8fafc; padding: 15px; border-radius: 10px; border: 1px solid #e2e8f0;">
                            <div style="font-size: 12px; color: #64748b;">Harga Satuan</div>
                            <div style="font-size: 18px; font-weight: 700;">${formatRupiah(productData.price)}</div>
                        </div>

                        <div style="background: #f8fafc; padding: 15px; border-radius: 10px; border: 1px solid #e2e8f0;">
                            <div style="font-size: 12px; color: #64748b;">Stok</div>
                            <div style="font-size: 18px; font-weight: 700;">${productData.stock} unit</div>
                        </div>
                    </div>

                    <div style="background: #f0f9ff; padding: 15px; border-radius: 10px; border: 1px solid #bae6fd;">
                        <div style="font-size: 12px; color: #0c4a6e;">Total Nilai Inventaris</div>
                        <div style="font-size: 22px; font-weight: 700;">${formatRupiah(totalValue)}</div>
                    </div>
                </div>
            `,
            width: 600,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#4f46e5',
            showCloseButton: true,
            didClose: () => resetForm()
        });
    }

    // SUBMIT FORM
    productForm.addEventListener('submit', function(e) {
        e.preventDefault();

        if (validateForm()) {
            const productData = {
                name: document.getElementById('productName').value.trim(),
                price: parseInt(document.getElementById('productPrice').value),
                stock: parseInt(document.getElementById('productStock').value),
                category: document.getElementById('productCategory').value
            };

            showProductAlert(productData);
        }
    });

    // Tombol reset
    resetBtn.addEventListener('click', resetForm);
</script>

</body>
</html>