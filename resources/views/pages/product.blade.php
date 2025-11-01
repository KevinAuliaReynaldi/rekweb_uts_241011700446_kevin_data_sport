<x-app-layout>
    <!-- Header section dengan judul halaman Product -->
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <!-- Main container dengan responsive padding -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- White card dengan shadow dan rounded corners -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Page title -->
                    <h1 class="text-2xl font-bold text-gray-800 mb-6">Daftar Sports</h1>
                    
                    <!-- Table container dengan overflow untuk mobile -->
                    <div class="overflow-x-auto border border-gray-200 rounded-lg mt-4">
                        <table class="min-w-full divide-y divide-gray-200" id="sports-table">
                            <!-- Table header dengan search controls -->
                            <thead class="bg-gray-50">
                                <!-- Row untuk controls (entries dan search) -->
                                <tr>
                                    <th colspan="6" class="px-4 py-3 text-left bg-white border-b">
                                        <div class="flex justify-between items-center">
                                            <!-- Entries control - pilih jumlah data per halaman -->
                                            <div class="flex items-center space-x-2">
                                                <span class="text-sm text-gray-600">Show</span>
                                                <select id="entries-select" class="border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500">
                                                    <option value="5">5</option>
                                                    <option value="10" selected>10</option>
                                                    <option value="25">25</option>
                                                    <option value="50">50</option>
                                                </select>
                                                <span class="text-sm text-gray-600">entries</span>
                                            </div>

                                            <!-- Search control - input pencarian real-time -->
                                            <div class="flex items-center space-x-2">
                                                <span class="text-sm text-gray-600">Search:</span>
                                                <input type="text" id="search-input" placeholder="Search..." 
                                                    class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500 w-40 md:w-64">
                                            </div>
                                        </div>
                                    </th>
                                </tr>
                                <!-- Row untuk column headers -->
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                                        No
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                                        Name
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                                        Deskripsi
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                                        Tanggal Mulai
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                                        Tanggal Selesai
                                    </th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                                        Lokasi
                                    </th>
                                </tr>
                            </thead>
                            <!-- Table body dengan data dari controller -->
                            <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                                <!-- Loop melalui data sports dari controller -->
                                @foreach($sports as $index => $sport)
                                <tr class="hover:bg-gray-50">
                                    <!-- Nomor urut -->
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 border-b">
                                        {{ $index + 1 }}
                                    </td>
                                    <!-- Nama sport -->
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 border-b">
                                        {{ $sport->name_sport }}
                                    </td>
                                    <!-- Deskripsi sport -->
                                    <td class="px-4 py-3 text-sm text-gray-900 border-b max-w-xs">
                                        {{ $sport->description }}
                                    </td>
                                    <!-- Tanggal mulai (format Indonesia) -->
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 border-b">
                                        {{ \Carbon\Carbon::parse($sport->on_date)->format('d/m/Y') }}
                                    </td>
                                    <!-- Tanggal selesai (format Indonesia) -->
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 border-b">
                                        {{ \Carbon\Carbon::parse($sport->off_date)->format('d/m/Y') }}
                                    </td>
                                    <!-- Lokasi sport -->
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 border-b">
                                        {{ $sport->location }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer dengan info dan pagination -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mt-4 space-y-4 md:space-y-0">
                        <!-- Info jumlah data yang ditampilkan -->
                        <div class="text-sm text-gray-600">
                            Showing <span id="showing-start">1</span> to <span id="showing-end">{{ count($sports) }}</span> of <span id="total-entries">{{ count($sports) }}</span> entries
                        </div>

                        <!-- Pagination buttons -->
                        <div class="flex space-x-1" id="pagination">
                            <button id="prev-btn" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed border border-gray-300" disabled>
                                Previous
                            </button>
                            <button id="next-btn" class="px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed border border-gray-300">
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // JavaScript untuk fungsi table (pagination dan search)
        document.addEventListener('DOMContentLoaded', function() {
            // Get DOM elements
            const tableBody = document.getElementById('table-body');
            const entriesSelect = document.getElementById('entries-select');
            const searchInput = document.getElementById('search-input');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const showingStart = document.getElementById('showing-start');
            const showingEnd = document.getElementById('showing-end');
            const totalEntries = document.getElementById('total-entries');

            // State variables
            let currentPage = 1;
            let entriesPerPage = parseInt(entriesSelect.value);
            let allRows = Array.from(tableBody.getElementsByTagName('tr'));
            let filteredRows = allRows;

            // Initialize table on page load
            updateTable();

            // Event listener untuk change entries per page
            entriesSelect.addEventListener('change', function() {
                entriesPerPage = parseInt(this.value);
                currentPage = 1;
                updateTable();
            });

            // Event listener untuk real-time search
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                // Filter rows berdasarkan search term
                filteredRows = allRows.filter(row => {
                    const cells = row.getElementsByTagName('td');
                    for (let cell of cells) {
                        if (cell.textContent.toLowerCase().includes(searchTerm)) {
                            return true;
                        }
                    }
                    return false;
                });
                currentPage = 1;
                updateTable();
            });

            // Event listener untuk previous button
            prevBtn.addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    updateTable();
                }
            });

            // Event listener untuk next button
            nextBtn.addEventListener('click', function() {
                const totalPages = Math.ceil(filteredRows.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    updateTable();
                }
            });

            // Function untuk update table display
            function updateTable() {
                // Hide semua rows terlebih dahulu
                allRows.forEach(row => row.style.display = 'none');

                // Calculate pagination range
                const startIndex = (currentPage - 1) * entriesPerPage;
                const endIndex = startIndex + entriesPerPage;
                const currentRows = filteredRows.slice(startIndex, endIndex);

                // Show rows untuk current page
                currentRows.forEach(row => row.style.display = 'table-row');

                // Update showing info text
                const totalFiltered = filteredRows.length;
                const totalAll = allRows.length;
                
                showingStart.textContent = totalFiltered > 0 ? startIndex + 1 : 0;
                showingEnd.textContent = Math.min(endIndex, totalFiltered);
                totalEntries.textContent = totalFiltered;

                // Update pagination buttons state
                const totalPages = Math.ceil(totalFiltered / entriesPerPage);
                
                prevBtn.disabled = currentPage === 1;
                nextBtn.disabled = currentPage === totalPages || totalPages === 0;

                // Update row numbers untuk current page
                currentRows.forEac  h((row, index) => {
                    row.cells[0].textContent = startIndex + index + 1;
                });
            }
        });
    </script>

    <style>
        /* Styling untuk form controls */
        #entries-select, #search-input {
            transition: all 0.2s ease;
        }

        /* Focus state styling */
        #entries-select:focus, #search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.5);
        }

        /* Pagination buttons styling */
        #prev-btn, #next-btn {
            transition: all 0.2s ease;
        }

        /* Hover effect untuk pagination buttons */
        #prev-btn:hover:not(:disabled), #next-btn:hover:not(:disabled) {
            background-color: #d1d5db;
        }

        /* Table border styling */
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #e5e7eb;
        }
    </style>
</x-app-layout>