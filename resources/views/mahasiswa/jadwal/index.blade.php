<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Jadwal Kuliah Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left">
                        <thead class="border-b bg-gray-100">
                            <tr>
                                <th class="p-4">Mata Kuliah</th>
                                <th class="p-4">Dosen</th>
                                <th class="p-4">Hari & Jam</th>
                                <th class="p-4">Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwals as $j)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-4 font-semibold">{{ $j->mata_kuliah }}</td>
                                <td class="p-4 text-gray-600">{{ $j->dosen }}</td>
                                <td class="p-4">{{ $j->hari }}, {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                                <td class="p-4"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $j->ruangan }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-10 text-center text-gray-500 italic">Jadwal belum tersedia.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
