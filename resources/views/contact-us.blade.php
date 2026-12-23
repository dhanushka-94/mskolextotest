@extends('layouts.app')

@section('title', 'Contact Us - MSK COMPUTERS | Get Expert Computer Support')
@section('description', 'Contact MSK COMPUTERS for all your computer needs. Expert sales, repairs, and technical support. Visit our store in Ragama or call us today.')
@section('keywords', 'contact MSK Computers, computer repair Sri Lanka, technical support, computer sales, Ragama computer shop')

@section('content')
<!-- Hero Section -->
<section class="py-16 bg-gradient-to-b from-black to-[#0f0f0f]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 border border-[#f59e0b]/20 rounded-lg text-[#f59e0b] text-sm font-medium mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                Get In Touch
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                Contact <span class="text-[#f59e0b]">MSK COMPUTERS</span>
            </h1>
            <p class="text-xl text-gray-300 max-w-4xl mx-auto leading-relaxed">
                Ready to help you with all your computer needs. From sales to repairs, our expert team is here to provide the best service in Sri Lanka.
            </p>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-[#0f0f0f]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- 3000+ Products -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-blue-500/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-[#f59e0b] mb-2">3000+</h3>
                <p class="text-white font-semibold">Products</p>
            </div>

            <!-- 10,000+ Happy Customers -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-green-500/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-[#f59e0b] mb-2">10,000+</h3>
                <p class="text-white font-semibold">Happy Customers</p>
            </div>

            <!-- Expert Support -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-purple-500/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Expert</h3>
                <p class="text-white font-semibold">Support Available</p>
            </div>

            <!-- Best Warranty -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Best</h3>
                <p class="text-white font-semibold">Warranty</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Store Info Section -->
<section class="py-16 bg-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8">
                <h2 class="text-3xl font-bold text-white mb-8">Send Us a Message</h2>
                
                <form class="space-y-6">
                    <!-- First & Last Name -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-300 mb-2">First Name</label>
                            <input type="text" id="first_name" name="first_name" placeholder="John" 
                                   class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#f59e0b] focus:border-transparent transition-all duration-300">
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-300 mb-2">Last Name</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Doe" 
                                   class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#f59e0b] focus:border-transparent transition-all duration-300">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                        <input type="email" id="email" name="email" placeholder="john@example.com" 
                               class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#f59e0b] focus:border-transparent transition-all duration-300">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Phone</label>
                        <input type="tel" id="phone" name="phone" placeholder="+94 XXX XXX XXX" 
                               class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#f59e0b] focus:border-transparent transition-all duration-300">
                    </div>

                    <!-- Service Type -->
                    <div>
                        <label for="service_type" class="block text-sm font-medium text-gray-300 mb-2">Service Type</label>
                        <select id="service_type" name="service_type" 
                                class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-[#f59e0b] focus:border-transparent transition-all duration-300">
                            <option value="" class="text-gray-400">Select a service...</option>
                            <option value="laptop_sales" class="text-white">Laptop Sales</option>
                            <option value="desktop_pcs" class="text-white">Desktop PCs</option>
                            <option value="computer_repair" class="text-white">Computer Repair</option>
                            <option value="data_recovery" class="text-white">Data Recovery</option>
                            <option value="upgrades" class="text-white">Upgrades</option>
                            <option value="technical_support" class="text-white">Technical Support</option>
                            <option value="warranty_service" class="text-white">Warranty Service</option>
                            <option value="custom_builds" class="text-white">Custom Builds</option>
                        </select>
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" placeholder="Tell us how we can help you..." 
                                  class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#f59e0b] focus:border-transparent transition-all duration-300 resize-vertical"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-[#f59e0b] text-black font-bold py-4 px-6 rounded-lg hover:bg-[#d97706] transition-colors duration-300 transform hover:scale-[1.02]">
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            Send Message
                        </span>
                    </button>
                </form>
            </div>

            <!-- Store Information -->
            <div class="space-y-8">
                <!-- Visit Our Store -->
                <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8">
                    <h2 class="text-3xl font-bold text-white mb-6">Visit Our Store</h2>
                    
                    <div class="space-y-6">
                        <!-- Store Name & Address -->
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white mb-2">MSK COMPUTERS</h3>
                                <p class="text-gray-300">No.296/3D, Delpe Junction, Ragama</p>
                                <p class="text-gray-400">Sri Lanka</p>
                            </div>
                        </div>

                        <!-- Phone Numbers -->
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white font-semibold mb-1">0112 95 9005 / 071 53 21 750 / 0777 50 69 39</p>
                                <p class="text-gray-400 text-sm"><a href="tel:+94764442221" class="hover:text-primary-400">Laptop Inquiries: 076 444 2221</a></p>
                                <p class="text-gray-400 text-sm">Call us anytime</p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white font-semibold mb-1">info@mskcomputers.lk</p>
                                <p class="text-gray-400 text-sm">Expert support</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8">
                    <h3 class="text-2xl font-bold text-white mb-6">Business Hours</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-4 bg-gray-800/50 rounded-lg">
                            <span class="text-gray-300 font-medium">Monday to Friday:</span>
                            <span class="text-[#f59e0b] font-bold">9:00 AM - 6:30 PM</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-gray-800/50 rounded-lg">
                            <span class="text-gray-300 font-medium">Saturday to Sunday:</span>
                            <span class="text-[#f59e0b] font-bold">9:00 AM - 5:30 PM</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                            <span class="text-red-400 font-medium">Closed on Poya Days</span>
                            <span class="text-red-400 font-bold">Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Department Contacts -->
<section class="py-16 bg-[#0f0f0f]" aria-labelledby="department-contacts-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 id="department-contacts-heading" class="text-3xl md:text-4xl font-bold text-white mb-4">Contact Our Departments</h2>
            <p class="text-lg text-gray-400">Reach the right team faster</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Orders & Deliveries -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300">
                <h3 class="text-lg font-semibold text-[#f59e0b] mb-1">Orders &amp; Deliveries</h3>
                <p class="text-white font-medium">Marisha</p>
                <a href="tel:+94722696939" class="block text-gray-300 hover:text-[#f59e0b] mt-2">072 269 6939</a>
                <a href="https://wa.me/94722696939" target="_blank" rel="noopener" class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">WhatsApp</a>
            </div>

            <!-- Technical Support -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300">
                <h3 class="text-lg font-semibold text-[#f59e0b] mb-1">Technical Support</h3>
                <p class="text-white font-medium">Kaveeshana <span class="text-gray-400 font-normal">– Technical Head</span></p>
                <a href="tel:+94755506939" class="block text-gray-300 hover:text-[#f59e0b] mt-2">075 550 6939</a>
                <a href="https://wa.me/94755506939" target="_blank" rel="noopener" class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">WhatsApp</a>
            </div>

            <!-- General Inquiries -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300">
                <h3 class="text-lg font-semibold text-[#f59e0b] mb-1">General Inquiries</h3>
                <p class="text-white font-medium">Dilanka Sandaruwan <span class="text-gray-400 font-normal">– Operations Manager</span></p>
                <a href="tel:+94763560380" class="block text-gray-300 hover:text-[#f59e0b] mt-2">+94 76 356 0380</a>
                <a href="https://wa.me/94763560380" target="_blank" rel="noopener" class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">WhatsApp (Inquiries only)</a>
            </div>

            <!-- Shop Hotline -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300">
                <h3 class="text-lg font-semibold text-[#f59e0b] mb-1">Shop Hotline</h3>
                <p class="text-white font-medium">Geethanjana <span class="text-gray-400 font-normal">– Shop Manager</span></p>
                <a href="tel:+94112959005" class="block text-gray-300 hover:text-[#f59e0b] mt-2">011 295 9005</a>
            </div>

            <!-- Quotations -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300">
                <h3 class="text-lg font-semibold text-[#f59e0b] mb-1">Quotations</h3>
                <p class="text-white font-medium">Geethanjana <span class="text-gray-400 font-normal">– Quotation Handler</span></p>
                <a href="tel:+94715321750" class="block text-gray-300 hover:text-[#f59e0b] mt-2">071 532 1750</a>
            </div>

            <!-- Laptop / Repair Side -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300">
                <h3 class="text-lg font-semibold text-[#f59e0b] mb-1">Laptop / Repair Side</h3>
                <p class="text-white font-medium">Saurika / Hiruka</p>
                <a href="tel:+94764442221" class="block text-gray-300 hover:text-[#f59e0b] mt-2">076 444 2221</a>
                <a href="https://wa.me/94764442221" target="_blank" rel="noopener" class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<!-- Our Services Section -->
<section class="py-16 bg-[#0f0f0f]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Our Services</h2>
            <p class="text-lg text-gray-400">Complete computer solutions for all your needs</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Laptop Sales -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-blue-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Laptop Sales</h3>
                <p class="text-gray-400 text-sm">Latest laptops from top brands</p>
            </div>

            <!-- Desktop PCs -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-green-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Desktop PCs</h3>
                <p class="text-gray-400 text-sm">Custom and pre-built desktop solutions</p>
            </div>

            <!-- Computer Repair -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-purple-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Computer Repair</h3>
                <p class="text-gray-400 text-sm">Professional repair services</p>
            </div>

            <!-- Data Recovery -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Data Recovery</h3>
                <p class="text-gray-400 text-sm">Recover lost data safely</p>
            </div>

            <!-- Upgrades -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-red-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Upgrades</h3>
                <p class="text-gray-400 text-sm">Hardware upgrades and improvements</p>
            </div>

            <!-- Technical Support -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-indigo-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Technical Support</h3>
                <p class="text-gray-400 text-sm">Expert technical assistance</p>
            </div>

            <!-- Warranty Service -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-yellow-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Warranty Service</h3>
                <p class="text-gray-400 text-sm">Comprehensive warranty support</p>
            </div>

            <!-- Custom Builds -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-pink-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Custom Builds</h3>
                <p class="text-gray-400 text-sm">Tailored PC builds for your needs</p>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Find Us on the Map</h2>
            <p class="text-lg text-gray-400">Conveniently located in Ragama for easy access to all our services.</p>
        </div>
        
        <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl overflow-hidden">
            <!-- Google Maps Embed -->
            <div class="relative">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.899836421997!2d79.9346673!3d7.021059!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2f9373646927b%3A0x91915505270cdb9b!2sMSK%20COMPUTERS!5e0!3m2!1sen!2slk!4v1758994425464!5m2!1sen!2slk" 
                        width="100%" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full h-96 md:h-[450px]">
                </iframe>
            </div>
            
            <!-- Map Info Bar -->
            <div class="p-6 bg-[#0f0f0f] border-t border-gray-800">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        </svg>
                        <div>
                            <p class="text-white font-medium">Address</p>
                            <p class="text-gray-400 text-sm">No.296/3D, Delpe Junction, Ragama</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div>
                            <p class="text-white font-medium">Phone</p>
                            <p class="text-gray-400 text-sm">0112 95 9005 / 071 53 21 750 / 0777 50 69 39</p>
                            <p class="text-gray-400 text-sm"><a href="tel:+94764442221" class="hover:text-primary-400">Laptop Inquiries: 076 444 2221</a></p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-white font-medium">Hours</p>
                            <p class="text-gray-400 text-sm">Mon-Fri: 9:00 AM - 6:30 PM, Sat-Sun: 9:00 AM - 5:30 PM</p>
                            <p class="text-gray-500 text-xs">Closed on Poya Days</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
