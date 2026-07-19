<footer class="mt-8 border-t border-gray-200 bg-white">

    <div class="px-6 py-4">

        <div class="flex flex-col items-center justify-between gap-4 text-center md:flex-row md:text-left">

            {{-- Copyright --}}
            <div>

                <h3 class="font-semibold text-gray-700">

                    Sistem Informasi Penggajian Karyawan

                </h3>

                <p class="mt-1 text-sm text-gray-500">

                    © {{ date('Y') }} Muhammad Nuradiyat.
                    All Rights Reserved.

                </p>

            </div>

            {{-- Informasi Sistem --}}
            <div class="text-sm text-gray-500">

                <p>

                    Laravel {{ Illuminate\Foundation\Application::VERSION }}

                </p>

                <p>

                    Version 1.0.0

                </p>

            </div>

        </div>

    </div>

</footer>
