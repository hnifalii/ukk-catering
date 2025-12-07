@extends('client.dashboard.index')

@section('content')
    <div class="px-24 py-8">

        <h2 class="text-xl font-semibold mb-4">Tambah Alamat Baru</h2>

        <form action="{{ route('dashboard.address.store') }}" method="POST" class="space-y-4 w-1/2">
            @csrf

            <div>
                <label>Alamat</label>
                <input type="text" name="address" class="w-full p-2 border rounded" required>
            </div>

            <div>
                <label>Catatan (opsional)</label>
                <input type="text" name="notes" class="w-full p-2 border rounded">
            </div>

            <button class="px-4 py-2 bg-secondary text-white rounded">Simpan</button>
        </form>

    </div>
@endsection
