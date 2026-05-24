<!DOCTYPE html>
<html lang="id" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Arsygo Admin')</title>

    <link rel="icon" href="{{ asset('img/arsygo-logo.png') }}" type="image/png">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        brand: {
                            accent: '#225D65',
                            dark: '#153F46',
                            gold: '#D39932',
                            bg: '#F7F3EC',
                            text: '#1F2937',
                            muted: '#6B7280',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #d6c7b2;
            border-radius: 999px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 18px;
            font-size: 14px;
            font-weight: 700;
            color: #6B7280;
            transition: all .22s ease;
        }

        .sidebar-link:hover {
            background: #F7F3EC;
            color: #225D65;
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #225D65, #153F46);
            color: white;
            box-shadow: 0 12px 30px -18px rgba(34, 93, 101, 0.75);
        }

        .sidebar-icon {
            width: 38px;
            height: 38px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F7F3EC;
            color: #225D65;
            flex-shrink: 0;
        }

        .sidebar-link.active .sidebar-icon {
            background: rgba(255,255,255,.15);
            color: #D39932;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 700;
            color: #7A7A7A;
            transition: all .2s ease;
        }

        .submenu-link:hover {
            background: #F7F3EC;
            color: #225D65;
        }

        .submenu-link.active {
            background: #FFF6E5;
            color: #B7791F;
            border: 1px solid #F3D9A4;
        }
    </style>
</head>

