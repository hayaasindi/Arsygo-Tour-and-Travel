<script>
function openHighlightModal(card) {
    document.getElementById('highlightModalImage').src = card.dataset.image;
    document.getElementById('highlightModalImage').alt = card.dataset.title;
    document.getElementById('highlightModalTitle').textContent = card.dataset.title;
    document.getElementById('highlightModalDesc').textContent = card.dataset.description;
    document.getElementById('highlightModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeHighlightModal() {
    document.getElementById('highlightModal').classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('highlightModal').addEventListener('click', function (e) {
        if (e.target === this) closeHighlightModal();
    });
});
</script>

@include('layout.header')
@vite(['resources/css/user/home.css','resources/js/home.js','resources/css/header.css']) 

<body class=" font-poppins">

    <!-- Header Kalender -->
    <div class="bg-[#ae5238] shadow-md mb-10">
        <div class="max-w-screen-xl mx-auto h-52 flex items-center px-6">
            <img src="{{ asset('img/calendar.png') }}" class="w-10 h-10 mr-3 mt-15" alt="Calendar Icon">
            <h1 class="text-2xl mt-15 font-bold text-white">Kalender Kegiatan</h1>
        </div>
    </div>

    <div class="bg-gray-100 min-h-screen max-w-full py-10">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Subtitle -->
            <h2 class="text-center text-xl font-bold text-gray-700 leading-snug mb-10">
                Dari belajar hingga berpetualang, ArsyGo <br>
                selalu hadir menemani setiap langkahmu.
            </h2>

            <!-- Content Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Daftar Event (kiri & tengah) -->
                <div class="md:col-span-2 space-y-6 ">
                    @foreach($events->groupBy('month') as $month => $monthEvents)
                        <p class="text-sm text-gray-600 font-semibold border-b pb-2">{{ $month }}</p>

                        @foreach($monthEvents as $event)
                        <div class="flex gap-2 pb-4 border-b">
                            <!-- Gambar Event -->
                            <div class="w-48 h-52 rounded-md overflow-hidden">
                                @if($event->image)
                                    <img src="{{ asset('storage/'.$event->image) }}" class="w-full h-full object-cover" alt="Event">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-500">No Image</div>
                                @endif
                            </div>

                            <!-- Info Event -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $event->title }}</h3>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    <li class="flex items-center">
                                        <img src="{{ asset('img/cal.ico') }}" class="w-4 h-4 mr-2">{{ \Carbon\Carbon::parse($event->date)->format('d F Y') }}
                                    </li>
                                    <li class="flex items-center">
                                        <img src="{{ asset('img/money.ico') }}" class="w-4 h-4 mr-2">
                                        Rp.{{ number_format($event->price, 0, ',', '.') }}
                                    </li>
                                    <li class="flex items-center">
                                        <img src="{{ asset('img/time.ico') }}" class="w-4 h-4 mr-2">{{ $event->time }}
                                    </li>
                                    <li class="flex items-center">
                                        <img src="{{ asset('img/loc.ico') }}" class="w-4 h-4 mr-2">{{ $event->location }}
                                    </li>
                                    <li class="flex items-center text-red-500 font-semibold">
                                        <img src="{{ asset('img/kursi.ico') }}" class="w-4 h-4 mr-2">Sisa {{ $event->slots }} slot
                                    </li>
                                </ul>
                            </div>
                        </div>
                        @endforeach
                    @endforeach
                </div>

                <!-- Event Highlights (kanan) -->
<div class="space-y-6">

    <!-- Judul di atas container -->
    <h2 class="text-3xl font-bold text-center text-yellow-600">Event Highlights</h2>

    <!-- Container Grid -->
    <div class="grid grid-cols-1 gap-6">
        @foreach($highlights as $highlight)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden highlight-card"
            data-title="{{ $highlight->title }}"
            data-description="{{ $highlight->description }}"
            data-image="{{ asset('storage/'.$highlight->image) }}">
            <img src="{{ asset('storage/'.$highlight->image) }}" 
                alt="{{ $highlight->title }}" 
                class="w-full h-60 object-cover">
            <div class="p-4">
                <h3 class="text-lg font-bold text-gray-800 mb-2 text-center">
                    {{ $highlight->title }}
                </h3>
                {{-- Truncate 2 baris --}}
                <p class="text-gray-600 text-sm text-center line-clamp-2">
                    {{ $highlight->description }}
                </p>
                <div class="text-center mt-2">
                    <button 
                        onclick="openHighlightModal(this.closest('.highlight-card'))"
                        class="text-sm text-[#ae5238] font-semibold hover:underline">
                        View more →
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
                    
                    <!-- Modal Slider (satu aja untuk semua card) -->
                    <div id="highlightModal" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 px-4">
                        <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full overflow-hidden relative max-h-[90vh] flex flex-col">
                            
                            {{-- Tombol tutup --}}
                            <button onclick="closeHighlightModal()"
                                class="absolute top-3 right-4 text-White hover:text-gray-800 text-4xl font-bold leading-none z-10">
                                &times;
                            </button>

                            {{-- Gambar --}}
                            <div class="px-6 pt-6 pb-0 flex-shrink-0">
                                <img id="highlightModalImage" src="" alt="" 
                                    class="w-80 h-56 mx-auto block object-cover rounded-2xl">
                            </div>

                            {{-- Konten scrollable --}}
                            <div class="p-8 overflow-y-auto flex-1">
                                <h3 id="highlightModalTitle" class="text-2xl font-bold text-gray-800 mb-4 text-center"></h3>
                                <p id="highlightModalDesc" 
                                    class="text-gray-600 text-sm leading-relaxed text-justify break-words whitespace-pre-line px-4">
                                </p>
                            </div>

                        </div>
                    </div>
                    
            </div>

        </div>
    </div> 

    
</body>
@include('layout.footer') <!-- include footer -->
