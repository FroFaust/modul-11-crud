<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Drop Point Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
</head>

<body class="bg-gray-200">

    <div class="bg-white rounded-lg shadow-md p-6">

        <div class="flex flex-col md:flex-row gap-4 mb-6 mt-4 justify-center items-center">

            <div class="relative inline-block w-full md:w-1/4">
                <button
                    id="dropdownButton"
                    type="button"
                    class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded w-full">
                    Pilih Cabang
                </button>

                <div
                    id="dropdownMenu"
                    class="absolute hidden bg-white rounded-md shadow-lg mt-2 w-full z-10">

                    @foreach ($kode_branchs as $branch)
                        <a
                            href="#"
                            class="block px-4 py-2 text-gray-800 hover:bg-gray-100">
                            {{ $branch->city }}
                        </a>
                    @endforeach

                </div>
            </div>

            <button
                class="bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded w-full md:w-1/4 py-2 px-4"
                data-modal-target="authentication-modal"
                data-modal-toggle="authentication-modal"
                type="button">
                Tambah Drop Point
            </button>

        </div>

                <!-- Modal Tambah Drop Point -->
        <div
            id="authentication-modal"
            tabindex="-1"
            aria-hidden="true"
            class="hidden fixed inset-0 z-50 items-center justify-center w-full h-full bg-black bg-opacity-50">

            <div class="relative p-4 w-full max-w-md max-h-full">

                <div class="relative bg-white rounded-lg shadow">

                    <div class="flex items-center justify-between p-4 border-b rounded-t">
                        <h3 class="text-xl font-semibold text-gray-900">
                            Tambah Drop Point
                        </h3>

                        <button
                            type="button"
                            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            data-modal-hide="authentication-modal">
                            ✕
                        </button>
                    </div>

                    <div class="p-4">

                        <form action="{{ route('dpo.add') }}" method="POST">
                            @csrf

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

                                    <option value="">Pilih Branch</option>

                                    @foreach ($kode_branchs as $branch)
                                        <option value="{{ $branch->kode_branch }}">
                                            {{ $branch->kode_branch }} - {{ $branch->city }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <!-- Nama -->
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
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                    placeholder="Masukkan nama drop point"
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
                                    placeholder="Masukkan alamat drop point"
                                    required></textarea>
                            </div>

                            <!-- Google Maps -->
                            <div class="mb-4">
                                <label
                                    for="google_maps_drop_point"
                                    class="block mb-2 text-sm font-medium text-gray-900">
                                    Google Maps
                                </label>

                                <input
                                    type="text"
                                    name="google_maps_drop_point"
                                    id="google_maps_drop_point"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5"
                                    placeholder="Masukkan link Google Maps"
                                    required>
                            </div>

                            <button
                                type="submit"
                                class="w-full text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                Simpan
                            </button>

                        </form>

                    </div>

                </div>

            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="max-w-full overflow-x-auto rounded-lg border border-black">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            No.
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Kode Cabang
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Nama Drop Point
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Alamat Drop Point
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Link Google Maps
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">

                    @php
                        $i = 1;
                    @endphp

                    @foreach ($drop_points as $drop_point)
                        <tr>

                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $i++ }}.
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $drop_point->kode_branch }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $drop_point->name_drop_point }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $drop_point->address_drop_point }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $drop_point->google_maps_drop_point }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">

                                <div class="flex space-x-2">

                                    <a
                                        href="{{ route('dpo.edit', $drop_point->kode_drop_point) }}"
                                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('dpo.destroy', $drop_point->kode_drop_point) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                            type="submit"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

    <script>
        const dropdownButton = document.getElementById('dropdownButton');
        const dropdownMenu = document.getElementById('dropdownMenu');

        dropdownButton.addEventListener('click', function () {
            dropdownMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', function (event) {
            if (
                !dropdownButton.contains(event.target) &&
                !dropdownMenu.contains(event.target)
            ) {
                dropdownMenu.classList.add('hidden');
            }
        });
    </script>

</body>
</html>