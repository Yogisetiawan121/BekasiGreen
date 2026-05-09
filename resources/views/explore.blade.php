<x-layout>
    <x-slot:title>Bekasi Green - Explore Properties</x-slot>

    <div class="flex flex-col lg:flex-row min-h-[calc(100vh-80px)]">
        <!-- Sidebar Filters -->
        <aside class="hidden lg:flex w-72 bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 flex-shrink-0 flex-col h-[calc(100vh-80px)] sticky top-20 overflow-y-auto">
            <div class="p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Filters</h2>
                <div class="mb-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-12 pr-4 py-2 border border-gray-300 dark:border-gray-700 rounded-full leading-5 bg-gray-50 dark:bg-gray-800 dark:text-gray-200 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 sm:text-sm" placeholder="Search locations, zip...">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Price Range (IDR)</label>
                    <div class="flex items-center space-x-2">
                        <input type="text" placeholder="Min" class="w-full border border-gray-300 dark:border-gray-700 rounded-md py-2 px-3 text-sm focus:ring-green-500 focus:border-green-500 bg-gray-50 dark:bg-gray-800 dark:text-gray-200">
                        <span class="text-gray-500">-</span>
                        <input type="text" placeholder="Max" class="w-full border border-gray-300 dark:border-gray-700 rounded-md py-2 px-3 text-sm focus:ring-green-500 focus:border-green-500 bg-gray-50 dark:bg-gray-800 dark:text-gray-200">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Property Type</label>
                    <div class="space-y-3">
                        <div class="flex items-center"><input id="type-townhouse" type="checkbox" checked class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"><label for="type-townhouse" class="ml-2 block text-sm text-gray-900 dark:text-gray-200">Eco-Townhouse</label></div>
                        <div class="flex items-center"><input id="type-apartment" type="checkbox" checked class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"><label for="type-apartment" class="ml-2 block text-sm text-gray-900 dark:text-gray-200">Green Apartment</label></div>
                        <div class="flex items-center"><input id="type-villa" type="checkbox" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"><label for="type-villa" class="ml-2 block text-sm text-gray-900 dark:text-gray-200">Solar Villa</label></div>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bedrooms</label>
                    <div class="flex space-x-3">
                        <button class="w-10 h-10 rounded-full border border-gray-300 dark:border-gray-600 dark:text-gray-300 flex items-center justify-center text-sm hover:border-green-500 hover:text-green-600">1</button>
                        <button class="w-10 h-10 rounded-full bg-green-800 text-white flex items-center justify-center text-sm font-medium">2</button>
                        <button class="w-10 h-10 rounded-full border border-gray-300 dark:border-gray-600 dark:text-gray-300 flex items-center justify-center text-sm hover:border-green-500 hover:text-green-600">3</button>
                        <button class="w-10 h-10 rounded-full border border-gray-300 dark:border-gray-600 dark:text-gray-300 flex items-center justify-center text-sm hover:border-green-500 hover:text-green-600">4+</button>
                    </div>
                </div>
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kecamatan</label>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-green-800 text-white text-xs px-3 py-1.5 rounded-full cursor-pointer">Cikarang</span>
                        <span class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 text-xs px-3 py-1.5 rounded-full cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700">Rawalumbu</span>
                        <span class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 text-xs px-3 py-1.5 rounded-full cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700">Bekasi Barat</span>
                        <span class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700 text-xs px-3 py-1.5 rounded-full cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700">Pondok Gede</span>
                    </div>
                </div>
            </div>
            <div class="p-6 border-t border-gray-200 dark:border-gray-800 mt-auto bg-white dark:bg-gray-900">
                <button class="w-full bg-green-800 text-white py-3 rounded-lg font-medium hover:bg-green-900 transition-colors">Apply Filters</button>
            </div>
        </aside>

        <!-- Properties List -->
        <section class="flex-1 p-4 lg:p-8 bg-gray-50 dark:bg-gray-950 flex flex-col h-[calc(100vh-80px)] overflow-y-auto">
            <div class="lg:hidden mb-4 flex space-x-2">
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-14 pr-4 py-3 border border-gray-200 dark:border-gray-700 rounded-full leading-5 bg-gray-100 dark:bg-gray-800 dark:text-gray-200 placeholder-gray-500 focus:outline-none focus:bg-white dark:focus:bg-gray-700 focus:ring-2 focus:ring-green-500 text-sm" placeholder="Search locations, zip...">
                </div>
                <button class="w-12 h-12 flex-shrink-0 bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                </button>
            </div>

            <div class="flex justify-between items-baseline mb-6">
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white">Explore</h1>
                <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">{{ $properties->total() }} Properties</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 flex-grow pb-8">
                @forelse($properties as $property)
                <a href="{{ route('property.show', $property) }}" class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden hover:shadow-md transition-shadow group h-[450px] flex flex-col">
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ $property->image ? asset('images/' . $property->image) : asset('images/hero.png') }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @if($property->eco_badge)
                        <div class="absolute top-4 left-4 bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm px-3 py-1.5 rounded-full text-xs font-semibold text-green-800 dark:text-green-400 flex items-center shadow-sm">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ ucwords(str_replace('-', ' ', $property->eco_badge)) }}
                        </div>
                        @endif
                        @if($property->is_new_launch)
                        <div class="absolute top-4 {{ $property->eco_badge ? 'left-40' : 'left-4' }} bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm px-3 py-1.5 rounded-full text-xs font-semibold text-green-800 dark:text-green-400 shadow-sm">
                            New Launch
                        </div>
                        @endif
                        <div class="absolute top-4 right-4 bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm p-1.5 rounded-full text-gray-600 dark:text-gray-400 hover:text-red-500 shadow-sm cursor-pointer transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </div>
                    </div>
                    <div class="p-5 flex-grow flex flex-col">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">{{ $property->title }}</h3>
                        <p class="text-green-700 dark:text-green-400 font-bold text-sm mb-2">{{ $property->formatted_price }}</p>
                        <p class="text-gray-500 dark:text-gray-400 text-sm flex items-start mb-4">
                            <svg class="w-4 h-4 mr-1 mt-0.5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            {{ $property->district }}, {{ $property->city }}
                        </p>
                        <div class="mt-auto border-t border-gray-100 dark:border-gray-800 pt-4 flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                {{ $property->bedrooms }} Beds
                            </div>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path></svg>
                                {{ $property->bathrooms }} Baths
                            </div>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                    <svg class="w-16 h-16 text-gray-300 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <h3 class="text-xl font-semibold text-gray-500 dark:text-gray-400 mb-2">No properties found</h3>
                    <p class="text-gray-400 dark:text-gray-500">Try adjusting your search or check back later for new listings.</p>
                </div>
                @endforelse
            </div>

            @if($properties->hasPages())
            <div class="mt-6 pb-8">
                {{ $properties->withQueryString()->links() }}
            </div>
            @endif
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInputs = document.querySelectorAll('input[name="search"]');
            searchInputs.forEach(input => {
                input.addEventListener('input', (e) => {
                    searchInputs.forEach(otherInput => {
                        if (otherInput !== e.target) {
                            otherInput.value = e.target.value;
                        }
                    });
                });
            });
        });
    </script>
</x-layout>