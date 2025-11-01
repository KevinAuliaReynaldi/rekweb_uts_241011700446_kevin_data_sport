<x-app-layout>
    <!-- Header section dengan judul halaman -->
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }} <!-- Judul dashboard dari file translation -->
        </h2>
    </x-slot>

    <div class="py-12">
        <!-- Container utama dengan max-width dan padding responsive -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Card putih dengan shadow dan rounded corners -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Header welcome message -->
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-800 mb-4">
                            Selamat Datang Pada Website Mahasiswa Sistem Informasi
                        </h1>
                        <p class="text-lg text-gray-600">
                            Website ini dibuat untuk memenuhi tugas Ujian Tengah Semester Mata Kuliah Rekayasa Web
                        </p>
                    </div>

                    <!-- Info box menampilkan data user yang login -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <!-- Icon informasi -->
                                <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <!-- Menampilkan nama dan email user yang login -->
                                <p class="text-sm text-blue-700">
                                    Anda login sebagai: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Grid statistik cepat (quick stats) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <!-- Card: Total Sports -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                                    <!-- Icon sports -->
                                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Total Sports</h3>
                                    <!-- Menghitung total sports dari database -->
                                    <p class="text-2xl font-bold text-blue-600">{{ \App\Models\Sport::count() }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Active Events -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                                    <!-- Icon events aktif -->
                                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Active Events</h3>
                                    <!-- Statis: 4 events aktif -->
                                    <p class="text-2xl font-bold text-green-600">4 Events</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Locations -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 bg-purple-100 rounded-md p-3">
                                    <!-- Icon lokasi -->
                                    <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-medium text-gray-900">Locations</h3>
                                    <!-- Statis: 4 lokasi -->
                                    <p class="text-2xl font-bold text-purple-600">4 Locations</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>