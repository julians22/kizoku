@extends('layouts.app')

@section('title', 'Contact - Kizoku')

@section('content')
<section class="px-6 pt-32 pb-20">
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-12 title__page_title">@lang('CONTACT')</h1>

        <div class="space-y-6 text-gray-700 text-sm lg:text-base leading-relaxed">
            <p>@lang('For any inquiries or assistance, please contact us through:')</p>

            <div class="space-y-3">
                <p>WhatsApp: <a href="https://wa.me/6285219098497" class="link__hover">+62 852-1909-8497</a></p>
                <p>Email: <a href="mailto:kizokuperfumery@gmail.com" class="link__hover">kizokuperfumery@gmail.com</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
