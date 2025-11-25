@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-8 py-12 text-white">
                <div class="flex items-center gap-6">
                    <img src="{{ $user->avatar_url }}" alt="Avatar" class="w-32 h-32 rounded-full border-4 border-white shadow-lg">
                    <div>
                        <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                        <p class="text-blue-100 text-lg">{{ ucfirst($user->role) }}</p>
                        <p class="text-blue-100 mt-2">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="px-8 py-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Informasi Profile</h2>
                    <a href="{{ route('profile.edit') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
                        Edit Profile
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Nama Lengkap</label>
                        <p class="text-lg text-gray-900">{{ $user->name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                        <p class="text-lg text-gray-900">{{ $user->email }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">No. Telepon</label>
                        <p class="text-lg text-gray-900">{{ $user->phone ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Role</label>
                        <p class="text-lg text-gray-900">{{ ucfirst($user->role) }}</p>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Alamat</label>
                        <p class="text-lg text-gray-900">{{ $user->address ?? '-' }}</p>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Member Sejak</label>
                        <p class="text-lg text-gray-900">{{ $user->created_at->format('d F Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection