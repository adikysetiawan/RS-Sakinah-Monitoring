<x-app-layout>
    @php
        $totalBeds = \App\Models\Bed::count();
        $totalAvailable = \App\Models\Bed::where('status', 'kosong')->count();
        $totalOccupied = \App\Models\Bed::where('status', 'terisi')->count();

        $classes = \App\Models\RoomClass::orderBy('name')->get();
        $selectedClass = request('class');
        $bedsQuery = \App\Models\Bed::with('roomClass');
        if ($selectedClass) {
            $bedsQuery->whereHas('roomClass', function($q) use ($selectedClass) {
                $q->where('name', $selectedClass);
            });
        }
        $beds = $bedsQuery->orderBy('id')->get();
    @endphp

    <x-slot name="header">
        <div class="w-full bg-white">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-[#00BBA7] text-white flex items-center justify-center shadow-[0_12px_24px_-10px_rgba(0,187,167,0.6)]">
                        <!-- Heartbeat icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 13c1.5-4 6-7 9-7s7.5 3 9 7"></path>
                            <path d="M3 13h4l2 3 3-6 2 3h7"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-extrabold text-slate-900 leading-tight">Admin Dashboard</h2>
                        <p class="text-[#00BBA7] text-sm font-medium">Manajemen Ketersediaan Kamar</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('tv.display') }}" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow-[0_8px_20px_-10px_rgba(37,99,235,0.6)]" wire:navigate>
                        Lihat TV Display
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold shadow-[0_8px_20px_-10px_rgba(225,29,72,0.6)]">Logout</button>
                    </form>
                </div>
            </div>
            <div class="w-full h-1" style="background-color:#00BBA7"></div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <!-- Counters -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Total Bed -->
                <div class="relative bg-white rounded-2xl p-6 shadow-[0_12px_40px_-20px_rgba(2,6,23,0.25)]">
                    <div class="absolute left-0 top-2 bottom-2 w-1.5 bg-sky-500 rounded-l-2xl"></div>
                    <p class="text-slate-600 text-sm font-semibold">Total Bed</p>
                    <p class="text-4xl font-extrabold text-slate-900 mt-2">{{ $totalBeds }}</p>
                </div>
                <!-- Bed Kosong -->
                <div class="relative bg-white rounded-2xl p-6 shadow-[0_12px_40px_-20px_rgba(2,6,23,0.25)]">
                    <div class="absolute left-0 top-2 bottom-2 w-1.5 bg-emerald-500 rounded-l-2xl"></div>
                    <p class="text-slate-600 text-sm font-semibold">Bed Kosong</p>
                    <p class="text-4xl font-extrabold text-emerald-700 mt-2">{{ $totalAvailable }}</p>
                </div>
                <!-- Bed Terisi -->
                <div class="relative bg-white rounded-2xl p-6 shadow-[0_12px_40px_-20px_rgba(2,6,23,0.25)]">
                    <div class="absolute left-0 top-2 bottom-2 w-1.5 bg-rose-500 rounded-l-2xl"></div>
                    <p class="text-slate-600 text-sm font-semibold">Bed Terisi</p>
                    <p class="text-4xl font-extrabold text-rose-600 mt-2">{{ $totalOccupied }}</p>
                </div>
            </div>

            <!-- Filter Chips -->
            <div class="bg-white rounded-2xl ring-1 ring-slate-100 p-6 shadow-[0_12px_40px_-20px_rgba(2,6,23,0.25)] mb-6">
                <p class="text-slate-800 font-semibold mb-4">Filter Kelas Kamar</p>
                <div class="flex flex-wrap gap-2">
                    @php $active = $selectedClass === null; @endphp
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $active ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">ALL</a>
                    @foreach($classes as $cls)
                        @php $active = $selectedClass === $cls->name; @endphp
                        <a href="{{ route('dashboard', ['class' => $cls->name]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $active ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $cls->name }}</a>
                    @endforeach
                </div>
            </div>

            <!-- Create Bed (simple form) -->
            <div class="bg-white rounded-2xl ring-1 ring-slate-100 p-6 shadow-[0_12px_40px_-20px_rgba(2,6,23,0.25)] mb-6">
                <h3 class="text-slate-900 font-semibold mb-4">Tambah Bed</h3>
                <form method="POST" action="{{ route('beds.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kelas</label>
                        <select name="room_class_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5">
                            <option value="">Pilih Kelas</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Bed</label>
                        <input name="bed_number" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5" placeholder="VVIP-01" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
                        <select name="status" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5">
                            <option value="kosong">Kosong</option>
                            <option value="terisi">Terisi</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Pasien</label>
                        <input name="patient_name" class="w-full rounded-xl border border-slate-200 px-3 py-2.5" placeholder="-" />
                    </div>
                    <div class="md:col-span-5 text-right">
                        <button class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow-[0_8px_20px_-10px_rgba(16,185,129,0.6)]">Simpan</button>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-[0_24px_60px_-30px_rgba(2,6,23,0.25)] ring-1 ring-slate-100">
                <div class="bg-emerald-700 text-white px-6 py-3 font-semibold flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 7h18v2H3zM3 11h18v2H3zM3 15h18v2H3z"/></svg>
                    Master Data Kamar
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500">Kelas Kamar</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500">Nomor Bed</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500">Nama Pasien</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($beds as $i => $bed)
                                @php
                                    $status = $bed->status ?? '-';
                                    $isEmpty = $status === 'kosong';
                                    $badgeClass = $isEmpty ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-100';
                                    $badgeDot = $isEmpty ? 'bg-emerald-500' : 'bg-rose-500';
                                @endphp
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-6 py-3 text-sm text-slate-600">{{ $i + 1 }}</td>
                                    <td class="px-6 py-3 text-sm">
                                        <span class="px-3 py-1 rounded-full text-sky-700 bg-sky-50 ring-1 ring-sky-100 text-xs font-semibold">{{ $bed->roomClass->name ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-slate-700">{{ $bed->bed_number ?? $bed->number ?? 'VVIP-01' }}</td>
                                    <td class="px-6 py-3 text-sm">
                                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full {{ $badgeClass }} text-xs font-semibold">
                                            <span class="w-2 h-2 rounded-full {{ $badgeDot }}"></span>
                                            {{ $isEmpty ? 'Kosong' : 'Terisi' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-sm text-slate-700">{{ $bed->patient_name ?? '-' }}</td>
                                    <td class="px-6 py-3 text-sm space-x-2">
                                        <details>
                                            <summary class="cursor-pointer inline-flex px-3 py-1.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-[0_8px_20px_-10px_rgba(37,99,235,0.6)]">Edit</summary>
                                            <form method="POST" action="{{ route('beds.update', $bed->id) }}" class="mt-3 grid grid-cols-1 md:grid-cols-5 gap-2">
                                                @csrf
                                                @method('PUT')
                                                <div>
                                                    <select name="room_class_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5">
                                                        @foreach($classes as $cls)
                                                            <option value="{{ $cls->id }}" @selected(($bed->room_class_id ?? null) == $cls->id)>{{ $cls->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <input name="bed_number" value="{{ $bed->bed_number }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5" />
                                                </div>
                                                <div>
                                                    <select name="status" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5">
                                                        <option value="kosong" @selected(($bed->status ?? '')==='kosong')>Kosong</option>
                                                        <option value="terisi" @selected(($bed->status ?? '')==='terisi')>Terisi</option>
                                                    </select>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <input name="patient_name" value="{{ $bed->patient_name }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5" />
                                                </div>
                                                <div class="md:col-span-5 text-right">
                                                    <button class="px-3 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">Update</button>
                                                </div>
                                            </form>
                                        </details>
                                        <form method="POST" action="{{ route('beds.destroy', $bed->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1.5 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">Hapus</button>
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
