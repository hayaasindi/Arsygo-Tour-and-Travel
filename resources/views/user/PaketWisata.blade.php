@include('layout.header') <!-- navbar-->

@section('content')
@vite(['resources/css/user/home.css','resources/js/home.js','resources/css/header.css']) 
<body class="bg-[#e3d8c6] font-poppins">
    <div class="w-full">


        <!-- Carousel utama -->
        <div class="relative w-full overflow-hidden">
            <div class="carousel-inner flex transition-transform duration-500" id="carouselInner">
                <div class="carousel-item w-full flex-shrink-0">
                    <img src="{{ asset('img/caurasel3.png') }}" 
                        alt="Image 1" 
                        class="w-full h-[calc(100vh-64px)] object-cover">
                </div>
                <div class="carousel-item w-full flex-shrink-0">
                    <img src="{{ asset('img/caurasel3.png') }}" 
                        alt="Image 2" 
                        class="w-full h-[calc(100vh-64px)] object-cover">
                </div>
                <div class="carousel-item w-full flex-shrink-0">
                    <img src="{{ asset('img/caurasel3.png') }}" 
                        alt="Image 3" 
                        class="w-full h-[calc(100vh-64px)] object-cover">
                </div>
            </div>

        <!-- tombol navigasi -->
        <!-- Tombol Prev -->
        <button id="prevBtn" 
        class="absolute top-1/2 left-14 -translate-y-1/2 bg-transparent border-2 border-yellow-500 w-8 h-8 flex items-center justify-center rounded-full shadow-lg transition hover:#d39932/10">
        <svg xmlns="http://www.w3.org/2000/svg" 
            class="w-6 h-6 text-yellow-500" fill="none" 
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        </button>

        <!-- Tombol Next -->
        <button id="nextBtn" 
        class="absolute top-1/2 right-14 -translate-y-1/2 bg-transparent border-2 border-yellow-500 w-8 h-8 flex items-center justify-center rounded-full shadow-lg transition hover:#d39932/10">
        <svg xmlns="http://www.w3.org/2000/svg" 
            class="w-6 h-6 text-yellow-500" fill="none" 
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
        </svg>
        </button>
        </div>
    </div>
    
   {{-- konten asli responsif --}}
