<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Daftar Kendaraan</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <a href="{{ route('kendaraan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">+ Tambah Kendaraan</a>
                    <form method="GET" action="{{ route('kendaraan.index') }}" class="flex gap-2">
                        <input type="text" name="search" placeholder="Cari kendaraan..." value="{{ request('search') }}" class="border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700">Cari</button>
                    </form>
                </div>
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
                @endif
                <table class="w-full text-left border-collapse shadow sm:rounded-lg overflow-hidden">
                    <thead>
                        <tr class="bg-gray-800 text-white"><th class="p-3">Nama Kendaraan</th><th class="p-3">Plat Nomor</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-gray-50">
                        @foreach($kendaraans as $k)
                        <tr>
                            <td class="p-3 font-medium text-gray-900">{{ $k->nama_kendaraan }}</td>
                            <td class="p-3 text-gray-600">{{ $k->plat_nomor }}</td>
                            <td class="p-3"><span class="px-2 py-1 rounded text-xs font-bold {{ $k->status == 'Tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $k->status }}</span></td>
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('kendaraan.edit', $k->id) }}" class="text-yellow-600 hover:text-yellow-900">Edit</a>
                                <form action="{{ route('kendaraan.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-900">Hapus</button></form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>