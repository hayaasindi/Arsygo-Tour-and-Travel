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
                            accent: '#B8892D',
                            accentSoft: '#E8D6A3',
                            dark: '#2C2418',
                            sidebar: '#211C16',
                            sidebarDeep: '#15110D',
                            bg: '#EFE7DA',
                            canvas: '#F8F4ED',
                            text: '#2A251F',
                            muted: '#7A6F60',
                        }
                    },
                    boxShadow: {
                        soft: '0 18px 45px rgba(44, 36, 24, 0.10)',
                        gold: '0 10px 28px rgba(184, 137, 45, 0.20)',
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
            background: rgba(120, 104, 82, 0.35);
            border-radius: 999px;
        }

        .sidebar-shell {
            background:
                radial-gradient(circle at top left, rgba(184, 137, 45, 0.16), transparent 32%),
                linear-gradient(180deg, #2A231A 0%, #1D1711 55%, #15110D 100%);
        }

        .main-canvas {
            background:
                radial-gradient(circle at top left, rgba(184, 137, 45, 0.08), transparent 30%),
                radial-gradient(circle at bottom right, rgba(44, 36, 24, 0.06), transparent 32%),
                linear-gradient(135deg, #EFE7DA 0%, #F8F4ED 48%, #F3E9D8 100%);
        }

        .topbar-shell {
            background: rgba(248, 244, 237, 0.96);
            border-bottom: 1px solid rgba(120, 104, 82, 0.16);
            box-shadow: 0 6px 18px rgba(44, 36, 24, 0.045);
        }

        .sidebar-section-title {
            color: rgba(232, 214, 163, 0.68);
            letter-spacing: 0.24em;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 22px;
            font-size: 14.5px;
            font-weight: 600;
            color: rgba(238, 229, 214, 0.78);
            border-left: 4px solid transparent;
            border-radius: 0 18px 18px 0;
            transition: all 0.18s ease;
            margin-right: 14px;
        }

        .sidebar-link svg {
            width: 20px;
            height: 20px;
            stroke-width: 2.25;
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background: rgba(184, 137, 45, 0.13);
            color: #F3D99A;
            transform: translateX(2px);
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(184, 137, 45, 0.24), rgba(184, 137, 45, 0.08));
            color: #F6DC9C;
            border-left-color: #B8892D;
            box-shadow: inset 0 0 0 1px rgba(184, 137, 45, 0.10);
        }

        .submenu-wrap {
            border-left: 1px solid rgba(232, 214, 163, 0.18);
            margin-left: 30px;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px 10px 26px;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(226, 216, 201, 0.68);
            transition: all 0.18s ease;
            border-radius: 12px;
            margin-right: 14px;
        }

        .submenu-link:hover {
            color: #F3D99A;
            background: rgba(184, 137, 45, 0.10);
        }

        .submenu-link.active {
            color: #F6DC9C;
            font-weight: 700;
            background: rgba(184, 137, 45, 0.15);
        }

        .chevron-icon {
            width: 16px !important;
            height: 16px !important;
        }

        .admin-avatar {
            background: linear-gradient(135deg, #B8892D 0%, #7A5519 100%);
            box-shadow: 0 10px 22px rgba(184, 137, 45, 0.22);
        }

        .sidebar-profile-card {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.10);
        }

        .header-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 14px;
            border-radius: 10px;
            border: 1px solid rgba(120, 104, 82, 0.18);
            background: rgba(255, 252, 246, 0.92);
            color: #2A251F;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.18s ease;
        }

        .header-action:hover {
            background: #FFFFFF;
            border-color: rgba(184, 137, 45, 0.35);
            color: #7A5519;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            height: 46px;
            padding: 6px 10px 6px 6px;
            border-radius: 12px;
            border: 1px solid rgba(120, 104, 82, 0.14);
            background: rgba(255, 252, 246, 0.72);
        }

        .header-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #2C2418;
            color: #E8D6A3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }
    </style>
</head>

