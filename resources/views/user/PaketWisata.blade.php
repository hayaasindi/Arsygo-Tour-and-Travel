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
  
    
        <div class="max-w-6xl mx-auto px-4 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 ">
  <!-- Card -->
  <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
    <img src="/img/bandung.png" alt="Bandung" class="w-full h-48 object-cover">
    <div class="p-5">
      <p class="text-gray-500 text-sm mb-1">20 September 2025</p>
      <h3 class="text-lg font-bold text-gray-800 mb-3">One Day Trip Bandung</h3>
      <div class="flex items-center justify-between gap-3">
        <span class="bg-green-100 text-green-700 font-semibold px-4 py-2 rounded-lg text-sm">
          AVAILABLE 2 SLOT!!
        </span>
        <a onclick="openPopup()" href="javascript:void(0)" 
          class="bg-[#d39932] hover:bg-[#F9A825] text-white font-semibold px-4 py-2 rounded-lg text-sm cursor-pointer">
            View Details
        </a>
      </div>
    </div>
  </div>

  <!-- Card kedua -->
  <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
    <img src="/img/lembang.jpg" alt="Lembang" class="w-full h-48 object-cover">
    <div class="p-5">
      <p class="text-gray-500 text-sm mb-1">20 September 2025</p>
      <h3 class="text-lg font-bold text-gray-800 mb-3">One Day Trip Lembang</h3>
      <div class="flex items-center justify-between gap-3">
        <span class="bg-red-100 text-red-700 font-semibold px-4 py-2 rounded-lg text-sm">
          NOT AVAILABLE
        </span>
        <a href="#" class="bg-[#d39932] hover:bg-[#F9A825] text-white font-semibold px-4 py-2 rounded-lg text-sm">
          View Details
        </a>
      </div>
    </div>
  </div>
