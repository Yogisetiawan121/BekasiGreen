<x-layout hideMobileNav="true">
    <x-slot:title>The Oasis Residence - Bekasi Green</x-slot>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Image Gallery -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-10 h-auto lg:h-[500px]">
                <div class="lg:col-span-2 relative rounded-2xl overflow-hidden shadow-sm h-[300px] lg:h-full group cursor-pointer">
                    <img src="{{ asset('images/hero.png') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Main property view">
                    <div class="absolute top-4 left-4 flex space-x-2">
                        <span class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm text-green-800 dark:text-green-400 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">Eco-Certified</span>
                        <span class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm text-green-800 dark:text-green-400 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">New Launch</span>
                    </div>
                </div>
                <div class="hidden lg:flex flex-col gap-4 h-full">
                    <div class="rounded-2xl overflow-hidden shadow-sm h-1/2 relative group cursor-pointer">
                        <img src="{{ asset('images/interior.png') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Interior view">
                    </div>
                    <div class="rounded-2xl overflow-hidden shadow-sm h-1/2 relative group cursor-pointer">
                        <img src="{{ asset('images/water.png') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Garden view">
                        <div class="absolute inset-0 bg-black/30 flex items-center justify-center group-hover:bg-black/40 transition-colors">
                            <span class="text-white font-medium flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                View Gallery
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-10">
                <!-- Left Column: Details -->
                <div class="lg:w-2/3">
                    <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-2">The Oasis Residence</h1>
                    <p class="text-gray-600 dark:text-gray-400 flex items-center mb-6">
                        <svg class="w-5 h-5 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Jl. Boulevard Hijau, Kota Harapan Indah, Bekasi
                    </p>
                    <div class="text-4xl lg:text-5xl font-bold text-green-700 dark:text-green-400 mb-10">Rp 3.500.000.000</div>

                    <!-- Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-xl p-4 flex flex-col items-center justify-center text-center border border-gray-100 dark:border-gray-800">
                            <svg class="w-6 h-6 text-green-700 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                            <span class="font-bold text-gray-900 dark:text-white">240 sqm</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Land Area</span>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-xl p-4 flex flex-col items-center justify-center text-center border border-gray-100 dark:border-gray-800">
                            <svg class="w-6 h-6 text-green-700 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            <span class="font-bold text-gray-900 dark:text-white">4 Bedrooms</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Spacious</span>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-xl p-4 flex flex-col items-center justify-center text-center border border-gray-100 dark:border-gray-800">
                            <svg class="w-6 h-6 text-green-700 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path></svg>
                            <span class="font-bold text-gray-900 dark:text-white">3 Bathrooms</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">En-suite</span>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-900 rounded-xl p-4 flex flex-col items-center justify-center text-center border border-gray-100 dark:border-gray-800">
                            <svg class="w-6 h-6 text-green-700 dark:text-green-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            <span class="font-bold text-gray-900 dark:text-white">2 Cars</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Carport</span>
                        </div>
                    </div>

                    <!-- Sustainable Features -->
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-2xl p-6 lg:p-8 mb-10 border border-gray-100 dark:border-gray-800">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            Sustainable Features
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="flex items-start">
                                <div class="w-10 h-10 rounded-full bg-green-700 text-white flex items-center justify-center flex-shrink-0 mr-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">Solar Ready Integration</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Pre-wired infrastructure supporting up to 5kW solar panel systems to offset daily energy consumption.</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-10 h-10 rounded-full bg-green-700 text-white flex items-center justify-center flex-shrink-0 mr-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">Rainwater Harvesting</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Integrated 2000L underground tank filtering rainwater for garden irrigation and exterior cleaning.</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-10 h-10 rounded-full bg-green-700 text-white flex items-center justify-center flex-shrink-0 mr-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 dark:text-white mb-1">Passive Cooling Design</h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Architecturally optimized for cross-ventilation, reducing reliance on artificial air conditioning.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Neighborhood & Map -->
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Neighborhood & Map</h3>
                        <div class="h-64 md:h-80 w-full rounded-2xl overflow-hidden bg-gray-200 dark:bg-gray-800 shadow-inner relative">
                            <div class="absolute inset-0 bg-[url('https://api.maptiler.com/maps/basic-v2/256/12/3241/2153.png?key=get_your_own_OpIi9ZULNHzrESv6T2vL')] bg-cover bg-center mix-blend-overlay opacity-80"></div>
                            <div class="absolute inset-0 bg-green-900/10 mix-blend-multiply"></div>
                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 flex flex-col items-center">
                                <div class="bg-green-700 text-white p-3 rounded-full shadow-lg border-2 border-white z-10 relative animate-bounce">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Sidebar -->
                <div class="lg:w-1/3">
                    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-800 p-6 sticky top-24">
                        <div class="flex items-center mb-6 pb-6 border-b border-gray-100 dark:border-gray-800">
                            <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=E5F2EB&color=0D6B22&size=64" alt="Agent Budi Santoso" class="w-16 h-16 rounded-full mr-4">
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-lg">Budi Santoso</h3>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">Senior Eco-Property Consultant</p>
                            </div>
                        </div>

                        <div class="space-y-4 mb-6">
                            <button class="w-full bg-green-800 text-white py-3.5 px-4 rounded-xl font-medium hover:bg-green-900 transition-colors flex justify-center items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Book Inspection
                            </button>
                            <button class="w-full bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-700 py-3.5 px-4 rounded-xl font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors flex justify-center items-center shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                Message Agent
                            </button>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 flex items-start border border-green-100 dark:border-green-900/40">
                            <div class="text-green-600 dark:text-green-400 mt-0.5 mr-3 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                                This property has been verified for its sustainability claims by the Bekasi Green Council.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Fixed Action Bar -->
        <div class="lg:hidden fixed bottom-0 left-0 w-full bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800 p-4 z-50 flex gap-3 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] pb-safe">
            <button class="flex-1 bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-700 py-3 rounded-xl font-medium hover:bg-gray-50 dark:hover:bg-gray-700 flex justify-center items-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            </button>
            <button class="flex-[3] bg-green-800 text-white py-3 rounded-xl font-medium hover:bg-green-900 flex justify-center items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Book Inspection
            </button>
        </div>
</x-layout>