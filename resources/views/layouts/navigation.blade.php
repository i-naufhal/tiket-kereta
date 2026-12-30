<nav x-data="{ open: false }" class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-40 print:hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <x-application-logo class="h-9 w-9 text-blue-700 group-hover:scale-105 transition" />
                    <div class="leading-tight">
                        <span class="block font-extrabold text-slate-900 text-base tracking-tight">Tiket Kereta</span>
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-amber-600">Ibra Express</span>
                    </div>
                </a>

                <!-- Primary Links -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Beranda
                    </a>
                    <a href="{{ route('jadwal.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('jadwal.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Cari Jadwal
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('pemesanan.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('pemesanan.*') || request()->routeIs('pembayaran.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Tiket Saya
                        </a>
                        <a href="{{ route('penumpang.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('penumpang.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Penumpang
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right Side -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold hover:bg-amber-100 transition">
                            Panel Admin
                        </a>
                    @endif
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                                <span class="h-7 w-7 rounded-full bg-blue-700 text-white text-xs font-bold flex items-center justify-center">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profil Saya
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('pemesanan.index')">
                                Riwayat Tiket
                            </x-dropdown-link>
                            @if (Auth::user()->isAdmin())
                                <x-dropdown-link :href="route('admin.dashboard')">
                                    Panel Admin
                                </x-dropdown-link>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-blue-700 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-blue-700 text-white text-sm font-semibold hover:bg-blue-800 shadow-sm transition">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="flex items-center md:hidden">
                <button @click="open = ! open" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition class="md:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-4 space-y-1">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Beranda</a>
        <a href="{{ route('jadwal.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('jadwal.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Cari Jadwal</a>
        @auth
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Dashboard</a>
            <a href="{{ route('pemesanan.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('pemesanan.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Tiket Saya</a>
            <a href="{{ route('penumpang.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('penumpang.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700' }}">Penumpang</a>
            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-amber-800 bg-amber-50">Panel Admin</a>
            @endif
            <div class="pt-3 mt-2 border-t border-slate-200">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-sm text-slate-700">Profil ({{ Auth::user()->name }})</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm text-rose-600 font-medium">Keluar</button>
                </form>
            </div>
        @else
            <div class="pt-3 mt-2 border-t border-slate-200 flex gap-2">
                <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-xl bg-blue-700 text-sm font-semibold text-white">Daftar</a>
            </div>
        @endauth
    </div>
</nav>
