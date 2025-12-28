<div wire:poll.5s class="tv-root min-h-screen bg-white flex flex-col text-slate-800 selection:bg-emerald-100 overflow-y-auto">
    
    <div class="w-full max-w-[1920px] mx-auto px-8 mt-6">
        <header class="bg-white p-6 flex justify-between items-center rounded-3xl shadow-[0_24px_80px_-30px_rgba(2,6,23,0.35)] ring-1 ring-slate-100 w-full">
        <div class="flex items-center gap-5">
            <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl shadow-lg shadow-emerald-200 flex items-center justify-center text-white font-black text-2xl">
                RS
            </div>
            <div>
                <h1 class="text-3xl font-bold text-slate-900 tracking-tight">RS SAKINAH MOJOKERTO</h1>
                <p class="text-slate-500 font-medium text-sm mt-0.5 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Informasi Ketersediaan Kamar Rawat Inap
                </p>
            </div>
        </div>
        
        <div class="text-right">
            <div class="text-4xl font-black text-slate-800 tracking-tight leading-none" id="clock" wire:ignore>00:00:00</div>
            <div class="text-slate-500 font-medium mt-1 text-sm bg-slate-100 px-3 py-1 rounded-full inline-block">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
        </header>
    </div>

    <main class="flex-1 p-8 w-full max-w-[1920px] mx-auto flex flex-col gap-8"> 
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Kamar Tersedia -->
            <div class="rounded-3xl p-6 shadow-[0_24px_60px_-30px_rgba(2,6,23,0.45)] bg-gradient-to-b from-emerald-50 to-teal-50 ring-1 ring-emerald-100">
                <p class="text-emerald-700 text-xs font-semibold tracking-wider">Total Kamar Tersedia</p>
                <p class="text-4xl md:text-5xl font-extrabold text-slate-900 mt-2">{{ $summary['available'] }}<span class="text-lg font-semibold text-slate-500"> Kamar</span></p>
            </div>

            <!-- Total Kapasitas -->
            <div class="rounded-3xl p-6 shadow-[0_24px_60px_-30px_rgba(2,6,23,0.45)] bg-gradient-to-b from-indigo-50 to-slate-50 ring-1 ring-indigo-100">
                <p class="text-indigo-700 text-xs font-semibold tracking-wider">Total Kapasitas</p>
                <p class="text-4xl md:text-5xl font-extrabold text-slate-900 mt-2">{{ $summary['total'] }}<span class="text-lg font-semibold text-slate-500"> Kamar</span></p>
            </div>

            <!-- Tingkat Okupansi -->
            <div class="rounded-3xl p-6 shadow-[0_24px_60px_-30px_rgba(2,6,23,0.45)] bg-gradient-to-b from-green-50 to-emerald-50 ring-1 ring-emerald-100">
                <p class="text-emerald-700 text-xs font-semibold tracking-wider">Tingkat Okupansi</p>
                <p class="text-4xl md:text-5xl font-extrabold text-slate-900 mt-2">{{ $summary['rate'] }}<span class="text-lg font-semibold text-slate-500">%</span></p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 w-full">
            
            @foreach($rooms as $room)
                @php
                    $isFull = $room->available_beds == 0;
                    $percentage = ($room->total_capacity > 0) 
                        ? ($room->available_beds / $room->total_capacity) * 100 
                        : 0;
                    $isLimited = !$isFull && $percentage <= 20; // terbatas <=20%

                    // Palet warna per status (mendekati Figma)
                    if ($isFull) {
                        $cardClass = 'bg-red-50 ring-1 ring-red-100';
                        $numberColor = 'text-red-600';
                        $iconBg = 'bg-emerald-100 text-emerald-600';
                        $barColor = 'bg-red-500';
                        $chipText = 'text-red-600';
                        $chipRing = 'ring-red-100';
                        $chipLabel = 'Penuh';
                    } elseif ($isLimited) {
                        $cardClass = 'bg-amber-50 ring-1 ring-amber-100';
                        $numberColor = 'text-amber-600';
                        $iconBg = 'bg-emerald-100 text-emerald-600';
                        $barColor = 'bg-amber-400';
                        $chipText = 'text-amber-600';
                        $chipRing = 'ring-amber-100';
                        $chipLabel = 'Terbatas';
                    } else {
                        $cardClass = 'bg-emerald-50 ring-1 ring-emerald-100';
                        $numberColor = 'text-emerald-600';
                        $iconBg = 'bg-emerald-100 text-emerald-600';
                        $barColor = 'bg-emerald-500';
                        $chipText = 'text-emerald-600';
                        $chipRing = 'ring-emerald-100';
                        $chipLabel = 'Tersedia';
                    }
                @endphp

                <div class="{{ $cardClass }} rounded-3xl p-6 shadow-[0_20px_50px_-25px_rgba(2,6,23,0.35)] ring-1 ring-white/60 flex flex-col justify-between h-auto min-h-[240px] relative overflow-hidden group">

                    <div class="flex justify-between items-start pl-2 mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl {{ $iconBg }} flex items-center justify-center shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 4v16"></path><path d="M2 8h18a2 2 0 0 1 2 2v10"></path><path d="M2 17h20"></path><path d="M6 8v9"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-slate-800 leading-tight group-hover:text-emerald-700 transition-colors">{{ $room->name }}</h2>
                                <span class="text-[11px] text-slate-400 font-medium tracking-wide">Ruang Kelas</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-baseline pl-2 gap-2">
                        <span class="text-7xl font-extrabold {{ $numberColor }} tracking-tight">
                            {{ $room->available_beds }}
                        </span>
                    </div>
                    <div class="pl-2 -mt-1">
                        <span class="room-subtext">dari {{ $room->total_capacity }} kamar</span>
                    </div>

                    <div class="mt-auto pl-2 pt-4">
                        <div class="w-full bg-slate-200 h-3 rounded-full overflow-hidden shadow-inner">
                            <div class="h-full rounded-full transition-all duration-1000 ease-out {{ $barColor }}" style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="mt-3">
                            <div class="status-chip w-full {{ $chipText }} font-semibold">{{ $chipLabel }}</div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </main>

    <section class="px-8 pb-8 w-full max-w-[1920px] mx-auto">
        <div class="bg-white rounded-3xl shadow-[0_24px_60px_-30px_rgba(2,6,23,0.35)] ring-1 ring-slate-100 px-6 md:px-10 py-6 text-center">
            <p class="text-slate-700 font-semibold">Informasi ketersediaan kamar diperbarui secara real-time</p>
            <p class="text-slate-500 mt-1">Untuk reservasi dan informasi lebih lanjut, hubungi: <span class="text-emerald-600 font-semibold">(0321) 123-4567</span></p>
        </div>
    </section>

    <script>
        (function(){
            try {
                if (window._tvClockInterval) { clearInterval(window._tvClockInterval); }
                const clockEl = document.getElementById('clock');
                const pad = (n) => n.toString().padStart(2, '0');
                const updateClock = () => {
                    if (!clockEl) return;
                    const now = new Date();
                    const txt = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
                    clockEl.textContent = txt;
                };
                updateClock();
                window._tvClockInterval = setInterval(updateClock, 1000);
            } catch(e) { /* no-op */ }
        })();
    </script>
    
    <style>
        @import url('https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800,900&display=swap');
        .tv-root, .tv-root * { font-family: 'Poppins', sans-serif !important; }
        .room-subtext {
            color: #364153;
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: 28px;
        }
        .status-chip {
            display: flex;
            padding: 5px 79px;
            justify-content: center;
            align-items: center;
            gap: 10px;
            align-self: stretch;
            width: 100%;
            border-radius: 10px;
            background: #FFF;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.10), 0 1px 2px -1px rgba(0, 0, 0, 0.10);
        }
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .animate-marquee {
            animation: marquee 30s linear infinite;
        }
        /* Hide scrollbar for cleaner look */
        ::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }
    </style>
</div>