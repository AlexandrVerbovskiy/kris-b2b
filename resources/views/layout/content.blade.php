@php
    if(!isset($body_center)) $body_center = false;
@endphp

<section class="container mx-auto lg:px-24 h-[100%]">
    <div class="flex flex-col items-center h-[100%] px-6 py-8 mx-auto lg:py-0 @if($body_center) justify-center @endif">
        @yield('content')
    </div>
</section>
