@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Daftar Promosi</h1>
        <a href="{{ route('promotions.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
            Tambah Promosi
        </a>
    </div>
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($promotions as $promotion)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if($promotion->image)
            <img src="{{ Storage::url($promotion->image) }}" alt="{{ $promotion->title }}" class="w-full h-48 object-cover">
            @else
            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                <span class="text-gray-400">No Image</span>
            </div>
            @endif
            
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-bold">{{ $promotion->title }}</h3>
                    <span class="px-2 py-1 text-xs rounded {{ $promotion->isCurrentlyActive() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $promotion->isCurrentlyActive() ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>
                
                <p class="text-gray-600 mb-3">{{ Str::limit($promotion->description, 100) }}</p>
                
                <div class="flex gap-2">
                    <a href="{{ route('promotions.edit', $promotion) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-center">
                        Edit
                    </a>
                    <form action="{{ route('promotions.destroy', $promotion) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-12">
            <p class="text-gray-500">Belum ada data promosi</p>
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $promotions->links() }}
    </div>
</div>
@endsection