<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Teko:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body, html, .bg-gray-100 {
            background-color: #050505 !important; 
            font-family: 'Rajdhani', sans-serif !important;
            color: #ffffff !important;
        }
        
        nav.bg-white { background-color: #0a0a0a !important; border-bottom: 1px solid #222 !important; }
        nav .text-gray-500, nav .text-gray-800 { color: #e5e5e5 !important; }
        header.bg-white { display: none !important; } 

        .f1-title { font-family: 'Teko', sans-serif; }
        
        .f1-card {
            background: linear-gradient(90deg, rgba(20,20,20,0.95) 0%, rgba(5,5,5,0.95) 100%);
            border: 1px solid rgba(255,255,255,0.05); transform: skewX(-4deg); transition: all 0.2s ease-out;
        }
        
        .f1-card-inner { transform: skewX(4deg); }
        .f1-card:hover { border-color: var(--team-color); }

        .rank-number {
            font-family: 'Teko', sans-serif; font-size: 4rem; line-height: 0.8;
            background: linear-gradient(180deg, #ffffff 0%, #333333 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; opacity: 0.8;
        }

        .sortable-ghost { opacity: 0.2; filter: grayscale(100%); }
        .sortable-drag {
            box-shadow: -20px 20px 50px rgba(0,0,0,0.9), -5px 0 25px var(--team-color) !important;
            transform: skewX(-4deg) scale(1.06) rotate(-2deg) !important; cursor: grabbing !important;
        }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #050505; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #E2001A; }

        .modal-open { animation: modalIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .modal-close { animation: modalOut 0.2s ease-in forwards; }
        @keyframes modalIn { from { opacity: 0; transform: scale(0.95) translateY(10px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        @keyframes modalOut { from { opacity: 1; transform: scale(1) translateY(0); } to { opacity: 0; transform: scale(0.95) translateY(10px); } }
    </style>

    @php
        $teamColors = [
            'McLaren' => '#FF8000', 'Ferrari' => '#E8002D', 'Red Bull Racing' => '#3671C6',
            'Mercedes' => '#27F4D2', 'Aston Martin' => '#229971', 'Alpine' => '#FF87BC',
            'Haas' => '#EAEAEA', 'Racing Bulls' => '#6692FF', 'Williams' => '#00A0DE',
            'Audi' => '#E2001A', 'Cadillac' => '#D4AF37',
        ];
    @endphp

    <div class="fixed top-0 left-0 w-full h-full pointer-events-none" style="z-index: -10; background-color: #050505; background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px); background-size: 50px 50px;">
        <div class="absolute inset-0" style="background: radial-gradient(circle at 50% -10%, rgba(226, 0, 26, 0.15) 0%, transparent 70%);"></div>
    </div>

    <div class="pt-8 pb-32 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto relative z-10">
        <div class="border-b border-gray-800 pb-6 mb-8 flex justify-between items-end">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <span class="w-3 h-3 rounded-full bg-red-600 animate-pulse shadow-[0_0_12px_#dc2626]"></span>
                    <span class="text-red-500 font-bold tracking-[0.3em] text-sm uppercase">2026 Grid Configuration</span>
                </div>
                <h1 class="f1-title text-6xl md:text-8xl font-black text-white leading-none tracking-wide mt-2">
                    LIVERY <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-red-700">RANKER</span>
                </h1>
                <p class="text-gray-400 text-lg font-medium tracking-[0.1em] uppercase pb-2">Click card for driver data // Drag to auto-save telemetry</p>
            </div>
            
            <div id="auto-save-toast" class="hidden flex items-center gap-3 bg-black/80 border border-gray-700 px-4 py-2 rounded-lg backdrop-blur-md shadow-lg transition-all duration-300">
                <div id="save-spinner" class="hidden">
                    <svg class="animate-spin h-5 w-5 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </div>
                <div id="save-check" class="hidden text-emerald-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <span id="save-text" class="f1-title text-xl tracking-widest text-gray-300 mt-1">SYNCING...</span>
            </div>
        </div>

        <ul id="sortable-list" class="space-y-4 flex flex-col" style="counter-reset: rank-counter;">
            @foreach($teams as $team)
                @php 
                    $color = $teamColors[$team->name] ?? '#888888'; 
                    // Kinukuha natin yung image url kapag meron
                    $imageUrl = $team->livery_image_path ? asset('storage/' . $team->livery_image_path) : '';
                @endphp
                
                <li data-id="{{ $team->id }}" 
                    onclick="openDriverModal('{{ addslashes($team->name) }}', '{{ $color }}', '{{ $imageUrl }}')"
                    class="f1-card relative border border-gray-800 rounded-2xl cursor-pointer p-4 overflow-hidden flex items-center transition-all hover:-translate-y-0.5"
                    style="--team-color: {{ $color }}; border-left-width: 6px; border-left-color: {{ $color }};"
                >
                    <div class="flex-grow flex items-center gap-4 md:gap-6 f1-card-inner">
                        <div class="w-12 md:w-16 flex justify-center items-center">
                            <span class="rank-number before:content-[counter(rank-counter)]" style="counter-increment: rank-counter;"></span>
                        </div>

                        <div class="w-28 h-16 md:w-32 md:h-20 bg-black/50 border border-gray-700 rounded-xl overflow-hidden flex items-center justify-center shadow-inner relative transition-colors group-hover:border-[var(--team-color)]/50">
                            @if($team->livery_image_path)
                                <img src="{{ asset('storage/' . $team->livery_image_path) }}" alt="{{ $team->name }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-10 h-10 text-gray-700 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            @endif
                        </div>
                        
                        <div class="flex-grow">
                            <h3 class="f1-title text-3xl md:text-4xl text-white tracking-widest uppercase leading-none group-hover:text-white transition-colors">{{ $team->name }}</h3>
                            <div class="flex items-center gap-2 mt-1 md:mt-2">
                                <span class="w-2 h-2 rounded-full" style="background-color: {{ $color }}; box-shadow: 0 0 8px {{ $color }};"></span>
                                <p class="text-xs md:text-sm text-gray-400 font-semibold tracking-[0.15em] uppercase">
                                    {{ $team->drivers->pluck('name')->join(' // ') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="text-gray-500 hover:text-white transition-colors cursor-grab drag-handle relative z-30 ml-4 p-2" onclick="event.stopPropagation()">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path></svg>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    <div id="driver-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 md:p-6 hidden">
        <div class="absolute inset-0 bg-black/90 backdrop-blur-md cursor-pointer" onclick="closeDriverModal()"></div>
        
        <div id="modal-box" class="relative bg-[#0d0d0d] border border-gray-700 w-full max-w-5xl rounded-3xl shadow-[0_0_80px_rgba(0,0,0,1)] flex flex-col max-h-[95vh] overflow-hidden">
            
            <div id="modal-header" class="px-6 py-5 md:px-8 border-b border-gray-800 flex justify-between items-center bg-[#050505] shrink-0" style="border-top-width: 6px; border-top-color: #fff;">
                <h2 id="modal-team-name" class="f1-title text-4xl md:text-5xl text-white tracking-widest uppercase m-0 leading-none">TEAM NAME</h2>
                <button onclick="closeDriverModal()" class="text-gray-500 hover:text-white transition-colors relative z-[110]">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

           <div class="w-full h-32 md:h-44 bg-[#111] relative border-b border-gray-800 shrink-0 flex items-center justify-center overflow-hidden">
                <div id="modal-car-glow" class="absolute inset-0 opacity-20 transition-all duration-500" style="background: radial-gradient(circle, #fff 0%, transparent 70%);"></div>
                <img id="modal-car-img" src="" class="h-[85%] md:h-[100%] object-contain relative z-10 drop-shadow-2xl transition-transform duration-500 hover:scale-105" style="display: none;">
                <div id="modal-car-placeholder" class="text-gray-700 f1-title text-3xl tracking-widest relative z-10 hidden flex-col items-center gap-2">
                    <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>LIVERY NOT FOUND</span>
                </div>
            </div>
            
            <div class="p-4 md:p-8 bg-[#0d0d0d] flex-1 min-h-0 overflow-y-auto">
                <div id="modal-drivers-container" class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                    </div>
            </div>
            
            <div class="px-8 py-4 border-t border-gray-800 bg-[#050505] text-right shrink-0">
                <span class="text-xs text-gray-500 tracking-[0.2em] uppercase">FIA Official Telemetry Database // 2026</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <script>
        const driverDb = {
            'McLaren': [
                { name: 'Lando Norris', num: '4', champ: '0', wins: '3+', podiums: '25+', poles: '3+', fastLaps: '8+' },
                { name: 'Oscar Piastri', num: '81', champ: '0', wins: '2+', podiums: '12+', poles: '0+', fastLaps: '2+' }
            ],
            'Ferrari': [
                { name: 'Charles Leclerc', num: '16', champ: '0', wins: '7+', podiums: '35+', poles: '23+', fastLaps: '10+' },
                { name: 'Lewis Hamilton', num: '44', champ: '7', wins: '105+', podiums: '197+', poles: '104+', fastLaps: '66+' }
            ],
            'Red Bull Racing': [
                { name: 'Max Verstappen', num: '1', champ: '3+', wins: '60+', podiums: '105+', poles: '39+', fastLaps: '33+' },
                { name: 'Isack Hadjar', num: '30', champ: '0', wins: '0', podiums: '0', poles: '0', fastLaps: '0' }
            ],
            'Mercedes': [
                { name: 'George Russell', num: '63', champ: '0', wins: '2+', podiums: '15+', poles: '2+', fastLaps: '7+' },
                { name: 'Kimi Antonelli', num: '12', champ: '0', wins: '0', podiums: '0', poles: '0', fastLaps: '0' }
            ],
            'Aston Martin': [
                { name: 'Fernando Alonso', num: '14', champ: '2', wins: '32+', podiums: '106+', poles: '22', fastLaps: '24' },
                { name: 'Lance Stroll', num: '18', champ: '0', wins: '0', podiums: '3', poles: '1', fastLaps: '0' }
            ],
            'Alpine': [
                { name: 'Pierre Gasly', num: '10', champ: '0', wins: '1+', podiums: '4+', poles: '0', fastLaps: '3+' },
                { name: 'Franco Colapinto', num: '43', champ: '0', wins: '0', podiums: '0', poles: '0', fastLaps: '0' }
            ],
            'Haas': [
                { name: 'Esteban Ocon', num: '31', champ: '0', wins: '1+', podiums: '3+', poles: '0', fastLaps: '0' },
                { name: 'Oliver Bearman', num: '87', champ: '0', wins: '0', podiums: '0', poles: '0', fastLaps: '0' }
            ],
            'Racing Bulls': [
                { name: 'Liam Lawson', num: '30', champ: '0', wins: '0', podiums: '0', poles: '0', fastLaps: '0' },
                { name: 'Arvid Lindblad', num: '?', champ: '0', wins: '0', podiums: '0', poles: '0', fastLaps: '0' }
            ],
            'Williams': [
                { name: 'Carlos Sainz', num: '55', champ: '0', wins: '3+', podiums: '20+', poles: '5+', fastLaps: '3+' },
                { name: 'Alex Albon', num: '23', champ: '0', wins: '0', podiums: '2', poles: '0', fastLaps: '0' }
            ],
            'Audi': [
                { name: 'Nico Hülkenberg', num: '27', champ: '0', wins: '0', podiums: '0', poles: '1', fastLaps: '2' },
                { name: 'Gabriel Bortoleto', num: '?', champ: '0', wins: '0', podiums: '0', poles: '0', fastLaps: '0' }
            ],
            'Cadillac': [
                { name: 'Sergio Pérez', num: '11', champ: '0', wins: '6+', podiums: '35+', poles: '3+', fastLaps: '11+' },
                { name: 'Valtteri Bottas', num: '77', champ: '0', wins: '10', podiums: '67', poles: '20', fastLaps: '19' }
            ]
        };

        const modal = document.getElementById('driver-modal');
        const modalBox = document.getElementById('modal-box');
        const modalTeamName = document.getElementById('modal-team-name');
        const modalHeader = document.getElementById('modal-header');
        const driverContainer = document.getElementById('modal-drivers-container');
        
        // Element variables para sa car image sa modal
        const modalCarImg = document.getElementById('modal-car-img');
        const modalCarPlaceholder = document.getElementById('modal-car-placeholder');
        const modalCarGlow = document.getElementById('modal-car-glow');

        // Idinagdag natin ang 'carImage' parameter
        function openDriverModal(teamName, teamColor, carImage) {
            modalTeamName.innerText = teamName + " TELEMETRY";
            modalHeader.style.borderTopColor = teamColor;
            modalCarGlow.style.background = `radial-gradient(circle, ${teamColor} 0%, transparent 70%)`;
            
            // Logic para ipalabas yung sasakyan sa loob ng modal
            if(carImage && carImage.trim() !== '') {
                modalCarImg.src = carImage;
                modalCarImg.style.display = 'block';
                modalCarPlaceholder.style.display = 'none';
            } else {
                modalCarImg.style.display = 'none';
                modalCarPlaceholder.style.display = 'flex';
            }

            driverContainer.innerHTML = '';
            const drivers = driverDb[teamName] || [];
            
            drivers.forEach(d => {
                // Formatting name para hanapin yung image sa folder (e.g. "max_verstappen")
                const driverSlug = d.name.toLowerCase().replace(/\s+/g, '_');
                
                // Magic Fallback URL kapag walang picture
                const fallbackAvatar = `https://ui-avatars.com/api/?name=${d.name.replace(' ', '+')}&background=151515&color=ffffff&size=150&font-size=0.33`;

                driverContainer.innerHTML += `
                    <div class="bg-[#151515] border border-gray-800 rounded-2xl p-5 md:p-6 relative overflow-hidden group shadow-lg">
                        <div class="absolute -top-4 -right-2 p-4 opacity-[0.03] group-hover:opacity-10 transition-opacity pointer-events-none">
                            <span class="f1-title text-9xl text-white">${d.num}</span>
                        </div>
                        <div class="relative z-10">
                            
                            <div class="flex items-center gap-4 md:gap-5 mb-6 border-b border-gray-800/50 pb-5">
                                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full border-[3px] overflow-hidden shrink-0 bg-[#0d0d0d] shadow-lg" style="border-color: ${teamColor};">
                                    <img src="/storage/drivers/${driverSlug}.png" onerror="this.src='${fallbackAvatar}'" alt="${d.name}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="text-gray-500 text-xs tracking-[0.2em] uppercase mb-1">Driver ${d.num}</h4>
                                    <h3 class="f1-title text-3xl md:text-5xl text-white tracking-widest leading-none uppercase m-0">${d.name}</h3>
                                </div>
                            </div>
                            
                            <ul class="space-y-3 md:space-y-4 f1-title text-xl md:text-2xl tracking-wide">
                                <li class="flex justify-between items-center border-b border-gray-800/50 pb-2">
                                    <span class="text-gray-400">CHAMPIONSHIPS</span>
                                    <span class="font-bold text-yellow-500">${d.champ}</span>
                                </li>
                                <li class="flex justify-between items-center border-b border-gray-800/50 pb-2">
                                    <span class="text-gray-400">GRAND PRIX WINS</span>
                                    <span class="font-bold text-emerald-400">${d.wins}</span>
                                </li>
                                <li class="flex justify-between items-center border-b border-gray-800/50 pb-2">
                                    <span class="text-gray-400">PODIUMS</span>
                                    <span class="font-bold text-gray-200">${d.podiums}</span>
                                </li>
                                <li class="flex justify-between items-center border-b border-gray-800/50 pb-2">
                                    <span class="text-gray-400">POLE POSITIONS</span>
                                    <span class="font-bold text-gray-200">${d.poles}</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-gray-400">FASTEST LAPS</span>
                                    <span class="font-bold text-gray-200">${d.fastLaps}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                `;
            });

            modal.classList.remove('hidden');
            modalBox.classList.remove('modal-close');
            modalBox.classList.add('modal-open');
        }

        function closeDriverModal() {
            modalBox.classList.remove('modal-open');
            modalBox.classList.add('modal-close');
            setTimeout(() => { modal.classList.add('hidden'); }, 200);
        }

        // Isara din ang modal kapag pinindot ang Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape" && !modal.classList.contains('hidden')) {
                closeDriverModal();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            var el = document.getElementById('sortable-list');
            var toast = document.getElementById('auto-save-toast');
            var spinner = document.getElementById('save-spinner');
            var check = document.getElementById('save-check');
            var text = document.getElementById('save-text');
            
            var sortable = Sortable.create(el, {
                animation: 250,
                easing: "cubic-bezier(0.2, 0, 0, 1)",
                ghostClass: 'sortable-ghost',
                dragClass: 'sortable-drag',
                handle: '.drag-handle', 
                
                onEnd: function (evt) {
                    if(evt.oldIndex === evt.newIndex) return;

                    let order = sortable.toArray(); 
                    
                    toast.classList.remove('hidden');
                    toast.classList.replace('border-gray-700', 'border-yellow-500/50');
                    spinner.classList.remove('hidden');
                    check.classList.add('hidden');
                    text.innerText = 'SYNCING...';
                    text.classList.replace('text-emerald-400', 'text-yellow-400');
                    
                    axios.defaults.headers.common['X-CSRF-TOKEN'] = '{{ csrf_token() }}';

                    axios.post('{{ route('rankings.store') }}', { rankings: order })
                    .then(function (response) {
                        spinner.classList.add('hidden');
                        check.classList.remove('hidden');
                        text.innerText = 'GRID SECURED';
                        text.classList.replace('text-yellow-400', 'text-emerald-400');
                        toast.classList.replace('border-yellow-500/50', 'border-emerald-500/50');
                        setTimeout(() => { toast.classList.add('hidden'); }, 2000);
                    })
                    .catch(function (error) {
                        console.error(error);
                        spinner.classList.add('hidden');
                        text.innerText = 'ERROR!';
                        text.classList.replace('text-yellow-400', 'text-red-500');
                        toast.classList.replace('border-yellow-500/50', 'border-red-500/50');
                    });
                }
            });
        });
    </script>
</x-app-layout>