@extends('admin.adminLayout')

@section('content')

<h1 class="text-2xl font-semibold mb-6 text-gray-800">Profil Admin</h1>

<div class="bg-white shadow rounded-xl p-6">

    <p class="text-gray-700 mb-4"><strong>Nama:</strong> {{ auth()->user()->name }}</p>
    <p class="text-gray-700"><strong>Email:</strong> {{ auth()->user()->email }}</p>

</div>

@endsection
