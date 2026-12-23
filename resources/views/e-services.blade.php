@extends('layouts.app')

@section('title', 'E-Services - Premium Web & Radio Hosting | MSK COMPUTERS')
@section('description', 'Premium hosting solutions with enterprise-grade infrastructure. Web hosting, radio streaming, VPS servers, and comprehensive digital services with 24/7 support.')
@section('keywords', 'web hosting Sri Lanka, radio hosting, VPS servers, cloud hosting, MSK Computers hosting, premium hosting solutions')

@section('content')
<!-- Hero Section -->
<section class="py-16 bg-gradient-to-b from-black to-[#0f0f0f] relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-[#f59e0b]/5 to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-12">
            <div class="inline-flex items-center px-4 py-2 bg-[#f59e0b]/10 border border-[#f59e0b]/20 rounded-lg text-[#f59e0b] text-sm font-medium mb-6">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                </svg>
                Premium E-Services
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                Premium Web & <span class="text-[#f59e0b]">Radio Hosting</span>
            </h1>
            <h2 class="text-2xl md:text-3xl font-semibold text-gray-300 mb-8">For Your Success</h2>
            <p class="text-xl text-gray-300 max-w-4xl mx-auto leading-relaxed mb-8">
                Experience professional hosting solutions with enterprise-grade infrastructure, 24/7 support, and comprehensive digital services designed to elevate your business.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="https://e-services.mskcomputers.lk/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-8 py-4 bg-[#f59e0b] text-black font-bold rounded-lg hover:bg-[#d97706] transition-colors transform hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Visit E-Services Portal
                </a>
                <a href="tel:0112959005" class="inline-flex items-center justify-center px-8 py-4 bg-transparent text-white font-bold rounded-lg border border-white/20 hover:border-[#f59e0b]/50 hover:text-[#f59e0b] transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Call Now: 0112 95 9005
                </a>
                <a href="tel:+94764442221" class="inline-flex items-center justify-center px-8 py-4 text-white font-bold rounded-lg border border-white/20 hover:text-[#f59e0b] transition-colors">Laptop Inquiries: 076 444 2221</a>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-16 bg-[#0f0f0f]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- 99.9% Uptime -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-green-500/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-[#f59e0b] mb-2">99.9%</h3>
                <p class="text-white font-semibold">Uptime Guarantee</p>
            </div>

            <!-- 500+ Clients -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-blue-500/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-[#f59e0b] mb-2">500+</h3>
                <p class="text-white font-semibold">Satisfied Clients</p>
            </div>

            <!-- 24/7 Support -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-purple-500/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold text-[#f59e0b] mb-2">24/7</h3>
                <p class="text-white font-semibold">Support Available</p>
            </div>

            <!-- SSD Performance -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 text-center hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="w-16 h-16 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">SSD</h3>
                <p class="text-white font-semibold">High Performance</p>
            </div>
        </div>
    </div>
</section>

<!-- Premium Hosting Solutions Section -->
<section class="py-16 bg-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Premium Hosting Solutions</h2>
            <p class="text-lg text-gray-400">Enterprise-grade hosting infrastructure designed for performance, reliability, and scalability</p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Premium Web Hosting -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 relative hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="absolute top-4 right-4">
                    <span class="bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-full">Popular</span>
                </div>
                
                <div class="mb-6">
                    <div class="w-16 h-16 bg-blue-500/20 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Premium Web Hosting</h3>
                    <p class="text-gray-400">Professional web hosting solutions for businesses of all sizes</p>
                </div>
                
                <div class="space-y-3 mb-8">
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        99.9% Uptime Guarantee
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        SSL Certificates Included
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Daily Backups
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        24/7 Technical Support
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        cPanel Control Panel
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Email Hosting Included
                    </div>
                </div>
                
                <a href="https://e-services.mskcomputers.lk/" target="_blank" rel="noopener noreferrer" class="block w-full bg-blue-500 text-white font-bold py-3 px-6 rounded-lg text-center hover:bg-blue-600 transition-colors">
                    Learn More
                </a>
            </div>

            <!-- Radio Hosting Solutions -->
            <div class="bg-[#1a1a1c] border border-[#f59e0b]/50 rounded-xl p-8 relative hover:border-[#f59e0b]/70 transition-all duration-300 transform scale-105">
                <div class="absolute top-4 right-4">
                    <span class="bg-[#f59e0b] text-black text-xs font-bold px-3 py-1 rounded-full">Premium</span>
                </div>
                
                <div class="mb-6">
                    <div class="w-16 h-16 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">Radio Hosting Solutions</h3>
                    <p class="text-gray-400">Professional radio streaming and broadcasting services</p>
                </div>
                
                <div class="space-y-3 mb-8">
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-[#f59e0b] mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        High-Quality Streaming
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-[#f59e0b] mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Global CDN Network
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-[#f59e0b] mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Real-time Analytics
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-[#f59e0b] mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Mobile App Support
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-[#f59e0b] mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Auto DJ Features
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-[#f59e0b] mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Unlimited Listeners
                    </div>
                </div>
                
                <a href="https://e-services.mskcomputers.lk/" target="_blank" rel="noopener noreferrer" class="block w-full bg-[#f59e0b] text-black font-bold py-3 px-6 rounded-lg text-center hover:bg-[#d97706] transition-colors">
                    Learn More
                </a>
            </div>

            <!-- VPS & Dedicated Servers -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-8 relative hover:border-[#f59e0b]/30 transition-all duration-300">
                <div class="absolute top-4 right-4">
                    <span class="bg-purple-500 text-white text-xs font-bold px-3 py-1 rounded-full">Enterprise</span>
                </div>
                
                <div class="mb-6">
                    <div class="w-16 h-16 bg-purple-500/20 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-2">VPS & Dedicated Servers</h3>
                    <p class="text-gray-400">Powerful hosting infrastructure for demanding applications</p>
                </div>
                
                <div class="space-y-3 mb-8">
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Full Root Access
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        SSD Storage
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Scalable Resources
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Free Migration
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        DDoS Protection
                    </div>
                    <div class="flex items-center text-gray-300">
                        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Monitoring & Alerts
                    </div>
                </div>
                
                <a href="https://e-services.mskcomputers.lk/" target="_blank" rel="noopener noreferrer" class="block w-full bg-purple-500 text-white font-bold py-3 px-6 rounded-lg text-center hover:bg-purple-600 transition-colors">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Comprehensive Digital Services Section -->
<section class="py-16 bg-[#0f0f0f]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Comprehensive Digital Services</h2>
            <p class="text-lg text-gray-400">Complete digital solutions to support your technology needs and business growth</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Remote Support -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-blue-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3 text-center">Remote Support</h3>
                <p class="text-gray-400 text-sm mb-4 text-center">Get instant technical support through remote desktop access</p>
                
                <div class="space-y-2 text-sm">
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Always available
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Expert technicians
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Secure connections
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Quick resolutions
                    </div>
                </div>
            </div>

            <!-- Warranty Management -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-green-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3 text-center">Warranty Management</h3>
                <p class="text-gray-400 text-sm mb-4 text-center">Track and manage your product warranties online</p>
                
                <div class="space-y-2 text-sm">
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Digital warranty cards
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Claim tracking
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Service history
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Automated reminders
                    </div>
                </div>
            </div>

            <!-- Pickup & Delivery -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-purple-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3 text-center">Pickup & Delivery</h3>
                <p class="text-gray-400 text-sm mb-4 text-center">Schedule convenient pickup and delivery services</p>
                
                <div class="space-y-2 text-sm">
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Island-wide service
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Real-time tracking
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Secure packaging
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Insurance coverage
                    </div>
                </div>
            </div>

            <!-- 24/7 Support -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3 text-center">24/7 Support</h3>
                <p class="text-gray-400 text-sm mb-4 text-center">Round-the-clock technical assistance and customer service</p>
                
                <div class="space-y-2 text-sm">
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Live chat support
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Phone support
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Email support
                    </div>
                    <div class="flex items-center text-gray-300">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        Priority handling
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional Solutions Section -->
<section class="py-16 bg-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Additional Solutions</h2>
            <p class="text-lg text-gray-400">Extended services to complete your digital infrastructure</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Data Backup & Recovery -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-blue-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-3">Data Backup & Recovery</h3>
                <p class="text-gray-400 text-sm">Secure cloud backup and professional data recovery</p>
            </div>

            <!-- Cloud Solutions -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-green-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-3">Cloud Solutions</h3>
                <p class="text-gray-400 text-sm">Scalable cloud infrastructure and migration services</p>
            </div>

            <!-- Website Analytics -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-purple-500/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-3">Website Analytics</h3>
                <p class="text-gray-400 text-sm">Comprehensive website performance monitoring and reporting</p>
            </div>

            <!-- Domain Management -->
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6 text-center hover:border-[#f59e0b]/30 transition-all duration-300 group">
                <div class="w-16 h-16 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-3">Domain Management</h3>
                <p class="text-gray-400 text-sm">Domain registration, transfer, and DNS management services</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-16 bg-gradient-to-b from-[#0f0f0f] to-black">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Elevate Your Digital Presence?</h2>
        <p class="text-lg text-gray-400 mb-8">Join hundreds of satisfied customers who trust MSK Computers for their hosting and digital service needs.</p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
            <a href="https://e-services.mskcomputers.lk/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-8 py-4 bg-[#f59e0b] text-black font-bold rounded-lg hover:bg-[#d97706] transition-colors transform hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Access E-Services Portal
            </a>
            <a href="tel:0112959005" class="inline-flex items-center justify-center px-8 py-4 bg-transparent text-white font-bold rounded-lg border border-white/20 hover:border-[#f59e0b]/50 hover:text-[#f59e0b] transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                Get Support: 0112 95 9005
            </a>
            <a href="tel:+94764442221" class="inline-flex items-center justify-center px-8 py-4 text-white font-bold rounded-lg border border-white/20 hover:text-[#f59e0b] transition-colors">Laptop Inquiries: 076 444 2221</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6">
                <div class="w-12 h-12 bg-green-500/20 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold mb-1">24/7 Support Available</h3>
                <p class="text-gray-400 text-sm">Round-the-clock assistance</p>
            </div>
            
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6">
                <div class="w-12 h-12 bg-blue-500/20 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold mb-1">Secure & Reliable</h3>
                <p class="text-gray-400 text-sm">Enterprise-grade security</p>
            </div>
            
            <div class="bg-[#1a1a1c] border border-gray-800 rounded-xl p-6">
                <div class="w-12 h-12 bg-[#f59e0b]/20 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-[#f59e0b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-white font-semibold mb-1">Professional Service</h3>
                <p class="text-gray-400 text-sm">Expert technical support</p>
            </div>
        </div>
    </div>
</section>
@endsection
