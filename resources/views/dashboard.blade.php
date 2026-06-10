<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('किसान रिकॉर्ड प्रबंधन (Farmer Records Management)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-md" role="alert">
                    <p class="font-bold">सफलता!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 text-sm">कुल रिकॉर्ड (Total Records)</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $farmers->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-100 rounded-full">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 text-sm">कुल भुगतान (Total Payment)</p>
                            <p class="text-2xl font-bold text-gray-800">₹{{ number_format($farmers->sum('total_payment'), 2) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-100 rounded-full">
                            <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500 text-sm">कुल किसान (Total Farmers)</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $farmers->unique('farmer_name')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Button -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-800">सभी रिकॉर्ड (All Records)</h3>
                <button onclick="openModal()" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-200 transform hover:scale-105">
                    <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    नया रिकॉर्ड जोड़ें (Add New Record)
                </button>
            </div>

            <!-- Records Table - Responsive -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-gray-800 to-gray-900">
                            <tr>
                                @if(auth()->user()->role === 'admin')
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">उपयोगकर्ता (User)</th>
                                @endif
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">किसान का नाम (Farmer Name)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">पिता का नाम (Father's Name)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">समय (घंटे) [Time]</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">उपकरण (Tool)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">दर/घंटा (Rate/Hour)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">कुल भुगतान (Total Payment)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">तिथि और दिन (Date & Day)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">कार्रवाई (Actions)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($farmers as $farmer)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    @if(auth()->user()->role === 'admin')
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $farmer->user->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $farmer->user->email }}</div>
                                        </td>
                                    @endif
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $farmer->farmer_name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $farmer->fathers_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">{{ $farmer->time_hours }} घंटे (hrs)</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $farmer->tool }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">₹{{ number_format($farmer->rate_per_hour, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">₹{{ number_format($farmer->total_payment, 2) }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $farmer->created_at->format('d/m/Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $farmer->created_at->format('l') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick='editRecord(@json($farmer))' class="text-indigo-600 hover:text-indigo-900 mr-3" title="Edit">
                                            <svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <form action="{{ route('farmers.destroy', $farmer) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('क्या आप इस रिकॉर्ड को हटाना चाहते हैं? (Are you sure you want to delete this record?)')" class="text-red-600 hover:text-red-900" title="Delete">
                                                <svg class="inline w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? 9 : 8 }}" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500">कोई रिकॉर्ड नहीं मिला। कृपया "नया रिकॉर्ड जोड़ें" पर क्लिक करें। (No records found. Click "Add New Record" to get started.)</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal with Better Design - Hindi Labels -->
    <div id="myModal" class="fixed inset-0 bg-black bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-xl rounded-xl bg-white animate-modal">
            <div class="flex justify-between items-center mb-4 pb-2 border-b">
                <h3 id="modalTitle" class="text-xl font-bold text-gray-800">नया रिकॉर्ड जोड़ें (Add New Record)</h3>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            
            <form id="farmerForm" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" id="method" name="_method" value="POST">
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">किसान का नाम (Farmer Name) <span class="text-red-500">*</span></label>
                    <input type="text" id="farmer_name" name="farmer_name" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="जैसे: राजेश कुमार">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">पिता का नाम (Father's Name) <span class="text-red-500">*</span></label>
                    <input type="text" id="fathers_name" name="fathers_name" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="जैसे: राम सिंह">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">समय (घंटे में) [Time in Hours] <span class="text-red-500">*</span></label>
                    <input type="number" step="0.5" id="time_hours" name="time_hours" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="जैसे: 2.5 (2 घंटे 30 मिनट के लिए)">
                    <p class="text-xs text-gray-500 mt-1">उदाहरण: 2.5 = 2 घंटे 30 मिनट</p>
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">उपकरण (Tool) <span class="text-red-500">*</span></label>
                    <input type="text" id="tool" name="tool" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="जैसे: ट्रैक्टर, हार्वेस्टर, कल्टीवेटर">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">दर प्रति घंटा (Rate per Hour) ₹ <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" id="rate_per_hour" name="rate_per_hour" required 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="जैसे: 400">
                </div>
                
                <div class="bg-blue-50 p-3 rounded-lg">
                    <p class="text-sm text-blue-800 font-semibold">कुल भुगतान की गणना: समय × दर प्रति घंटा</p>
                    <p class="text-xs text-blue-600">(Total Payment Calculation: Time × Rate per Hour)</p>
                </div>
                
                <div class="flex justify-end gap-3 pt-4">
                    <button type="button" onclick="closeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg transition duration-200">
                        रद्द करें (Cancel)
                    </button>
                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-5 py-2 rounded-lg transition duration-200 shadow-md">
                        सहेजें (Save Record)
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        @keyframes modalFade {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .animate-modal {
            animation: modalFade 0.3s ease-out;
        }
        
        /* Mobile Responsive */
        @media (max-width: 640px) {
            .stats-card {
                margin-bottom: 1rem;
            }
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Responsive table for mobile */
        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }
            th, td {
                padding: 8px 4px;
            }
        }
    </style>

    <script>
        function openModal() {
            document.getElementById('myModal').classList.remove('hidden');
            document.getElementById('modalTitle').innerText = 'नया रिकॉर्ड जोड़ें (Add New Record)';
            document.getElementById('farmerForm').action = '{{ route("farmers.store") }}';
            document.getElementById('method').value = 'POST';
            document.getElementById('farmerForm').reset();
        }
        
        function closeModal() {
            document.getElementById('myModal').classList.add('hidden');
        }
        
        function editRecord(farmer) {
            document.getElementById('myModal').classList.remove('hidden');
            document.getElementById('modalTitle').innerText = 'रिकॉर्ड संपादित करें (Edit Record)';
            document.getElementById('farmerForm').action = `/farmers/${farmer.id}`;
            document.getElementById('method').value = 'PUT';
            
            document.getElementById('farmer_name').value = farmer.farmer_name;
            document.getElementById('fathers_name').value = farmer.fathers_name;
            document.getElementById('time_hours').value = farmer.time_hours;
            document.getElementById('tool').value = farmer.tool;
            document.getElementById('rate_per_hour').value = farmer.rate_per_hour;
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('myModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</x-app-layout>