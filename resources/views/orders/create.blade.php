@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Buat Pesanan Baru</h1>
        <a href="{{ route('orders.index') }}" class=" font-bold text-blue-600 hover:text-blue-900 block text-right">
            < Kembali
        </a>

        <form action="{{ route('orders.store') }}" method="POST" class="bg-white rounded-lg shadow p-6">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Nama Pelanggan</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" 
                        class="w-full border rounded px-3 py-2 @error('customer_name') border-red-500 @enderror" required>
                    @error('customer_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 font-bold mb-2">Nomor Meja (Opsional)</label>
                    <input type="text" name="table_number" value="{{ old('table_number') }}" 
                        class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Tipe Pesanan</label>
                <select name="order_type" class="w-full border rounded px-3 py-2 @error('order_type') border-red-500 @enderror" required>
                    <option value="dine_in" {{ old('order_type') == 'dine_in' ? 'selected' : '' }}>Dine In</option>
                    <option value="takeaway" {{ old('order_type') == 'takeaway' ? 'selected' : '' }}>Takeaway</option>
                    <option value="delivery" {{ old('order_type') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                </select>
                @error('order_type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Metode Pembayaran</label>
                <select name="payment_method" class="w-full border rounded px-3 py-2 @error('payment_method') border-red-500 @enderror" required>
                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                </select>
                @error('payment_method')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <label class="block text-gray-700 font-bold">Item Pesanan</label>
                    <button type="button" onclick="addItem()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-1 rounded text-sm">
                        + Tambah Item
                    </button>
                </div>

                <div id="items-container"></div>
            </div>

            <!-- Total harga keseluruhan -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Total Keseluruhan</label>
                <div class="w-full border-2 border-orange-300 rounded-lg px-4 py-3 bg-orange-50 font-bold text-orange-600 text-2xl" id="grand-total">
                    Rp 0
                </div>
                <input type="hidden" name="total" id="grand-total-input" value="0">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Catatan (Opsional)</label>
                <textarea name="notes" rows="2" class="w-full border rounded px-3 py-2">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                    Buat Pesanan
                </button>
                <a href="{{ route('orders.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const menus = @json($menus);
let itemCount = 0;

// Normalize category names dan hapus duplikat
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
    'snack': 'Snack'
};

function addItem() {
    const container = document.getElementById('items-container');
    const itemHtml = `
        <div class="border rounded p-4 mb-3 bg-gray-50" id="item-${itemCount}">
            <div class="flex justify-between items-start mb-3">
                <span class="font-bold mb-2 text-gray-700"> -Item ${itemCount + 1}</span>
                <button type="button" onclick="removeItem(${itemCount})" class="text-red-600 hover:text-red-900 font-bold text-xl">×</button>
            </div>

            <!-- Dropdown Kategori -->
            <div class="mb-3">
                <label class="block text-gray-700 font-bold mb-2">Kategori</label>
                <select class="w-full border rounded px-3 py-2" onchange="showMenuByCategory(${itemCount}, this.value)">
                    <option value="">Pilih Kategori</option>
                    ${uniqueCategories.map(cat => {
                        const displayName = categoryDisplayNames[cat] || cat.charAt(0).toUpperCase() + cat.slice(1).toLowerCase();
                        return `<option value="${cat}">${displayName}</option>`;
                    }).join('')}
                </select>
            </div>

            <!-- Dropdown Menu -->
            <div id="menu-container-${itemCount}" class="mb-3">
                <label class="block text-gray-700 font-bold mb-2">Menu</label>
                <select name="items[${itemCount}][menu_id]" id="menu-id-${itemCount}" class="w-full border rounded px-3 py-2" onchange="updatePrice(${itemCount})" required>
                    <option value="">Pilih Menu</option>
                    ${menus.map(menu => {
                        const displayCat = categoryDisplayNames[normalizeCategory(menu.category)] || menu.category;
                        return `<option value="${menu.id}" data-price="${menu.price}" data-name="${menu.name}" data-category="${displayCat}">
                            ${menu.name} - Rp ${parseInt(menu.price).toLocaleString('id-ID')} (${displayCat})
                        </option>`;
                    }).join('')}
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Jumlah</label>
                    <input type="number" name="items[${itemCount}][quantity]" min="1" value="1" 
                           class="w-full border rounded px-3 py-2" required 
                           onchange="updatePrice(${itemCount})">
                </div>
                <div>
                    <label class="block text-gray-700 font-bold mb-2">Total Harga</label>
                    <div class="w-full border rounded px-3 py-2 bg-gray-100 font-bold text-amber-600" id="price-${itemCount}">
                        Rp 0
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
    
    // Reset menu selection
    menuSelect.value = '';
    
    if (!category) {
        // Show all menus
        let options = '<option value="">Pilih Menu</option>';
        menus.forEach(menu => {
            const displayCat = categoryDisplayNames[normalizeCategory(menu.category)] || menu.category;
            options += `<option value="${menu.id}" data-price="${menu.price}" data-name="${menu.name}" data-category="${displayCat}">
                ${menu.name} - Rp ${parseInt(menu.price).toLocaleString('id-ID')} (${displayCat})
            </option>`;
        });
        menuSelect.innerHTML = options;
    } else {
        // Filter by category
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
    
    // Reset price display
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
    
    // Update total keseluruhan setiap kali harga berubah
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let grandTotal = 0;
    
    // Loop semua item yang ada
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
    
    // Update tampilan total keseluruhan
    document.getElementById('grand-total').textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
    
    // Update hidden input untuk dikirim ke server
    document.getElementById('grand-total-input').value = grandTotal;
}

function removeItem(index) {
    const item = document.getElementById(`item-${index}`);
    if (item) {
        item.remove();
        // Hitung ulang total setelah item dihapus
        calculateGrandTotal();
    }
}

// Add first item on load
addItem();
</script>
@endsection