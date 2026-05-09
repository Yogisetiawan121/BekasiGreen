<x-layout>
    <x-slot:title>Bekasi Green - Home</x-slot>

    <!-- Hero Section -->
    <section class="relative h-[80vh] min-h-[600px] flex items-center justify-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 w-full h-full">
            <img src="{{ asset('images/hero.png') }}" alt="Eco-modern Vision" class="w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-transparent to-black/60"></div>
        </div>
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <div class="inline-block bg-green-600/90 backdrop-blur-sm text-white text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-6">
                The Eco-Modern Vision
            </div>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 tracking-tight drop-shadow-lg">
                Living in Harmony
            </h1>
            <p class="text-lg md:text-xl text-gray-100 font-medium mb-10 max-w-2xl mx-auto drop-shadow-md">
                Bekasi Green sets a new standard for urban living. We believe that modern luxury and environmental responsibility are not mutually exclusive. Our communities are designed to breathe, thrive, and sustain.
            </p>
        </div>
    </section>

    <!-- Sustainable Pillars Section -->
    <section class="py-24 bg-gray-50 dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">Our Sustainable Pillars</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto text-lg">Every property in the Bekasi Green network adheres to rigorous standards designed to minimize footprint and maximize well-being.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: Net-Zero Energy (Wide) -->
                <div class="col-span-1 md:col-span-2 relative rounded-2xl overflow-hidden shadow-lg group h-80">
                    <img src="{{ asset('images/solar.png') }}" alt="Net-Zero Energy" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 to-gray-900/20"></div>
                    <div class="absolute bottom-0 left-0 p-8 w-full">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center mb-4 text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Net-Zero Energy Standards</h3>
                        <p class="text-gray-200 max-w-lg">Integrating advanced solar arrays, passive cooling architecture, and smart grid technology to drastically reduce reliance on traditional energy sources.</p>
                    </div>
                </div>

                <!-- Card 2: Eco-Certifications -->
                <div class="col-span-1 bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-lg border border-gray-100 dark:border-gray-800 flex flex-col justify-center h-80 hover:shadow-xl transition-shadow">
                    <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-6 text-gray-700 dark:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Eco-Certifications</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6 text-sm flex-grow">All properties undergo stringent audits to achieve recognized environmental certifications, ensuring water conservation, low-impact materials, and indoor air quality.</p>
                    <div class="flex space-x-2">
                        <span class="bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-400 text-xs font-semibold px-2.5 py-1 rounded-md">LEED Platinum</span>
                        <span class="bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-300 text-xs font-semibold px-2.5 py-1 rounded-md">Green Mark</span>
                    </div>
                </div>

                <!-- Card 3: Community Green Spaces -->
                <div class="col-span-1 bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-lg border border-gray-100 dark:border-gray-800 flex flex-col justify-center h-80 hover:shadow-xl transition-shadow">
                    <div class="w-12 h-12 bg-pink-100 dark:bg-pink-900/40 rounded-full flex items-center justify-center mb-6 text-pink-600 dark:text-pink-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Community Green Spaces</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm flex-grow">We dedicate a minimum of 40% of development land to native landscaping, community gardens, and permeable green corridors that support local biodiversity.</p>
                </div>

                <!-- Card 4: Intelligent Water Systems (Wide) -->
                <div class="col-span-1 md:col-span-2 relative rounded-2xl overflow-hidden shadow-lg group h-80">
                    <img src="{{ asset('images/water.png') }}" alt="Intelligent Water Systems" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 to-gray-900/20"></div>
                    <div class="absolute bottom-0 left-0 p-8 w-full">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center mb-4 text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">Intelligent Water Systems</h3>
                        <p class="text-gray-200 max-w-lg">Implementing closed-loop rainwater harvesting and advanced greywater recycling to nurture our landscapes without straining municipal resources.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="bg-green-800 dark:bg-green-950 py-16 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/></pattern></defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-2/3 mb-8 md:mb-0">
                <h2 class="text-3xl font-bold text-white mb-4">Are you a sustainable developer?</h2>
                <p class="text-green-100 dark:text-green-200 text-lg mb-8 max-w-2xl">Join the Bekasi Green network. Certify your property to connect with a community of eco-conscious buyers who value design and environmental stewardship.</p>
                <div class="flex space-x-4">
                    <a href="#" class="bg-white text-green-800 hover:bg-green-50 px-6 py-3 rounded-full font-medium transition-colors shadow-sm">Apply for Certification</a>
                    <a href="#" class="border border-white text-white hover:bg-white/10 px-6 py-3 rounded-full font-medium transition-colors">Read the Standards</a>
                </div>
            </div>
            <div class="md:w-1/3 flex justify-center md:justify-end">
                <div class="w-48 h-48 rounded-full bg-green-700 border-4 border-green-600 flex items-center justify-center relative overflow-hidden shadow-2xl">
                    <div class="absolute inset-0 bg-black/10"></div>
                    <img src="{{ asset('images/water.png') }}" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-50" alt="Plant icon">
                    <svg class="w-20 h-20 text-green-300 relative z-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10zm-1-11v6h2v-6h3l-4-5-4 5h3z"/></svg>
                </div>
            </div>
        </div>
    </section>
</x-layout>