<body class="bg-brand-bg text-brand-text">

    {{-- MOBILE OVERLAY --}}
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden">
    </div>

    {{-- SIDEBAR --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed top-0 left-0 z-50 h-screen w-[292px] transition-transform duration-300 lg:translate-x-0">

        <div class="h-full p-4">
            <div class="h-full rounded-[2rem] bg-white border border-white shadow-xl shadow-black/5 flex flex-col overflow-hidden">

                {{-- LOGO --}}
                <div class="px-6 py-6 border-b border-gray-100">
                    <a href="{{ url('/admin') }}" class="flex items-center gap-4 no-underline">
                        <img src="{{ asset('img/arsygo-logo.png') }}"
                             class="w-12 h-12 object-contain"
                             alt="Arsygo">

                        <div>
                            <h1 class="font-serif text-xl font-bold text-brand-dark leading-tight">
                                Arsygo
                            </h1>
                            <p class="text-[11px] uppercase tracking-[0.18em] text-brand-muted font-bold">
                                Admin Panel
                            </p>
                        </div>
                    </a>
                </div>

                {{-- MENU --}}
                <div class="flex-1 overflow-y-auto px-4 py-6">

                    <p class="px-4 mb-4 text-[10px] font-extrabold uppercase tracking-[0.22em] text-brand-muted">
                        Main Menu
                    </p>

                    <nav class="space-y-2">

                        {{-- DASHBOARD --}}
                        <a href="{{ url('/admin') }}"
                            class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
                            <span class="sidebar-icon">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            </span>
                            <span>Dashboard</span>
                        </a>

                        {{-- TESTIMONIALS --}}
                        <a href="{{ url('/admin/testimonials') }}"
                            class="sidebar-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                            <span class="sidebar-icon">
                                <i data-lucide="message-square-text" class="w-4 h-4"></i>
                            </span>
                            <span>Testimonials</span>
                        </a>

                        {{-- PRIVATE TRIP --}}
                        <a href="{{ url('/admin/payments') }}"
                            class="sidebar-link {{ request()->is('admin/payments*') ? 'active' : '' }}">
                            <span class="sidebar-icon">
                                <i data-lucide="wallet" class="w-4 h-4"></i>
                            </span>
                            <span>Private Trip</span>
                        </a>

                        {{-- OPEN TRIP --}}
                        <div x-data="{ open: {{ request()->is('admin/bookings*') || request()->is('admin/open-trips*') ? 'true' : 'false' }} }">
                            <button
                                type="button"
                                @click="open = !open"
                                class="sidebar-link w-full {{ request()->is('admin/bookings*') || request()->is('admin/open-trips*') ? 'active' : '' }}">

                                <span class="sidebar-icon">
                                    <i data-lucide="plane" class="w-4 h-4"></i>
                                </span>

                                <span class="flex-1 text-left">Open Trip</span>

                                <i
                                    data-lucide="chevron-down"
                                    class="w-4 h-4 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''">
                                </i>
                            </button>

                            <div
                                x-show="open"
                                x-transition
                                x-cloak
                                class="ml-9 mt-2 pl-4 border-l border-gray-100 space-y-1.5">

                                <a href="{{ route('admin.bookings.index') }}"
                                    class="submenu-link {{ request()->is('admin/bookings*') ? 'active' : '' }}">
                                    <i data-lucide="book-check" class="w-4 h-4"></i>
                                    Data Booking
                                </a>

                                <a href="{{ route('admin.open-trips.index') }}"
                                    class="submenu-link {{ request()->is('admin/open-trips*') ? 'active' : '' }}">
                                    <i data-lucide="layout-template" class="w-4 h-4"></i>
                                    Kelola Card UI
                                </a>
                            </div>
                        </div>

                        <div class="py-4">
                            <div class="border-t border-gray-100"></div>
                        </div>

                        <p class="px-4 mb-4 text-[10px] font-extrabold uppercase tracking-[0.22em] text-brand-muted">
                            Operations
                        </p>

                        {{-- HOTELS --}}
                        <div x-data="{ open: {{ request()->is('admin/hotels*') || request()->is('admin/hotel_bookings*') ? 'true' : 'false' }} }">
                            <button
                                type="button"
                                @click="open = !open"
                                class="sidebar-link w-full {{ request()->is('admin/hotels*') || request()->is('admin/hotel_bookings*') ? 'active' : '' }}">

                                <span class="sidebar-icon">
                                    <i data-lucide="hotel" class="w-4 h-4"></i>
                                </span>

                                <span class="flex-1 text-left">Hotels</span>

                                <i
                                    data-lucide="chevron-down"
                                    class="w-4 h-4 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''">
                                </i>
                            </button>

                            <div
                                x-show="open"
                                x-transition
                                x-cloak
                                class="ml-9 mt-2 pl-4 border-l border-gray-100 space-y-1.5">

                                <a href="{{ route('admin.hotels.index') }}"
                                    class="submenu-link {{ request()->is('admin/hotels') ? 'active' : '' }}">
                                    <i data-lucide="building-2" class="w-4 h-4"></i>
                                    Hotels
                                </a>

                                <a href="{{ route('admin.hotel_bookings.index') }}"
                                    class="submenu-link {{ request()->is('admin/hotel_bookings*') ? 'active' : '' }}">
                                    <i data-lucide="book-check" class="w-4 h-4"></i>
                                    Bookings
                                </a>
                            </div>
                        </div>

                        {{-- TRANSPORT --}}
                        <div x-data="{ open: {{ request()->is('admin/vehicles*') || request()->is('admin/transport_reservations*') ? 'true' : 'false' }} }">
                            <button
                                type="button"
                                @click="open = !open"
                                class="sidebar-link w-full {{ request()->is('admin/vehicles*') || request()->is('admin/transport_reservations*') ? 'active' : '' }}">

                                <span class="sidebar-icon">
                                    <i data-lucide="car-front" class="w-4 h-4"></i>
                                </span>

                                <span class="flex-1 text-left">Transportasi</span>

                                <i
                                    data-lucide="chevron-down"
                                    class="w-4 h-4 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''">
                                </i>
                            </button>

                            <div
                                x-show="open"
                                x-transition
                                x-cloak
                                class="ml-9 mt-2 pl-4 border-l border-gray-100 space-y-1.5">

                                <a href="{{ route('admin.vehicles.index') }}"
                                    class="submenu-link {{ request()->is('admin/vehicles*') ? 'active' : '' }}">
                                    <i data-lucide="bus" class="w-4 h-4"></i>
                                    Vehicles
                                </a>

                                <a href="{{ route('admin.transport_reservations.index') }}"
                                    class="submenu-link {{ request()->is('admin/transport_reservations*') ? 'active' : '' }}">
                                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                                    Reservations
                                </a>
                            </div>
                        </div>

                        {{-- EVENT --}}
                        <div x-data="{ open: {{ request()->is('admin/kalender*') || request()->is('admin/highlight*') ? 'true' : 'false' }} }">
                            <button
                                type="button"
                                @click="open = !open"
                                class="sidebar-link w-full {{ request()->is('admin/kalender*') || request()->is('admin/highlight*') ? 'active' : '' }}">

                                <span class="sidebar-icon">
                                    <i data-lucide="calendar-range" class="w-4 h-4"></i>
                                </span>

                                <span class="flex-1 text-left">Event Kami</span>

                                <i
                                    data-lucide="chevron-down"
                                    class="w-4 h-4 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''">
                                </i>
                            </button>

                            <div
                                x-show="open"
                                x-transition
                                x-cloak
                                class="ml-9 mt-2 pl-4 border-l border-gray-100 space-y-1.5">

                                <a href="{{ route('admin.kalender.index') }}"
                                    class="submenu-link {{ request()->is('admin/kalender*') ? 'active' : '' }}">
                                    <i data-lucide="calendar-days" class="w-4 h-4"></i>
                                    Kalender
                                </a>

                                <a href="{{ route('admin.highlight.index') }}"
                                    class="submenu-link {{ request()->is('admin/highlight*') ? 'active' : '' }}">
                                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                                    Highlight
                                </a>
                            </div>
                        </div>

                    </nav>
                </div>

                {{-- ADMIN CARD --}}
                <div class="p-4 border-t border-gray-100">
                    <div class="rounded-2xl bg-white border border-gray-100 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-brand-accent text-white flex items-center justify-center font-bold">
                                A
                            </div>

                            <div class="min-w-0">
                                <p class="text-sm font-bold text-brand-text truncate">
                                    Administrator
                                </p>
                                <p class="text-[11px] text-brand-muted font-medium">
                                    Super Admin
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="lg:pl-[292px] min-h-screen">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 bg-brand-bg/90 backdrop-blur-md">
            <div class="px-4 sm:px-6 lg:px-8 py-5">

                <div class="bg-white border border-gray-100 rounded-[2rem] px-5 py-4 shadow-sm flex items-center justify-between gap-4">

                    <div class="flex items-center gap-4">
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden w-10 h-10 rounded-xl border border-gray-100 bg-white flex items-center justify-center">
                            <i data-lucide="menu" class="w-5 h-5"></i>
                        </button>

                        <div>
                            <p class="text-[10px] uppercase tracking-[0.18em] text-brand-gold font-extrabold mb-1">
                                Arsygo Management
                            </p>
                            <h2 class="font-serif text-2xl font-bold text-brand-dark leading-tight">
                                @yield('title', 'Admin Dashboard')
                            </h2>
                            <p class="hidden sm:block text-sm text-brand-muted mt-1">
                                @yield('subtitle', 'Kelola data operasional Arsygo secara terpusat.')
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden md:flex items-center gap-3 w-[300px] h-11 px-4 rounded-2xl bg-white border border-gray-100">
                            <i data-lucide="search" class="w-4 h-4 text-brand-muted"></i>
                            <input
                                type="text"
                                placeholder="Search..."
                                class="w-full bg-transparent outline-none text-sm text-brand-text placeholder:text-brand-muted">
                        </div>

                        <button
                            type="button"
                            class="relative w-11 h-11 rounded-2xl bg-white border border-gray-100 flex items-center justify-center hover:bg-brand-bg transition">
                            <i data-lucide="bell" class="w-5 h-5 text-brand-dark"></i>
                            <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-brand-gold"></span>
                        </button>

                        <div class="hidden sm:flex items-center gap-3 pl-3 border-l border-gray-100">
                            <div class="w-11 h-11 rounded-2xl bg-brand-accent text-white flex items-center justify-center font-bold">
                                A
                            </div>
                            <div class="hidden lg:block">
                                <p class="text-sm font-bold text-brand-text leading-tight">Administrator</p>
                                <p class="text-[11px] text-brand-muted">Admin</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <section class="px-4 sm:px-6 lg:px-8 pb-8">

            <div class="bg-white border border-gray-100 rounded-[2rem] shadow-sm p-5 sm:p-7 min-h-[calc(100vh-180px)]">
                @yield('content')
            </div>

            <footer class="mt-6 px-2">
                <div class="flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-brand-muted">
                    <p>
                        © {{ date('Y') }} Arsygo Admin Panel
                    </p>

                    <div class="flex items-center gap-5">
                        <span>Documentation</span>
                        <span>Support</span>
                        <span class="text-[11px] rounded-full border border-gray-100 bg-white px-3 py-1 font-bold text-brand-muted">
                            Version 2.0
                        </span>
                    </div>
                </div>
            </footer>

        </section>
    </main>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>