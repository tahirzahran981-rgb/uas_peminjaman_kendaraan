<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Log Transaksi Peminjaman</h2></x-slot>
    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <div class="mb-6"><a href="{{ route('peminjaman.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow">+ Ajukan Peminjaman</a></div>
        @if(session('success'))<div class="bg-green-100 border text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>@endif
        <table class="w-full text-left border-collapse shadow sm:rounded-lg overflow-hidden">
            <thead><tr class="bg-gray-800 text-white"><th class="p-3">Nama Peminjam</th><th class="p-3">Kendaraan</th><th class="p-3">Plat Nomor</th><th class="p-3">Tanggal Pinjam</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-gray-200 bg-gray-50">
                @foreach($peminjamans as $p)
                <tr>
                    <td class="p-3 font-medium text-gray-900">{{ $p->user->name }}</td>
                    <td class="p-3 text-gray-700">{{ $p->kendaraan->nama_kendaraan }}</td>
                    <td class="p-3 text-gray-600">{{ $p->kendaraan->plat_nomor }}</td>
                    <td class="p-3 text-gray-600">{{ $p->tanggal_pinjam }}</td>
                    <td class="p-3"><span class="px-2 py-1 rounded text-xs font-bold {{ $p->status_kembali == 'Dipinjam' ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800' }}">{{ $p->status_kembali }}</span></td>
                    <td class="p-3">
                        @if($p->status_kembali == 'Dipinjam')
                        <form action="{{ route('peminjaman.update', $p->id) }}" method="POST">@csrf @method('PUT')<button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded shadow">Kembalikan</button></form>
                        @else <span class="text-gray-400 text-xs">Selesai</span> @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div></div></div>
</x-app-layout>