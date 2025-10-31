<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Sport') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Data Sport</h3>

                    </div>

                    @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 text-center border">ID</th>
                                    <th class="p-2 text-center border">Name</th>
                                    <th class="p-2 text-center border">Description</th>
                                    <th class="p-2 text-center border">Location</th>
                                    <th class="p-2 text-center border">Created at</th>
                                    <th class="p-2 text-center border">Updated at</th>


                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sport as $sports)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-2 px-4 border text-center">{{ $loop->iteration }}</td>
                                    <td class="p-2 px-4 border text-center">{{ $sports->name }}</td>
                                    <td class="p-2 px-4 border text-center">{{ $sports->description}}</td>
                                    <td class="p-2 px-4 border text-center">{{ $sports->location}}</td>
                                    <td class="p-2 px-4 border text-center">{{ $sports->created_at->format('d-m-Y') }}</td>
                                    <td class="p-2 px-4 border text-center">{{ $sports->updated_at->format('d-m-Y') }}</td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="p-4 text-center text-gray-500">
                                        Belum ada data sport
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>