<div class="max-w-screen-lg mx-auto px-4 sm:px-6 py-10">
    <div class="text-center mb-10">
      <!-- Header -->
      <div class="flex flex-col md:flex-row justify-between items-center gap-6 md:gap-10 mb-8 w-full md:w-3/4 mx-auto p-6 rounded-2xl">
  
        <!-- Judul -->
        <div class="text-center md:text-left">
          <p class="font-poppins text-base sm:text-lg">Travel With</p>
          <h1 class="font-extrabold text-2xl sm:text-3xl md:text-4xl text-black drop-shadow-md mb-2">ArsyGo</h1>
          <div class="w-20 border-b-2 border-yellow-500 mx-auto md:mx-0"></div>
        </div>
  
        <!-- Toggle Button -->
        <div class="flex w-full sm:w-auto bg-gray-200 rounded-full shadow-md overflow-hidden">
          <a href="{{ route('PaketWisata') }}" 
            class="px-4 sm:px-6 py-2 bg-[#d39932] text-white font-semibold w-1/2 sm:w-40 md:w-52 text-center rounded-full">
            Open Trip
          </a>
          <a href="{{ route('PrivateTrip') }}" 
            class="px-4 sm:px-6 py-2 text-gray-500 font-semibold w-1/2 sm:w-40 md:w-52 text-center rounded-full">
            Private Trip
          </a>
        </div>
  
      </div>
    </div>
  </div>
  
    
        
    <div class="max-w-6xl mx-auto px-4 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse($openTrips as $trip)

            <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                <img src="{{ $trip->image ? asset('storage/' . $trip->image) : asset('img/bandung.png') }}"
                    alt="{{ $trip->title }}"
                    class="w-full h-48 object-cover">

                <div class="p-5">
                    <p class="text-gray-500 text-sm mb-1">
                        {{ \Carbon\Carbon::parse($trip->tanggal)->translatedFormat('d F Y') }}
                    </p>

                    <h3 class="text-lg font-bold text-gray-800 mb-3">
                        {{ $trip->title }}
                    </h3>

                    <div class="flex items-center justify-between gap-3">
                        @if($trip->slot > 0)
                            <span class="bg-green-100 text-green-700 font-semibold px-4 py-2 rounded-lg text-sm">
                                AVAILABLE {{ $trip->slot }} SLOT!!
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 font-semibold px-4 py-2 rounded-lg text-sm">
                                NOT AVAILABLE
                            </span>
                        @endif

                        <button onclick="openPopup{{ $trip->id }}()"
                            class="bg-[#d39932] hover:bg-[#F9A825] text-white font-semibold px-4 py-2 rounded-lg text-sm cursor-pointer">
                            View Details
                        </button>
                    </div>
                </div>
            </div>

            {{-- POPUP --}}
            <div id="popup-{{ $trip->id }}" class="fixed inset-0 hidden items-center justify-center z-50 bg-black/50 p-4">
                <div class="bg-white rounded-2xl shadow-xl w-full max-w-[540px] overflow-hidden flex flex-col max-h-[95vh]">

                    <div class="relative flex-shrink-0">
                        <img src="{{ $trip->image ? asset('storage/' . $trip->image) : asset('img/bandung.png') }}"
                            alt="{{ $trip->title }}"
                            class="w-full h-48 object-cover">

                        <span class="absolute top-3 left-3 bg-[#d39932] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                            Open Trip
                        </span>

                        <button onclick="closePopup{{ $trip->id }}()"
                            class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/35 hover:bg-black/60 flex items-center justify-center text-white transition text-sm">
                            ✕
                        </button>

                        <span class="absolute bottom-3 right-3 {{ $trip->slot > 0 ? 'bg-green-600' : 'bg-red-600' }} text-white text-[10px] font-bold px-3 py-1 rounded-full">
                            {{ $trip->slot > 0 ? $trip->slot . ' Slot Tersisa' : 'Slot Habis' }}
                        </span>
                    </div>

                    <div class="overflow-y-auto px-6 py-5 flex-1">
                        <h2 class="text-lg font-bold text-[#225d65] mb-1">
                            {{ $trip->title }}
                        </h2>

                        <div class="text-xs text-gray-400 mb-4">
                            {{ \Carbon\Carbon::parse($trip->tanggal)->translatedFormat('l, d F Y') }}
                        </div>

                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#225d65] mb-3 flex items-center gap-2 after:flex-1 after:h-px after:bg-gray-100">
                            Destinasi
                        </p>

                        <div class="flex flex-col mb-5">
                            @foreach(explode("\n", $trip->destinasi ?? '') as $item)
                                @if(trim($item) !== '')
                                    <div class="flex items-start gap-3 py-1.5">
                                        <div class="w-2.5 h-2.5 rounded-full bg-[#d39932] mt-1.5 flex-shrink-0"></div>
                                        <p class="text-sm font-semibold text-gray-800">{{ trim($item) }}</p>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <hr class="border-gray-100 mb-4">

                        <div class="bg-amber-50 border border-yellow-200 rounded-xl px-4 py-3 mb-4">
                            <p class="text-xl font-bold text-[#d39932]">
                                Rp {{ number_format($trip->harga_per_orang, 0, ',', '.') }}
                            </p>
                            <p class="text-[11px] text-gray-400 mt-0.5">
                                per orang
                            </p>
                        </div>

                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#225d65] mb-3 flex items-center gap-2 after:flex-1 after:h-px after:bg-gray-100">
                            Include
                        </p>

                        <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-xs text-gray-600 mb-4">
                            @foreach(explode("\n", $trip->include ?? '') as $item)
                                @if(trim($item) !== '')
                                    <span class="flex items-center gap-1.5">
                                        <span class="text-green-600 font-bold">✓</span> {{ trim($item) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>

                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#225d65] mb-3 flex items-center gap-2 after:flex-1 after:h-px after:bg-gray-100">
                            Exclude
                        </p>

                        <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-xs text-gray-600">
                            @foreach(explode("\n", $trip->exclude ?? '') as $item)
                                @if(trim($item) !== '')
                                    <span class="flex items-center gap-1.5">
                                        <span class="text-[#ae5238] font-bold">✗</span> {{ trim($item) }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-3 px-6 py-4 border-t border-gray-100 flex-shrink-0">
                        <button onclick="closePopup{{ $trip->id }}()"
                            class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition">
                            Tutup
                        </button>

                        @if($trip->slot > 0)
                            <a href="{{ route('formulir.create', [
                                'open_trip_id' => $trip->id,
                                'trip_name' => $trip->title,
                                'tanggal' => $trip->tanggal,
                                'tanggal_label' => \Carbon\Carbon::parse($trip->tanggal)->translatedFormat('l, d F Y'),
                                'harga_per_orang' => $trip->harga_per_orang,
                                'slot' => $trip->slot . ' Slot Tersisa',
                                'image' => $trip->image ? 'storage/' . $trip->image : 'img/bandung.png',
                            ]) }}"
                            class="flex-[2] py-2.5 rounded-xl bg-[#d39932] hover:bg-[#1a474e] text-white text-sm font-bold text-center transition">
                                Daftar Sekarang
                            </a>
                        @else
                            <button disabled
                                class="flex-[2] py-2.5 rounded-xl bg-gray-300 text-white text-sm font-bold text-center cursor-not-allowed">
                                Slot Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <script>
                function openPopup{{ $trip->id }}() {
                    const popup = document.getElementById('popup-{{ $trip->id }}');
                    popup.classList.remove('hidden');
                    popup.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                }

                function closePopup{{ $trip->id }}() {
                    const popup = document.getElementById('popup-{{ $trip->id }}');
                    popup.classList.add('hidden');
                    popup.classList.remove('flex');
                    document.body.style.overflow = '';
                }
            </script>

        @empty

            <div class="col-span-3 text-center py-20">
                <h3 class="text-2xl font-bold text-gray-700">Belum ada Open Trip</h3>
                <p class="text-gray-500 mt-2">Paket open trip akan muncul di sini.</p>
            </div>

        @endforelse

    </div>


@include('layout.footer')
