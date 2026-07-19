<aside id="sidebar"
    class="fixed top-16 left-0 z-30 w-64 h-[calc(100vh-64px)]
    bg-white border-r border-gray-200 shadow-sm
    transition-transform duration-300
    -translate-x-full lg:translate-x-0">

    <div class="h-full px-4 py-6 overflow-y-auto">

        {{-- Menu Utama --}}
        <p class="mb-3 text-xs font-semibold tracking-widest text-gray-400 uppercase">
            Menu Utama
        </p>

        <ul class="space-y-2">

            {{-- Dashboard --}}
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                    <span class="text-lg">🏠</span>

                    <span class="ml-3 font-medium">
                        Dashboard
                    </span>

                </a>
            </li>

        </ul>

        {{-- Laporan --}}
        <p class="mt-8 mb-3 text-xs font-semibold tracking-widest text-gray-400 uppercase">
            Laporan
        </p>

        <ul class="space-y-2">

            <li>
                <a href="{{ route('reports.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                    <span class="text-lg">📊</span>

                    <span class="ml-3">
                        Laporan Penggajian
                    </span>

                </a>
            </li>

        </ul>

        {{-- Akun --}}
        <p class="mt-8 mb-3 text-xs font-semibold tracking-widest text-gray-400 uppercase">
            Akun
        </p>

        <ul class="space-y-2">

            <li>
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white shadow-md' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                    <span class="text-lg">👤</span>

                    <span class="ml-3">
                        Profil Saya
                    </span>

                </a>
            </li>

            <li>

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button
                        class="flex items-center w-full px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 transition">

                        <span class="text-lg">🚪</span>

                        <span class="ml-3">
                            Logout
                        </span>

                    </button>

                </form>

            </li>

        </ul>

    </div>

</aside>

{{-- Overlay Mobile --}}
<div id="sidebar-overlay" class="fixed inset-0 z-20 hidden bg-black/40 lg:hidden">
</div>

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

    overlay.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    });
</script>