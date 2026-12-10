<footer class="bg-white pt-16 xl:pt-36 pb-12 xl:pb-20">

    <div class="mx-auto px-4 xl:px-0 container">
        <div class="flex flex-col items-start xl:items-end mb-8 xl:mb-0">
            <div class="">
                <p class="font-saa-series-e-dot">@lang('CUSTOMER SERVICE')</p>
                <ul class="mt-4">

                    <li><a href="{{ route('terms') }}" class="text-sm link__hover">@lang("TERMS & PRIVACY")</a></li>
                    <li><a href="{{ route('faq') }}" class="text-sm link__hover">@lang("FAQ")</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm link__hover">@lang("CONTACT")</a></li>
                    <li><a href="{{ route('shipping') }}" class="text-sm link__hover">@lang("SHIPPING")</a></li>
                    <li><a href="{{ route('account') }}" class="text-sm link__hover">@lang("TRACK MY ORDER")</a></li>
                </ul>
            </div>
        </div>

        <div class="flex justify-center items-center">
            <button
                @click="scrollToTop()"
                class="flex items-center gap-x-2 px-3 py-2 cursor-pointer">
                <span>
                    <x-carbon-arrow-up class="fill-navy-500 size-6"/>
                </span>
                <span>
                    TOP
                </span>
            </button>
        </div>
    </div>

</footer>
