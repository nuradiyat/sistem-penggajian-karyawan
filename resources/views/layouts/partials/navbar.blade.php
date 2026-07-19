<nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow-sm">

    <div class="flex items-center justify-between h-16 px-6">

        {{-- Logo --}}
        <div class="flex items-center gap-4">

            {{-- Button Sidebar Mobile --}}
            <button id="sidebar-toggle" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition">

                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-700" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />

                </svg>

            </button>

            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-blue-600 flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-6h13v6M9 5v6h13V5M3 5h4v14H3V5z" />

                    </svg>

                </div>

                <div class="hidden sm:block">

                    <h1 class="font-bold text-gray-800">

                        Sistem Informasi Penggajian

                    </h1>

                    <p class="text-xs text-gray-500">

                        Employee Payroll Management

                    </p>

                </div>

            </a>

        </div>

        {{-- Right --}}
        <div class="flex items-center gap-5">

            {{-- Date --}}
            <div class="hidden md:block text-right">

                <p class="text-sm font-medium text-gray-700">

                    {{ now()->translatedFormat('l') }}

                </p>

                <p class="text-xs text-gray-500">

                    {{ now()->translatedFormat('d F Y') }}

                </p>

            </div>

            {{-- User --}}
            <div class="relative">

                <button id="user-menu-button"
                    class="flex items-center gap-3 rounded-xl hover:bg-gray-100 px-2 py-1 transition">

                    {{-- Avatar --}}
                    <div
                        class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <div class="hidden md:block text-left">

                        <p class="font-semibold text-gray-800">

                            {{ auth()->user()->name }}

                        </p>

                        <p class="text-xs text-gray-500">

                            {{ auth()->user()->role }}

                        </p>

                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />

                    </svg>

                </button>

                {{-- Dropdown --}}
                <div id="user-dropdown"
                    class="hidden absolute right-0 mt-3 w-60 bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">

                    <div class="px-5 py-4 bg-gray-50">

                        <h4 class="font-semibold text-gray-800">

                            {{ auth()->user()->name }}

                        </h4>

                        <p class="text-sm text-gray-500">

                            {{ auth()->user()->email }}

                        </p>

                        <span class="inline-block mt-2 px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700">

                            {{ auth()->user()->role }}

                        </span>

                    </div>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50">

                        <span>👤</span>

                        <span>Profil Saya</span>

                    </a>

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button class="w-full text-left flex items-center gap-3 px-5 py-3 text-red-600 hover:bg-red-50">

                            <span>🚪</span>

                            <span>Logout</span>

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const button = document.getElementById('user-menu-button');
        const menu = document.getElementById('user-dropdown');

        if (button) {

            button.addEventListener('click', function(e) {

                e.stopPropagation();

                menu.classList.toggle('hidden');

            });

        }

        document.addEventListener('click', function() {

            menu.classList.add('hidden');

        });

    });
</script>