<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Drop Point</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-200">

    <div class="max-w-2xl mx-auto mt-10 bg-white rounded-lg shadow-md p-6">

        <h2 class="text-2xl font-bold mb-6">
            Edit Drop Point
        </h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('dpo.update', $dpo->kode_drop_point) }}"
            method="POST">

            @csrf
            @method('PUT')

            <!-- Kode Drop Point -->
            <div class="mb-4">
                <label
                    class="block mb-2 text-sm font-medium text-gray-900">
                    Kode Drop Point
                </label>

                <input
                    type="text"
                    value="{{ $dpo->kode_drop_point }}"
                    class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                    disabled>
            </div>

            <!-- Branch -->
            <div class="mb-4">
                <label
                    for="kode_branch"
                    class="block mb-2 text-sm font-medium text-gray-900">
                    Kode Branch
                </label>

                <select
                    name="kode_branch"
                    id="kode_branch"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                    required>

                    @foreach ($kode_branchs as $branch)
                        <option
                            value="{{ $branch->kode_branch }}"
                            {{ $dpo->kode_branch == $branch->kode_branch ? 'selected' : '' }}>
                            {{ $branch->kode_branch }} - {{ $branch->city }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- Nama Drop Point -->
            <div class="mb-4">
                <label
                    for="name_drop_point"
                    class="block mb-2 text-sm font-medium text-gray-900">
                    Nama Drop Point
                </label>

                <input
                    type="text"
                    name="name_drop_point"
                    id="name_drop_point"
                    value="{{ $dpo->name_drop_point }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                    required>
            </div>

            <!-- Alamat -->
            <div class="mb-4">
                <label
                    for="address_drop_point"
                    class="block mb-2 text-sm font-medium text-gray-900">
                    Alamat Drop Point
                </label>

                <textarea
                    name="address_drop_point"
                    id="address_drop_point"
                    rows="3"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                    required>{{ $dpo->address_drop_point }}</textarea>
            </div>

            <!-- Google Maps -->
            <div class="mb-6">
                <label
                    for="google_maps_drop_point"
                    class="block mb-2 text-sm font-medium text-gray-900">
                    Google Maps
                </label>

                <input
                    type="text"
                    name="google_maps_drop_point"
                    id="google_maps_drop_point"
                    value="{{ $dpo->google_maps_drop_point }}"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                    required>
            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5">
                    Update
                </button>

                <a
                    href="{{ route('dpo.index') }}"
                    class="text-gray-900 bg-gray-200 hover:bg-gray-300 font-medium rounded-lg text-sm px-5 py-2.5">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</body>
</html>