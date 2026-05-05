@extends('layouts.buyer')
@section('content')
<div class="max-w-lg mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Profil Saya</h1>
    <form method="POST" action="{{ route('buyer.profile.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" value="{{ $user->email }}" class="w-full border rounded-lg px-3 py-2 bg-gray-50" disabled>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="alamat" rows="2" class="w-full border rounded-lg px-3 py-2">{{ old('alamat', $user->alamat) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">No. HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full border rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-orange-500 text-white py-3 rounded-xl font-bold hover:bg-orange-600">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection