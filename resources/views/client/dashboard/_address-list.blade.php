@extends('client.dashboard.index')

@section('content')
    <div class="px-24 py-8">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">Daftar Alamat</h2>
            <a href="{{ route('dashboard.address.create') }}" class="px-4 py-2 bg-secondary text-white rounded-lg">
                + Tambah Alamat
            </a>
        </div>

        <div class="space-y-4">

            @foreach($addresses as $addr)
                <div class="p-4 bg-white shadow rounded-lg flex justify-between items-center">
                    <div>
                        <p class="font-medium">{{ $addr->address }}</p>
                        <p class="text-sm text-gray-500">{{ $addr->notes }}</p>

                        @if($addr->type === 'default')
                            <span class="text-xs px-2 py-1 bg-secondary text-white rounded">Alamat Utama</span>
                        @endif
                    </div>

                    <div class="flex gap-2">
{{--                        @if($addr->type !== 'default')--}}
{{--                            <form action="{{ route('dashboard.address.default', $addr->id) }}" method="POST">--}}
{{--                                @csrf--}}
{{--                                @method('PUT')--}}
{{--                                <button class="text-sm px-3 py-1 border rounded hover:bg-gray-200">--}}
{{--                                    Jadikan Utama--}}
{{--                                </button>--}}
{{--                            </form>--}}
{{--                        @endif--}}

                        <a href="{{ route('dashboard.address.edit', $addr->id) }}"
                           class="text-sm px-3 py-1 border border-secondary text-secondary rounded hover:bg-secondary hover:text-white">
                            Edit
                        </a>

                        <form action="{{ route('dashboard.address.delete', $addr->id) }}" method="POST"
                              onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm px-3 py-1 bg-red-500 text-white rounded">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

@endsection