<body class="text-brand-text flex h-screen overflow-hidden main-canvas">

    {{-- MOBILE OVERLAY --}}
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        x-cloak
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden">
    </div>

    {{-- SIDEBAR PANEL --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed top-0 left-0 z-50 h-screen w-80 sidebar-shell border-r border-white/10 transition-transform duration-300 lg:translate-x-0 lg:static flex flex-col flex-shrink-0 shadow-2xl">

        {{-- LOGO AREA --}}
        <div class="h-24 flex items-center px-7 border-b border-white/10">
            <a href="{{ url('/admin') }}" class="flex items-center gap-4 no-underline">
                <img src="{{ asset('img/arsygo-logo.png') }}"
                     class="w-14 h-14 object-contain drop-shadow-[0_8px_18px_rgba(0,0,0,0.28)]"
                     alt="Arsygo">

                <div>
                    <h1 class="font-serif text-2xl font-bold text-[#F8F1E5] leading-tight tracking-tight">
                        Arsygo
                    </h1>
                    <p class="text-[10px] uppercase tracking-[0.24em] text-brand-accentSoft font-bold">
                        Admin Panel
                    </p>
                </div>
            </a>
        </div>

        {{-- SCROLLABLE MENU AREA --}}
        <div class="flex-1 overflow-y-auto py-6 space-y-7">

            <div>
                <p class="px-7 mb-3 text-[10px] font-black uppercase sidebar-section-title">
                    Main Menu
                </p>

                <nav class="space-y-1">

                    {{-- DASHBOARD --}}
                    <a href="{{ url('/admin') }}"
                        class="sidebar-link {{ request()->is('admin') ? 'active' : '' }}">
                        <i data-lucide="layout-dashboard"></i>
                        <span>Dashboard</span>
                    </a>

                    {{-- TESTIMONIALS --}}
                    <a href="{{ url('/admin/testimonials') }}"
                        class="sidebar-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                        <i data-lucide="message-square"></i>
                        <span>Testimonials</span>
                    </a>

                    {{-- PRIVATE TRIP DROPDOWN --}}
                    <div x-data="{ open: {{ request()->is('admin/payments*') || request()->is('admin/private-trips*') ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = !open"
                            class="sidebar-link w-full text-left justify-between {{ request()->is('admin/payments*') || request()->is('admin/private-trips*') ? 'active' : '' }}">
                            <span class="flex items-center gap-3.5">
                                <i data-lucide="compass"></i>
                                <span>Private Trip</span>
                            </span>
                            <i data-lucide="chevron-down" class="chevron-icon transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak class="mt-1.5 space-y-1 submenu-wrap">
                            <a href="{{ url('/admin/payments') }}"
                                class="submenu-link {{ request()->is('admin/payments*') ? 'active' : '' }}">
                                Data Pembayaran
                            </a>
                        </div>
                    </div>

                    {{-- OPEN TRIP DROPDOWN --}}
                    <div x-data="{ open: {{ request()->is('admin/bookings*') || request()->is('admin/open-trips*') ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = !open"
                            class="sidebar-link w-full text-left justify-between {{ request()->is('admin/bookings*') || request()->is('admin/open-trips*') ? 'active' : '' }}">
                            <span class="flex items-center gap-3.5">
                                <i data-lucide="plane"></i>
                                <span>Open Trip</span>
                            </span>
                            <i data-lucide="chevron-down" class="chevron-icon transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak class="mt-1.5 space-y-1 submenu-wrap">
                            <a href="{{ route('admin.bookings.index') }}"
                                class="submenu-link {{ request()->is('admin/bookings*') ? 'active' : '' }}">
                                Data Booking
                            </a>
                            <a href="{{ route('admin.open-trips.index') }}"
                                class="submenu-link {{ request()->is('admin/open-trips*') ? 'active' : '' }}">
                                Kelola Card UI
                            </a>
                        </div>
                    </div>

                </nav>
            </div>

            <div>
                <p class="px-7 mb-3 text-[10px] font-black uppercase sidebar-section-title">
                    Operations
                </p>

                <nav class="space-y-1">

                    {{-- HOTELS DROPDOWN --}}
                    <div x-data="{ open: {{ request()->is('admin/hotels*') || request()->is('admin/hotel_bookings*') ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = !open"
                            class="sidebar-link w-full text-left justify-between {{ request()->is('admin/hotels*') || request()->is('admin/hotel_bookings*') ? 'active' : '' }}">
                            <span class="flex items-center gap-3.5">
                                <i data-lucide="hotel"></i>
                                <span>Hotels</span>
                            </span>
                            <i data-lucide="chevron-down" class="chevron-icon transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak class="mt-1.5 space-y-1 submenu-wrap">
                            <a href="{{ route('admin.hotels.index') }}"
                                class="submenu-link {{ request()->is('admin/hotels') ? 'active' : '' }}">
                                Hotels
                            </a>
                            <a href="{{ route('admin.hotel_bookings.index') }}"
                                class="submenu-link {{ request()->is('admin/hotel_bookings*') ? 'active' : '' }}">
                                Bookings
                            </a>
                        </div>
                    </div>

                    {{-- TRANSPORT DROPDOWN --}}
                    <div x-data="{ open: {{ request()->is('admin/vehicles*') || request()->is('admin/transport_reservations*') ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = !open"
                            class="sidebar-link w-full text-left justify-between {{ request()->is('admin/vehicles*') || request()->is('admin/transport_reservations*') ? 'active' : '' }}">
                            <span class="flex items-center gap-3.5">
                                <i data-lucide="car"></i>
                                <span>Transportasi</span>
                            </span>
                            <i data-lucide="chevron-down" class="chevron-icon transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak class="mt-1.5 space-y-1 submenu-wrap">
                            <a href="{{ route('admin.vehicles.index') }}"
                                class="submenu-link {{ request()->is('admin/vehicles*') ? 'active' : '' }}">
                                Vehicles
                            </a>
                            <a href="{{ route('admin.transport_reservations.index') }}"
                                class="submenu-link {{ request()->is('admin/transport_reservations*') ? 'active' : '' }}">
                                Reservations
                            </a>
                        </div>
                    </div>

                    {{-- EVENT DROPDOWN --}}
                    <div x-data="{ open: {{ request()->is('admin/kalender*') || request()->is('admin/highlight*') ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = !open"
                            class="sidebar-link w-full text-left justify-between {{ request()->is('admin/kalender*') || request()->is('admin/highlight*') ? 'active' : '' }}">
                            <span class="flex items-center gap-3.5">
                                <i data-lucide="calendar"></i>
                                <span>Event Kami</span>
                            </span>
                            <i data-lucide="chevron-down" class="chevron-icon transition-transform duration-150" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" x-cloak class="mt-1.5 space-y-1 submenu-wrap">
                            <a href="{{ route('admin.kalender.index') }}"
                                class="submenu-link {{ request()->is('admin/kalender*') ? 'active' : '' }}">
                                Kalender
                            </a>
                            <a href="{{ route('admin.highlight.index') }}"
                                class="submenu-link {{ request()->is('admin/highlight*') ? 'active' : '' }}">
                                Highlight
                            </a>
                        </div>
                    </div>

                </nav>
            </div>

        </div>

        {{-- PROFILE / LOGOUT --}}
        <div class="p-5 border-t border-white/10">
            <div class="sidebar-profile-card rounded-2xl p-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-2xl admin-avatar text-white flex items-center justify-center font-black text-base">
                        A
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-white truncate leading-tight">Admin</p>
                        <p class="text-[11px] text-[#D8CDBB] truncate leading-none mt-1">Super Admin</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-10 h-10 rounded-xl flex items-center justify-center text-red-300 hover:text-white hover:bg-red-500/20 transition cursor-pointer"
                        title="Keluar">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    {{-- CONTENT WRAPPER --}}
    <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">

        {{-- TOPBAR HEADER --}}
        <header class="h-20 topbar-shell flex items-center justify-between px-6 sm:px-8 flex-shrink-0 z-30">

            {{-- LEFT AREA --}}
            <div class="flex items-center gap-4 min-w-0">

                {{-- MOBILE MENU BUTTON --}}
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="lg:hidden w-10 h-10 rounded-xl border border-[#D8CDBB] bg-[#FFFCF6] flex items-center justify-center hover:bg-white transition">
                    <i data-lucide="menu" class="w-5 h-5 text-brand-dark"></i>
                </button>

                {{-- PAGE TITLE --}}
                <div class="min-w-0">
                    <h2 class="text-[20px] sm:text-[22px] font-extrabold text-brand-dark leading-tight tracking-tight truncate">
                        @yield('title', 'Admin Dashboard')
                    </h2>

                    <div class="flex items-center gap-2 mt-1 text-[13px] text-brand-muted">
                        <span class="font-semibold">Arsygo Admin</span>
                        <span class="text-[#B8AA96]">/</span>
                        <span class="truncate">
                            @yield('subtitle', 'Sistem Manajemen Tour & Travel')
                        </span>
                    </div>
                </div>

            </div>

            {{-- RIGHT AREA --}}
            <div class="flex items-center gap-3 flex-shrink-0">

                {{-- VIEW WEBSITE --}}
                <a href="{{ url('/') }}" target="_blank" class="hidden sm:inline-flex header-action">
                    <i data-lucide="external-link" class="w-[17px] h-[17px]"></i>
                    <span>Lihat Website</span>
                </a>

                {{-- DIVIDER --}}
                <div class="hidden md:block h-9 w-px bg-[#D8CDBB]"></div>

                {{-- ADMIN PROFILE --}}
                <div class="header-profile">
                    <div class="header-avatar">
                        A
                    </div>

                    <div class="hidden md:block leading-tight">
                        <p class="text-[13px] font-extrabold text-brand-dark">
                            Administrator
                        </p>
                        <p class="text-[11px] font-medium text-brand-muted mt-0.5">
                            Arsygo Tour & Travel
                        </p>
                    </div>
                </div>

            </div>

        </header>

        {{-- MAIN CONTENT CANVAS --}}
        <main class="flex-1 overflow-y-auto p-6 sm:p-8">
            <div class="max-w-7xl mx-auto w-full">
                @yield('content')
            </div>
        </main>

    </div>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>