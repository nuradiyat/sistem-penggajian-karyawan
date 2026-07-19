{{-- Success --}}
@if (session('success'))
    <div id="alert-success"
        class="relative flex items-start gap-4 p-4 mb-5 border border-green-200 bg-green-50 rounded-xl">

        <div class="text-2xl">
            ✅
        </div>

        <div class="flex-1">

            <h4 class="font-semibold text-green-700">
                Berhasil
            </h4>

            <p class="mt-1 text-sm text-green-600">
                {{ session('success') }}
            </p>

        </div>

        <button onclick="closeAlert('alert-success')" class="text-green-700 hover:text-green-900 text-lg font-bold">

            ×

        </button>

    </div>
@endif


{{-- Error --}}
@if (session('error'))
    <div id="alert-error" class="relative flex items-start gap-4 p-4 mb-5 border border-red-200 bg-red-50 rounded-xl">

        <div class="text-2xl">
            ❌
        </div>

        <div class="flex-1">

            <h4 class="font-semibold text-red-700">
                Gagal
            </h4>

            <p class="mt-1 text-sm text-red-600">
                {{ session('error') }}
            </p>

        </div>

        <button onclick="closeAlert('alert-error')" class="text-red-700 hover:text-red-900 text-lg font-bold">

            ×

        </button>

    </div>
@endif


{{-- Warning --}}
@if (session('warning'))
    <div id="alert-warning"
        class="relative flex items-start gap-4 p-4 mb-5 border border-yellow-200 bg-yellow-50 rounded-xl">

        <div class="text-2xl">
            ⚠️
        </div>

        <div class="flex-1">

            <h4 class="font-semibold text-yellow-700">
                Peringatan
            </h4>

            <p class="mt-1 text-sm text-yellow-700">
                {{ session('warning') }}
            </p>

        </div>

        <button onclick="closeAlert('alert-warning')" class="text-yellow-700 hover:text-yellow-900 text-lg font-bold">

            ×

        </button>

    </div>
@endif


{{-- Info --}}
@if (session('info'))
    <div id="alert-info" class="relative flex items-start gap-4 p-4 mb-5 border border-blue-200 bg-blue-50 rounded-xl">

        <div class="text-2xl">
            ℹ️
        </div>

        <div class="flex-1">

            <h4 class="font-semibold text-blue-700">
                Informasi
            </h4>

            <p class="mt-1 text-sm text-blue-600">
                {{ session('info') }}
            </p>

        </div>

        <button onclick="closeAlert('alert-info')" class="text-blue-700 hover:text-blue-900 text-lg font-bold">

            ×

        </button>

    </div>
@endif


{{-- Validation Error --}}
@if ($errors->any())

    <div id="alert-validation" class="relative p-5 mb-5 border border-red-200 bg-red-50 rounded-xl">

        <div class="flex items-center mb-3">

            <span class="text-xl mr-2">
                ❌
            </span>

            <h4 class="font-semibold text-red-700">

                Terjadi Kesalahan

            </h4>

        </div>

        <ul class="ml-7 list-disc text-sm text-red-600 space-y-1">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif


<script>
    function closeAlert(id) {

        const alert = document.getElementById(id);

        if (alert) {

            alert.remove();

        }

    }

    setTimeout(() => {

        document.querySelectorAll('[id^="alert-"]').forEach(function(alert) {

            alert.remove();

        });

    }, 5000);
</script>