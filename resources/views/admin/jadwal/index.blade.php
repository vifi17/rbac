<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Jadwal Kuliah (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Form Input Jadwal -->
            <div class="bg-white p-6 mb-6 shadow-sm sm:rounded-lg">
                <h3 class="font-bold mb-4">Tambah Jadwal Baru</h3>
                <form action="{{ route('jadwal.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <input type="text" name="mata_kuliah" placeholder="Mata Kuliah" class="border-gray-300 rounded-md" required>
                        <input type="text" name="dosen" placeholder="Dosen Pengampu" class="border-gray-300 rounded-md" required>
                        <select name="hari" class="border-gray-300 rounded-md" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                        </select>
                        <input type="time" name="jam_mulai" class="border-gray-300 rounded-md" required>
                        <input type="time" name="jam_selesai" class="border-gray-300 rounded-md" required>
                        <input type="text" name="ruangan" placeholder="Ruangan (Mis: A.101)" class="border-gray-300 rounded-md" required>
                    </div>
                    <div class="mt-4">
                        <x-primary-button>Simpan Jadwal</x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Tabel Jadwal -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left">
                        <thead class="border-b bg-gray-50">
                            <tr>
                                <th class="p-3">Mata Kuliah</th>
                                <th class="p-3">Dosen</th>
                                <th class="p-3">Waktu</th>
                                <th class="p-3">Ruang</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadwals as $j)
                            <tr class="border-b">
                                <td class="p-3">{{ $j->mata_kuliah }}</td>
                                <td class="p-3">{{ $j->dosen }}</td>
                                <td class="p-3">{{ $j->hari }}, {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                                <td class="p-3">{{ $j->ruangan }}</td>
                                <td class="p-3">
                                    <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