</div>


            <script>
                function openPopup() {
                    const popup = document.getElementById('popup');
                    popup.classList.remove('hidden');
                    popup.classList.add('flex');
                    document.body.style.overflow = 'hidden'; // cegah scroll halaman
                }
                function closePopup() {
                    const popup = document.getElementById('popup');
                    popup.classList.add('hidden');
                    popup.classList.remove('flex');
                    document.body.style.overflow = '';
                }
                // Tutup popup kalau klik di luar card
                document.getElementById('popup').addEventListener('click', function(e) {
                    if (e.target === this) closePopup();
                });
            </script>

          {{-- Popup Open Trip --}}
          <div id="popup" class="fixed inset-0 hidden items-center justify-center z-50 bg-black/50 p-4">
              <div class="bg-white rounded-2xl shadow-xl w-full max-w-[540px] overflow-hidden flex flex-col max-h-[95vh]">

                  {{-- Hero Image --}}
                  <div class="relative flex-shrink-0">
                      <img src="{{ asset('img/bandung.png') }}" alt="Bandung" class="w-full h-48 object-cover">
                      <span class="absolute top-3 left-3 bg-[#d39932] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                          1 Day Trip
                      </span>
                      <button onclick="closePopup()"
                          class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/35 hover:bg-black/60 flex items-center justify-center text-white transition text-sm">
                          ✕
                      </button>
                      <span class="absolute bottom-3 right-3 bg-green-600 text-white text-[10px] font-bold px-3 py-1 rounded-full">
                          2 Slot Tersisa
                      </span>
                  </div>

                  {{-- Body --}}
                  <div class="overflow-y-auto px-6 py-5 flex-1">

                      {{-- Judul & Meta --}}
                      <h2 class="text-lg font-bold text-[#225d65] mb-1">One Day Trip Bandung</h2>
                      <div class="flex items-center gap-4 text-xs text-gray-400 mb-4">
                          <span class="flex items-center gap-1">
                              <svg class="w-3.5 h-3.5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                              Sabtu, 20 September 2025
                          </span>
                      </div>

                      {{-- Destinasi --}}
                      <p class="text-[10px] font-bold uppercase tracking-widest text-[#225d65] mb-3 flex items-center gap-2 after:flex-1 after:h-px after:bg-gray-100">Destinasi</p>
                      <div class="flex flex-col mb-5">
                          @foreach([
                              ['Gedung Sate', 'Ikon kota Bandung'],
                              ['Alun-Alun Bandung & Masjid Raya Jabar', ''],
                              ['Pandan Wangi', 'Makan siang masakan Sunda'],
                              ['Jalan Braga', 'Heritage walk & ngopi'],
                              ['Paris Van Java Mall', 'Mall legend di Bandung'],
                              ['Braga', 'Jalan-jalan & kuliner malam'],
                          ] as $i => [$place, $sub])
                          <div class="flex items-start gap-3 py-1.5">
                              <div class="flex flex-col items-center w-4 flex-shrink-0">
                                  <div class="w-2.5 h-2.5 rounded-full bg-[#d39932] outline outline-1 outline-[#d39932] outline-offset-1 mt-1 flex-shrink-0"></div>
                                  @if(!$loop->last)
                                  <div class="w-px flex-1 bg-[#e5d9c3] min-h-[16px]"></div>
                                  @endif
                              </div>
                              <div class="pb-1">
                                  <p class="text-sm font-semibold text-gray-800">{{ $place }}</p>
                                  @if($sub)
                                  <p class="text-xs text-gray-400">{{ $sub }}</p>
                                  @endif
                              </div>
                          </div>
                          @endforeach
                      </div>

                      <hr class="border-gray-100 mb-4">

                      {{-- Harga --}}
                      <div class="bg-amber-50 border border-yellow-200 rounded-xl px-4 py-3 mb-4 flex items-center justify-between">
                          <div>
                              <p class="text-xl font-bold text-[#d39932]">Rp 250.000</p>
                              <p class="text-[11px] text-gray-400 mt-0.5">per orang · sudah termasuk pajak</p>
                          </div>
                      </div>

                      {{-- Include & Exclude --}}
                      <p class="text-[10px] font-bold uppercase tracking-widest text-[#225d65] mb-3 flex items-center gap-2 after:flex-1 after:h-px after:bg-gray-100">Include & Exclude</p>
                      <div class="grid grid-cols-2 gap-x-4 gap-y-1.5 text-xs text-gray-600">
                          <span class="flex items-center gap-1.5"><span class="text-green-600 font-bold">✓</span> Transport AC</span>
                          <span class="flex items-center gap-1.5"><span class="text-[#ae5238] font-bold">✗</span> Penginapan</span>
                          <span class="flex items-center gap-1.5"><span class="text-green-600 font-bold">✓</span> Makan siang</span>
                          <span class="flex items-center gap-1.5"><span class="text-[#ae5238] font-bold">✗</span> Makan malam</span>
                          <span class="flex items-center gap-1.5"><span class="text-green-600 font-bold">✓</span> Guide lokal</span>
                          <span class="flex items-center gap-1.5"><span class="text-[#ae5238] font-bold">✗</span> Pengeluaran pribadi</span>
                          <span class="flex items-center gap-1.5"><span class="text-green-600 font-bold">✓</span> Air minum & Snack</span>
                          
                      </div>
                  </div>

                  {{-- Footer --}}
                  <div class="flex gap-3 px-6 py-4 border-t border-gray-100 flex-shrink-0">
                      <button onclick="closePopup()"
                          class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition">
                          Tutup
                      </button>
                      <a href="{{ route('formulir.create') }}"
                          class="flex-[2] py-2.5 rounded-xl bg-[#d39932] hover:bg-[#1a474e] text-white text-sm font-bold text-center transition">
                          Daftar Sekarang
                      </a>
                  </div>
              </div>
          </div>

    
            
        </div>
    </div>
    
</div>


@include('layout.footer')
