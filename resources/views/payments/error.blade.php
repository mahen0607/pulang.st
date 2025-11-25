@extends('layouts.app')

@section('content')
<div class="container mx-auto text-center py-10">
    <h1 class="text-3xl font-bold text-red-600">❌ {{ $message }}</h1>
    <p class="mt-4">Coba lagi nanti atau hubungi admin.</p>
</div>
@endsection
