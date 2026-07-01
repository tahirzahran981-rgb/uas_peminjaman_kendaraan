<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Formulir Peminjaman Baru</h2></x-slot>
    <div class="py-12"><div class="max-w-xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">@csrf
            <div><label class="block text-sm font-medium text-gray-700">Pilih Kendaraan (Tersedia)</label>
                <select name="kendaraan_id" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm">
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach($kendaraans as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kendaraan }} ({{ $k->plat_nomor }})</option>
                    @endforeach
                </select>
            </div>
            <div><label class="block text-sm font-medium text-gray-700">Tanggal Mulai Pinjam</label><input type="date" name="tanggal_pinjam" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm"></div>
            <div class="flex gap-2"><button type="submit" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700">Konfirmasi Pinjam</button><a href="{{ route('peminjaman.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded shadow">Batal</a></div>
        </form>
    </div></div></div>
</x-app-layout>