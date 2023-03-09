@php
    if(!isset($body_center)) $body_center = false;
@endphp

<section class="bg-gray-50">
    <div class="flex flex-col items-center px-6 py-8 mx-auto h-screen lg:py-0 && @if($body_center) justify-center @endif">
        @yield('content')
    </div>
</section>
