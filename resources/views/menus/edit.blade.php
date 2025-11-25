@extends('layouts.app')

@section('title', 'Edit Menu')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('menus.index') }}" class="text-amber-600 hover:text-amber-700 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Menu</span>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-2xl font-bold text-gray-800">Edit Menu</h3>
            <p class="text-gray-600 mt-1">Ubah informasi menu</p>
        </div>

        <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Menu -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Menu <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $menu->name) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select name="category" id="category" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('category') border-red-500 @enderror">
                    <option value="">Pilih Kategori</option>
                    <option value="Coffee" {{ old('category', $menu->category) == 'Coffee' ? 'selected' : '' }}>Coffee</option>
                    <option value="Non-Coffee" {{ old('category', $menu->category) == 'Non-Coffee' ? 'selected' : '' }}>Non-Coffee</option>
                    <option value="Food" {{ old('category', $menu->category) == 'Food' ? 'selected' : '' }}>Food</option>
                    <option value="Snack" {{ old('category', $menu->category) == 'Snack' ? 'selected' : '' }}>Snack</option>
                </select>
                @error('category')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga -->
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                    Harga (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="price" id="price" value="{{ old('price', $menu->price) }}" required min="0" step="1"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('price') border-red-500 @enderror">
                @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>
                <textarea name="description" id="description" rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $menu->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Gambar -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Menu
                </label>
                
                @if($menu->image)
                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-2">Gambar Saat Ini:</p>
                    <div class="relative inline-block">
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" 
                             id="current-image"
                             class="max-h-48 rounded-lg border-2 border-gray-200">
                        <div class="absolute top-2 right-2">
                            <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">Gambar Aktif</span>
                        </div>
                    </div>
                </div>
                @endif

                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-amber-500 transition">
                    <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(event)">
                    
                    <div id="imagePreview" class="mb-4 hidden">
                        <p class="text-sm text-gray-600 mb-2">Preview Gambar Baru:</p>
                        <img id="preview" class="mx-auto max-h-48 rounded-lg border-2 border-amber-500">
                    </div>
                    
                    <label for="image" class="cursor-pointer">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-gray-600 font-medium">Klik untuk upload gambar baru</p>
                        <p class="text-sm text-gray-400 mt-1">PNG, JPG, JPEG (Max 2MB)</p>
                        <p class="text-xs text-gray-400 mt-2">* Kosongkan jika tidak ingin mengubah gambar</p>
                    </label>
                </div>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Ketersediaan -->
            <div class="bg-gray-50 rounded-lg p-4">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" 
                           {{ old('is_available', $menu->is_available) ? 'checked' : '' }}
                           class="w-5 h-5 text-amber-600 border-gray-300 rounded focus:ring-amber-500">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Menu Tersedia</span>
                        <p class="text-xs text-gray-500">Centang jika menu tersedia untuk dijual</p>
                    </div>
                </label>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <h5 class="font-semibold text-blue-800 mb-1">Informasi</h5>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Gambar yang diupload akan menggantikan gambar lama</li>
                            <li>• Harga dalam satuan Rupiah (tanpa titik atau koma)</li>
                            <li>• Menu yang tidak tersedia tidak akan muncul saat membuat pesanan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4 pt-4 border-t">
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white py-3 rounded-lg font-medium transition flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Update Menu</span>
                </button>
                <a href="{{ route('menus.index') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 rounded-lg font-medium transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-lg shadow-md p-4">
            <h5 class="font-semibold text-gray-800 mb-2">Statistik Menu</h5>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Dibuat:</span>
                    <span class="font-medium">{{ $menu->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Terakhir Update:</span>
                    <span class="font-medium">{{ $menu->updated_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-lg shadow-md p-4">
            <h5 class="font-semibold text-red-800 mb-2 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Zona Berbahaya
            </h5>
            <p class="text-sm text-red-700 mb-3">Hapus menu ini secara permanen dari database</p>
            <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" 
                  onsubmit="return confirm('⚠️ PERINGATAN!\n\nYakin ingin menghapus menu \"{{ $menu->name }}\"?\n\nTindakan ini TIDAK DAPAT dibatalkan!')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-medium transition flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <span>Hapus Menu</span>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
            
            // Tambahkan badge "Preview" ke gambar lama
            const currentImage = document.getElementById('current-image');
            if (currentImage) {
                currentImage.style.opacity = '0.5';
            }
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection