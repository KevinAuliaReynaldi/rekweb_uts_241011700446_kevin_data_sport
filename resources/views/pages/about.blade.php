<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8j">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">Profil Mahasiswa</h1>
                    
                    <div class="flex flex-col md:flex-row gap-8 items-start">
                        <!-- Foto Profil -->
                        <div class="flex-shrink-0 mx-auto md:mx-0">
                            <div class="relative">
                                <img class="h-48 w-48 rounded-full object-cover border-4 border-gray-200 shadow-lg" 
                                     src="{{ asset('images/profile.jpg') }}" 
                                     alt="Foto Profil Kevin Aulia Reynaldi"
                                     onerror="this.src='https://via.placeholder.com/192x192/3B82F6/FFFFFF?text=Photo'">
                            </div>
                        </div>
                        
                        <!-- Data Profil -->
                        <div class="flex-1 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Nama Lengkap</label>
                                    <p class="text-lg font-semibold text-gray-900">Kevin Aulia Reynaldi</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">NIM</label>
                                    <p class="text-lg font-semibold text-gray-900">241011700446</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Program Studi</label>
                                    <p class="text-lg font-semibold text-gray-900">Sistem Informasi</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Tempat/Tanggal Lahir</label>
                                    <p class="text-lg font-semibold text-gray-900">Jakarta, 27 November 2002</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                                    <p class="text-lg font-semibold text-gray-900 break-all">kevinauliareynaldi@gmail.com</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 mb-1">No Telepon</label>
                                    <p class="text-lg font-semibold text-gray-900">+62 895-2979-7205</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Tambahan</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-600">
                                Website ini dibuat untuk memenuhi tugas Ujian Tengah Semester Mata Kuliah Rekayasa Web 
                                dengan menggunakan framework Laravel.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>