<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kendaraan Baru</h2></x-slot>
    <div class="py-12"><div class="max-w-xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <form action="{{ route('kendaraan.store') }}" method="POST" class="space-y-4">@csrf
            <div><label class="block text-sm font-medium text-gray-700">Nama Kendaraan</label><input type="text" name="nama_kendaraan" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm"></div>
            <div><label class="block text-sm font-medium text-gray-700">Plat Nomor</label><input type="text" name="plat_nomor" required class="w-full mt-1 border-gray-300 rounded-md shadow-sm"></div>
            <div class="flex gap-2"><button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow">Simpan</button><a href="{{ route('kendaraan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded shadow">Batal</a></div>
        </form>
    </div></div></div>
</x-app-layout>