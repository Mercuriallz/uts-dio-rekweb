<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex items-center p-4 bg-white rounded-lg shadow-md w-full max-w-md">
                    <div class="flex-shrink-0 w-16 h-16 bg-gray-200 rounded-full">
                        <img src="{{ asset('images/profile.png') }}" alt="Profile" class="w-16 h-16 rounded-full object-cover">
                    </div>

                    <div class="ml-5">
                        <p class="font-semibold text-gray-800">Ramanda Dio.</p>
                        <p class="text-gray-600"><span class="font-semibold">NIM:</span> 241011700424</p>
                        <p class="text-gray-600"><span class="font-semibold">Program Studi:</span> Sistem Informasi</p>
                        <p class="text-gray-600"><span class="font-semibold">Tempat/Tanggal Lahir:</span> Jakarta / 24-April-2001</p>
                        <p class="text-gray-600"><span class="font-semibold">Email/No Telpon:</span> ramandadiio@gmail.com / 089680040940</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>