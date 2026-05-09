<x-layout>
    <x-slot:title>Bekasi Green - Contact Us</x-slot>

    <div class="bg-gray-50 dark:bg-gray-950 py-16 min-h-[calc(100vh-80px-150px)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4 tracking-tight">Get in Touch</h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">Whether you're looking to invest in a sustainable property or have questions about our green initiatives, our team is here to help you navigate your journey with Bekasi Green.</p>
            </div>

            <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 max-w-6xl mx-auto">
                <!-- Contact Form -->
                <div class="bg-white dark:bg-gray-900 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 p-8 md:p-10 lg:w-3/5">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Send us a Message</h2>
                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">First Name</label>
                                <input type="text" name="first_name" id="first_name" class="block w-full border border-gray-300 dark:border-gray-700 rounded-xl py-3 px-4 leading-5 bg-white dark:bg-gray-800 dark:text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 sm:text-sm shadow-sm" placeholder="Jane">
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Last Name</label>
                                <input type="text" name="last_name" id="last_name" class="block w-full border border-gray-300 dark:border-gray-700 rounded-xl py-3 px-4 leading-5 bg-white dark:bg-gray-800 dark:text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 sm:text-sm shadow-sm" placeholder="Doe">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                            <input type="email" name="email" id="email" class="block w-full border border-gray-300 dark:border-gray-700 rounded-xl py-3 px-4 leading-5 bg-white dark:bg-gray-800 dark:text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 sm:text-sm shadow-sm" placeholder="jane.doe@example.com">
                        </div>

                        <div>
                            <label for="interest" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Area of Interest</label>
                            <div class="relative">
                                <select id="interest" name="interest" class="block w-full border border-gray-300 dark:border-gray-700 rounded-xl py-3 px-4 leading-5 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-200 focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 sm:text-sm shadow-sm appearance-none pr-10">
                                    <option>Buying Property</option>
                                    <option>Selling Property</option>
                                    <option>Partnership Inquiry</option>
                                    <option>General Question</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message</label>
                            <textarea id="message" name="message" rows="5" class="block w-full border border-gray-300 dark:border-gray-700 rounded-xl py-3 px-4 leading-5 bg-white dark:bg-gray-800 dark:text-gray-200 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-green-500 focus:border-green-500 sm:text-sm shadow-sm resize-none" placeholder="How can we help you today?"></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full flex justify-center items-center bg-green-800 text-white py-4 px-8 rounded-xl font-medium hover:bg-green-900 transition-colors shadow-md hover:shadow-lg">
                                Send Inquiry
                                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Office Information -->
                <div class="bg-white dark:bg-gray-900 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 p-8 md:p-10 lg:w-2/5 flex flex-col">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Our Office</h2>
                    
                    <div class="space-y-8 flex-grow">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/40 rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-green-700 dark:text-green-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-1 uppercase tracking-wider">Headquarters</h3>
                                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">123 Eco Boulevard, Green District<br>Bekasi, West Java 17114</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/40 rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-green-700 dark:text-green-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-1 uppercase tracking-wider">Email</h3>
                                <p class="text-gray-600 dark:text-gray-400">hello@bekasigreen.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/40 rounded-full flex items-center justify-center flex-shrink-0 mr-4 text-green-700 dark:text-green-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-900 dark:text-white text-sm mb-1 uppercase tracking-wider">Phone</h3>
                                <p class="text-gray-600 dark:text-gray-400">+62 21 555 0192</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 h-48 w-full rounded-2xl overflow-hidden bg-gray-200 dark:bg-gray-800 shadow-inner relative border border-gray-100 dark:border-gray-700">
                        <div class="absolute inset-0 bg-[url('https://api.maptiler.com/maps/basic-v2/256/12/3241/2153.png?key=get_your_own_OpIi9ZULNHzrESv6T2vL')] bg-cover bg-center grayscale contrast-125 opacity-70"></div>
                        <div class="absolute inset-0 bg-gray-900/60 mix-blend-multiply"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
