@extends('layouts.guestt')

@section('content')
<script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}">
</script>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .checkout-card {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        padding: 30px;
    }

    .back-link {
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
        display: inline-block;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #2c3e50;
    }

    .form-input,
    .form-select,
    .form-textarea {
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s;
        font-family: inherit;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #007bff;
    }

    .form-select {
        cursor: pointer;
        background-color: white;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 35px;
    }

    .form-textarea {
        resize: vertical;
        min-height: 100px;
    }

    .error-text {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .items-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #2c3e50;
    }

    .btn-add-item {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .btn-add-item:hover {
        background-color: #218838;
    }

    .item-card {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        position: relative;
    }

    .item-header {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #495057;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-remove {
        color: #dc3545;
        cursor: pointer;
        font-size: 24px;
        font-weight: bold;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background-color 0.3s;
        border: none;
        background: transparent;
    }

    .btn-remove:hover {
        background-color: rgba(220, 53, 69, 0.1);
    }

    .item-fields {
        display: grid;
        gap: 15px;
    }

    .price-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .price-display {
        background-color: white;
        border: 1px solid #ddd;
        padding: 12px;
        border-radius: 6px;
        font-weight: 700;
        color: #f59e0b;
        font-size: 16px;
    }

    .total-section {
        margin-top: 30px;
        padding: 20px;
        background-color: #fff8e1;
        border: 2px solid #ffb74d;
        border-radius: 8px;
    }

    .total-label {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .grand-total {
        font-size: 32px;
        font-weight: 700;
        color: #f57c00;
    }

    .notes-section {
        margin-top: 20px;
    }

    .submit-section {
        margin-top: 30px;
        padding-top: 20px;
        display: flex;
        gap: 15px;
        justify-content: flex-start;
    }

    .btn-submit,
    .btn-cancel {
        border: none;
        padding: 14px 35px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-submit {
        background-color: #007bff;
        color: white;
    }

    .btn-submit:hover {
        background-color: #0056b3;
    }

    .btn-submit:disabled {
        background-color: #6c757d;
        cursor: not-allowed;
    }

    .btn-cancel {
        background-color: #6c757d;
        color: white;
    }

    .btn-cancel:hover {
        background-color: #5a6268;
    }

    @media (max-width: 768px) {
        .form-grid,
        .price-row {
            grid-template-columns: 1fr;
        }

        .checkout-card {
            padding: 20px;
        }

        .submit-section {
            flex-direction: column;
        }

        .btn-submit,
        .btn-cancel {
            width: 100%;
        }
    }
</style>

    <div style="display: flex; justify-content: center; align-items: center; padding: 20px 20px;">
        <img src="{{ asset('image/logo.png') }}" alt="Pulang Bareng Logo" style="max-width: 200px; height: auto;">
    </div>
<div class="checkout-container">
<h1 class="text-3xl font-bold mb-6">Buat Pesanan</h1>
    <div class="checkout-card">
         <a href="{{ route('menuku') }}" class=" font-bold text-blue-600 hover:text-blue-900 block text-right">
            < Kembali
        </a>

        <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
            @csrf
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" 
                           class="form-input @error('customer_name') border-red-500 @enderror" required>
                    @error('customer_name')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Meja (Opsional)</label>
                    <input type="text" name="table_number" value="{{ old('table_number') }}" class="form-input">
                </div>

                <div class="form-group">
                    <label class="form-label">Tipe Pesanan</label>
                    <select name="order_type" class="form-select @error('order_type') border-red-500 @enderror" required>
                        <option value="dine_in" {{ old('order_type') == 'dine_in' ? 'selected' : '' }}>Dine In</option>
                        <option value="takeaway" {{ old('order_type') == 'takeaway' ? 'selected' : '' }}>Takeaway</option>
                        <option value="delivery" {{ old('order_type') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                    </select>
                    @error('order_type')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select @error('payment_method') border-red-500 @enderror" required>
                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                    @error('payment_method')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="items-section">
                <div class="section-header">
                    <h2 class="section-title">Item Pesanan</h2>
                    <button type="button" class="btn-add-item" onclick="addItem()">
                        + Tambah Item
                    </button>
                </div>

                <div id="items-container"></div>
            </div>

            <div class="total-section">
                <div class="total-label">Total Keseluruhan</div>
                <div class="grand-total" id="grand-total">Rp 0</div>
                <input type="hidden" name="total" id="grand-total-input" value="0">
            </div>

            <div class="notes-section">
                <div class="form-group">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="notes" class="form-textarea" placeholder="Tambahkan catatan khusus untuk pesanan...">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="submit-section">
                <button type="submit" class="btn-submit">Buat Pesanan</button>
                <a href="{{ route('menuku') }}" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
const menus = @json($menus);
let itemCount = 0;

// Normalize category names
const normalizeCategory = (cat) => {
    return cat.toLowerCase().trim();
};

// Get unique categories
const uniqueCategories = [...new Set(menus.map(m => normalizeCategory(m.category)))];

// Group menus by normalized category
const menusByCategory = {};
uniqueCategories.forEach(cat => {
    menusByCategory[cat] = menus.filter(m => normalizeCategory(m.category) === cat);
});

// Display name mapping
const categoryDisplayNames = {
    'coffee': 'Coffee',
    'non-coffee': 'Non-Coffee',
    'food': 'Food',
    'snack': 'Snack',
    'makanan': 'Makanan',
    'minuman': 'Minuman',
    'dessert': 'Dessert'
};

function addItem() {
    const container = document.getElementById('items-container');
    const itemHtml = `
        <div class="item-card" id="item-${itemCount}">
            <div class="item-header">
                <span>- Item ${itemCount + 1}</span>
                <button type="button" onclick="removeItem(${itemCount})" class="btn-remove">×</button>
            </div>

            <div class="item-fields">
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" onchange="showMenuByCategory(${itemCount}, this.value)">
                        <option value="">Pilih Kategori</option>
                        ${uniqueCategories.map(cat => {
                            const displayName = categoryDisplayNames[cat] || cat.charAt(0).toUpperCase() + cat.slice(1).toLowerCase();
                            return `<option value="${cat}">${displayName}</option>`;
                        }).join('')}
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Menu</label>
                    <select name="items[${itemCount}][menu_id]" id="menu-id-${itemCount}" class="form-select" onchange="updatePrice(${itemCount})" required>
                        <option value="">Pilih Menu</option>
                        ${menus.map(menu => {
                            const displayCat = categoryDisplayNames[normalizeCategory(menu.category)] || menu.category;
                            return `<option value="${menu.id}" data-price="${menu.price}" data-name="${menu.name}" data-category="${displayCat}">
                                ${menu.name} - Rp ${parseInt(menu.price).toLocaleString('id-ID')} (${displayCat})
                            </option>`;
                        }).join('')}
                    </select>
                </div>

                <div class="price-row">
                    <div class="form-group">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="items[${itemCount}][quantity]" min="1" value="1" 
                               class="form-input" required 
                               onchange="updatePrice(${itemCount})">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Total Harga</label>
                        <div class="price-display" id="price-${itemCount}">Rp 0</div>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', itemHtml);
    itemCount++;
}

function showMenuByCategory(index, category) {
    const menuSelect = document.getElementById(`menu-id-${index}`);
    
    menuSelect.value = '';
    
    if (!category) {
        let options = '<option value="">Pilih Menu</option>';
        menus.forEach(menu => {
            const displayCat = categoryDisplayNames[normalizeCategory(menu.category)] || menu.category;
            options += `<option value="${menu.id}" data-price="${menu.price}" data-name="${menu.name}" data-category="${displayCat}">
                ${menu.name} - Rp ${parseInt(menu.price).toLocaleString('id-ID')} (${displayCat})
            </option>`;
        });
        menuSelect.innerHTML = options;
    } else {
        const filteredMenus = menusByCategory[category] || [];
        let options = '<option value="">Pilih Menu</option>';
        filteredMenus.forEach(menu => {
            const displayCat = categoryDisplayNames[normalizeCategory(menu.category)] || menu.category;
            options += `<option value="${menu.id}" data-price="${menu.price}" data-name="${menu.name}" data-category="${displayCat}">
                ${menu.name} - Rp ${parseInt(menu.price).toLocaleString('id-ID')}
            </option>`;
        });
        menuSelect.innerHTML = options;
    }
    
    document.getElementById(`price-${index}`).textContent = 'Rp 0';
    calculateGrandTotal();
}

function updatePrice(index) {
    const menuId = document.getElementById(`menu-id-${index}`).value;
    const quantity = document.querySelector(`input[name="items[${index}][quantity]"]`).value;
    const priceDisplay = document.getElementById(`price-${index}`);
    
    if (menuId) {
        const menu = menus.find(m => m.id == menuId);
        if (menu) {
            const total = menu.price * quantity;
            priceDisplay.textContent = `Rp ${parseInt(total).toLocaleString('id-ID')}`;
        }
    } else {
        priceDisplay.textContent = 'Rp 0';
    }
    
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let grandTotal = 0;
    
    for (let i = 0; i < itemCount; i++) {
        const menuId = document.getElementById(`menu-id-${i}`)?.value;
        const quantityInput = document.querySelector(`input[name="items[${i}][quantity]"]`);
        
        if (menuId && quantityInput) {
            const menu = menus.find(m => m.id == menuId);
            if (menu) {
                const quantity = parseInt(quantityInput.value) || 0;
                grandTotal += menu.price * quantity;
            }
        }
    }
    
    document.getElementById('grand-total').textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
    document.getElementById('grand-total-input').value = grandTotal;
}

function removeItem(index) {
    const item = document.getElementById(`item-${index}`);
    if (item) {
        item.remove();
        calculateGrandTotal();
        updateItemNumbers();
    }
}

function updateItemNumbers() {
    const items = document.querySelectorAll('.item-card');
    items.forEach((item, index) => {
        const header = item.querySelector('.item-header span');
        if (header) {
            header.textContent = `- Item ${index + 1}`;
        }
    });
}

document.getElementById('orderForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Validasi minimal 1 item
    if (itemCount === 0) {
        alert('Tambahkan minimal 1 item pesanan!');
        return false;
    }
    
    // Cek apakah ada item yang belum dipilih menunya
    let hasEmptyMenu = false;
    for (let i = 0; i < itemCount; i++) {
        const menuSelect = document.getElementById(`menu-id-${i}`);
        if (menuSelect && !menuSelect.value) {
            hasEmptyMenu = true;
            break;
        }
    }
    
    if (hasEmptyMenu) {
        alert('Pastikan semua item sudah dipilih menunya!');
        return false;
    }
    
    const form = this;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('.btn-submit');
    const paymentMethod = document.querySelector('select[name="payment_method"]').value;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Memproses...';
    
    try {
        // Jika payment method adalah transfer, gunakan Midtrans
        if (paymentMethod === 'transfer') {
            // Get Snap Token dari backend
            const response = await fetch('{{ route("checkout.create") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    customer_name: formData.get('customer_name'),
                    table_number: formData.get('table_number'),
                    order_type: formData.get('order_type'),
                    payment_method: formData.get('payment_method'),
                    notes: formData.get('notes'),
                    total: formData.get('total'),
                    items: getItemsData()
                })
            });
            
            const result = await response.json();
            
            if (result.snap_token) {
                // Trigger popup Midtrans
                snap.pay(result.snap_token, {
                    onSuccess: function(result) {
                        console.log('Payment success:', result);
                        // Simpan pesanan setelah pembayaran berhasil
                        saveOrder(formData, result);
                    },
                    onPending: function(result) {
                        console.log('Payment pending:', result);
                        alert('Menunggu pembayaran. Silakan selesaikan pembayaran Anda.');
                        // Optional: simpan pesanan dengan status pending
                        saveOrder(formData, result);
                    },
                    onError: function(result) {
                        console.log('Payment error:', result);
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = 'Buat Pesanan';
                    },
                    onClose: function() {
                        console.log('Customer closed the popup');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = 'Buat Pesanan';
                    }
                });
            } else {
                throw new Error(result.message || 'Gagal mendapatkan token pembayaran');
            }
        } else {
            // Jika payment method adalah cash, langsung simpan
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Pesanan Berhasil!');
                window.location.href = '{{ route("menuku") }}';
            } else {
                throw new Error(result.message || 'Terjadi kesalahan');
            }
        }
    } catch (error) {
        alert('Pesanan Gagal: ' + error.message);
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Buat Pesanan';
    }
});

// Helper function untuk mengambil data items
function getItemsData() {
    const items = [];
    for (let i = 0; i < itemCount; i++) {
        const menuSelect = document.getElementById(`menu-id-${i}`);
        const quantityInput = document.querySelector(`input[name="items[${i}][quantity]"]`);
        
        if (menuSelect && menuSelect.value && quantityInput) {
            const menu = menus.find(m => m.id == menuSelect.value);
            if (menu) {
                items.push({
                    id: menu.id,
                    name: menu.name,
                    price: menu.price,
                    quantity: parseInt(quantityInput.value),
                    menu_id: menu.id
                });
            }
        }
    }
    return items;
}

// Function untuk menyimpan order setelah pembayaran
async function saveOrder(formData, paymentResult) {
    formData.append('payment_result', JSON.stringify(paymentResult));
    
    const response = await fetch('{{ route("orders.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
        alert('Pesanan dan Pembayaran Berhasil!');
        window.location.href = '{{ route("menuku") }}';
    } else {
        alert('Pesanan berhasil dibuat tetapi ada masalah saat menyimpan: ' + result.message);
    }
}

addItem();
</script>
@endsection