{{-- Compact payment methods (Cash, Bank, Cards, Koko) --}}
@if($product->final_price > 0)
    @php
        $sell = (float) $product->final_price;
        $hasSavings = ((float) $product->price) > $sell;

        $cardTotal = $sell * 1.03;
        $kokoTotal = $sell * 1.10;
        $kokoSplit = (float) ceil($kokoTotal / 3);

        $sellFormatted = number_format($sell, 0);
        $cardTotalFormatted = number_format($cardTotal, 0);
        $kokoTotalFormatted = number_format($kokoTotal, 0);
        $kokoSplitFormatted = number_format($kokoSplit, 0);
    @endphp

    <section class="mb-4 sm:mb-5 w-full min-w-0" aria-labelledby="payment-methods-heading">
        <h3 id="payment-methods-heading" class="text-sm font-semibold text-white mb-2">
            Payment Methods
        </h3>

        <div class="grid grid-cols-2 gap-2 w-full min-w-0">

            {{-- Cash --}}
            <article class="min-w-0 rounded-lg border border-gray-800/70 bg-gradient-to-b from-[#222226] to-[#161618] p-2.5 sm:p-3">
                <div class="flex items-center gap-2 mb-1.5">
                    <div class="w-7 h-7 rounded-md bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h4 class="text-xs font-bold text-white truncate">Cash</h4>
                    @if($hasSavings)
                        <span class="ml-auto text-[9px] font-semibold text-emerald-400 shrink-0">Best</span>
                    @endif
                </div>
                <p class="text-sm sm:text-base font-bold text-white tracking-tight">
                    {{ $sellFormatted }} <span class="text-[10px] font-semibold text-gray-400">LKR</span>
                </p>
                <p class="text-[10px] text-gray-500 mt-0.5">No extra fee</p>
            </article>

            {{-- Bank Deposit --}}
            <article class="min-w-0 rounded-lg border border-gray-800/70 bg-gradient-to-b from-[#222226] to-[#161618] p-2.5 sm:p-3">
                <div class="flex items-center gap-2 mb-1.5">
                    <div class="w-7 h-7 rounded-md bg-sky-500/15 border border-sky-500/30 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                        </svg>
                    </div>
                    <h4 class="text-xs font-bold text-white truncate">Bank</h4>
                    @if($hasSavings)
                        <span class="ml-auto text-[9px] font-semibold text-emerald-400 shrink-0">Best</span>
                    @endif
                </div>
                <p class="text-sm sm:text-base font-bold text-white tracking-tight">
                    {{ $sellFormatted }} <span class="text-[10px] font-semibold text-gray-400">LKR</span>
                </p>
                <p class="text-[10px] text-gray-500 mt-0.5">No extra fee</p>
            </article>

            {{-- Cards --}}
            <article class="min-w-0 rounded-lg border border-gray-800/70 bg-gradient-to-b from-[#222226] to-[#161618] p-2.5 sm:p-3">
                <div class="flex items-center gap-2 mb-1.5">
                    <div class="h-7 flex items-center gap-1 px-1.5 rounded-md bg-white border border-gray-200 flex-shrink-0">
                        <img src="{{ asset('images/visa-logo.svg') }}" alt="Visa" class="h-3.5 w-auto max-w-[36px] object-contain" width="36" height="14" loading="lazy">
                        <img src="{{ asset('images/mastercard-logo.svg') }}" alt="Mastercard" class="h-4 w-auto max-w-[28px] object-contain" width="28" height="16" loading="lazy">
                    </div>
                    <h4 class="text-xs font-bold text-white truncate">Cards</h4>
                </div>
                <p class="text-sm sm:text-base font-bold text-white tracking-tight">
                    {{ $cardTotalFormatted }} <span class="text-[10px] font-semibold text-gray-400">LKR</span>
                </p>
                <p class="text-[10px] text-blue-300 mt-0.5 font-medium">+3% fee</p>
            </article>

            {{-- Koko --}}
            <article class="min-w-0 rounded-lg border border-purple-500/30 bg-gradient-to-b from-[#2a1f2e] to-[#161618] p-2.5 sm:p-3">
                <div class="flex items-center gap-2 mb-1.5">
                    <div class="w-7 h-7 rounded-md bg-[#ec4899]/15 border border-[#ec4899]/35 flex items-center justify-center flex-shrink-0">
                        <img src="{{ asset('images/kokopay-logo.png') }}" alt="Koko Pay" class="h-4 w-auto max-w-[1.5rem] object-contain" loading="lazy">
                    </div>
                    <h4 class="text-xs font-bold text-white truncate">Koko</h4>
                </div>
                <p class="text-sm sm:text-base font-bold text-white tracking-tight">
                    {{ $kokoTotalFormatted }} <span class="text-[10px] font-semibold text-gray-400">LKR</span>
                </p>
                <p class="text-[10px] text-[#f9a8d4] mt-0.5 font-medium">+10% · 3× {{ $kokoSplitFormatted }}</p>
            </article>
        </div>
    </section>
@endif
