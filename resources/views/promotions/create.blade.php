@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('orders.index') }}" class=" font-bold text-blue-600 hover:text-blue-900 block text-right">
    < Kembali
</a>

        </div>

        <div class="bg-white rounded-lg shadow p-8">
            <h1 class="text-3xl font-bold mb-2">Tambah Promosi Baru</h1>
            <p class="text-gray-600 mb-6">Buat promosi untuk menarik pelanggan</p>

            <form action="{{ route('promotions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-3">
                        Gambar Promosi <span class="text-red-500">*</span>
                    </label>
                    
                    <!-- Image Preview -->
                    <div id="imagePreview" class="hidden mb-4">
                        <img id="preview" src="" alt="Preview" class="max-h-96 rounded-lg shadow-md mx-auto">
                    </div>

                    <!-- Upload Area -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 transition">
                        <input type="file" 
                               name="image" 
                               id="imageInput"
                               accept="image/*" 
                               class="hidden"
                               required
                               onchange="previewImage(event)">
                        
                        <label for="imageInput" class="cursor-pointer">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-lg font-medium text-gray-700 mb-2">Klik untuk upload gambar</p>
                            <p class="text-sm text-gray-500">PNG, JPG, JPEG (Max 2MB)</p>
                        </label>
                    </div>

                    @error('image')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-3">
                        💡 Tips: Gunakan gambar dengan resolusi tinggi dan desain menarik untuk promosi yang efektif
                    </p>
                </div>

                <!-- Hidden fields dengan nilai default -->
                <input type="hidden" name="title" value="Promosi Banner">
                <input type="hidden" name="description" value="Banner promosi">
                <input type="hidden" name="discount_type" value="percentage">
                <input type="hidden" name="discount_value" value="0">
                <input type="hidden" name="start_date" value="{{ date('Y-m-d') }}">
                <input type="hidden" name="end_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                <input type="hidden" name="is_active" value="1">

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold text-lg transition">
                        Upload Promosi
                    </button>
                    <a href="{{ route('promotions.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.classList.remove('hidden');
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection