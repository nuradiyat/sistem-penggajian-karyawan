<aside id="sidebar"
    class="fixed top-16 left-0 z-30 w-64 h-[calc(100vh-64px)] bg-white border-r border-gray-200 shadow-sm transition-transform duration-300 -translate-x-full lg:translate-x-0">

    <div class="h-full flex flex-col">

        {{-- User Info --}}
        <div class="px-6 py-6 border-b border-gray-100">

            <div class="flex items-center gap-3">

                <div
                    class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div>

                    <h3 class="font-semibold text-gray-800">

                        {{ auth()->user()->name }}

                    </h3>

                    <p class="text-sm text-gray-500">

                        Administrator

                    </p>

                </div>

            </div>

        </div>

        {{-- Menu --}}
        <div class="flex-1 overflow-y-auto px-4 py-5">

            {{-- Dashboard --}}
            <p class="mb-2 text-xs font-semibold tracking-widest text-gray-400 uppercase">

                Dashboard

            </p>

            <ul class="space-y-2 mb-6">

                <li>

                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                        🏠

                        <span>Dashboard</span>

                    </a>

                </li>

            </ul>

            {{-- Master Data --}}
            <p class="mb-2 text-xs font-semibold tracking-widest text-gray-400 uppercase">

                Master Data

            </p>

            <ul class="space-y-2 mb-6">

                <li>

                    <a href="{{ route('employees.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('employees.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                        👥

                        <span>Data Karyawan</span>

                    </a>

                </li>

                <li>

                    <a href="{{ route('positions.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('positions.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                        💼

                        <span>Data Jabatan</span>

                    </a>

                </li>

                <li>

                    <a href="{{ route('deductions.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('deductions.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                        💰

                        <span>Data Potongan</span>

                    </a>

                </li>

            </ul>

            {{-- Transaksi --}}
            <p class="mb-2 text-xs font-semibold tracking-widest text-gray-400 uppercase">

                Transaksi

            </p>

            <ul class="space-y-2 mb-6">

                <li>

                    <a href="{{ route('payrolls.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('payrolls.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                        💵

                        <span>Penggajian</span>

                    </a>

                </li>

            </ul>

            {{-- Laporan --}}
            <p class="mb-2 text-xs font-semibold tracking-widest text-gray-400 uppercase">

                Laporan

            </p>

            <ul class="space-y-2 mb-6">

                <li>

                    <a href="{{ route('reports.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                        📊

                        <span>Laporan Penggajian</span>

                    </a>

                </li>

            </ul>

        </div>

        {{-- Bottom Menu --}}
        <div class="border-t border-gray-100 p-4 space-y-2">

            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-gray-100">

                ⚙️

                <span>Profil Saya</span>

            </a>

            <form action="{{ route('logout') }}" method="POST">

                @csrf

                <button
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition">

                    🚪

                    <span>Logout</span>

                </button>

            </form>

        </div>

    </div>

</aside>

{{-- Overlay Mobile --}}
<div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-20 hidden lg:hidden">
</div>

@push('scripts')
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggle = document.getElementById('sidebar-toggle');

        if (toggle) {

            toggle.addEventListener('click', () => {

                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');

            });

        }

        overlay?.addEventListener('click', () => {

            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');

        });
    </script>
@endpush