@php
    function classesByLink($links){
        foreach ($links as $link){
            if(url()->current() === URL::to('/'.$link)) return "active";
        }
        return "";
    }

    $nav_links = [];
    if(!Auth::user()){
       $nav_links[] = ['route'=>'login', 'text'=>'Sign in', 'dop_classes'=>classesByLink(["login"])];
       $nav_links[] = ['route'=>'registration', 'text'=>'Sign up', 'dop_classes'=>classesByLink(["registration"])];
    }else{
        $nav_links[] = ['route'=>'admin', 'text'=>'Home', 'dop_classes'=>classesByLink(["admin", ""])];
        $nav_links[] = ['route'=>'settings', 'text'=>'Settings', 'dop_classes'=>classesByLink(["settings"])];
        $nav_links[] = ['route'=>'logout', 'text'=>'Sign out', 'dop_classes'=>classesByLink(["logout"])];
    }
@endphp

<nav class="bg-gray-800">
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 relative main-navbar-parent">
        <div class="flex bg-gray-800 items-center justify-between h-16 main-navbar w-full">
            <div class="flex-shrink-0">
                <a href="#" class="flex items-center">
                    <img class="h-8 w-auto" src="{{$site_logo}}" alt="Workflow">
                    <span class="text-white ml-2 text-xl font-bold">{{$site_name}}</span>
                </a>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    @foreach($nav_links as $nav_link)
                        <a href="{{url("/".$nav_link['route'])}}"
                           class="{{$nav_link['dop_classes']}} text-gray-300 hover:bg-gray-700 hover:text-white px-3 py-2 rounded-md text-sm font-medium">{{$nav_link['text']}}</a>
                    @endforeach
                </div>
            </div>
            <div class="-mr-2 flex md:hidden">
                <button type="button"
                        class="bg-gray-900 inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 focus:ring-white"
                        aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div class="menu-hidden md:hidden bg-gray-800" id="mobile-menu">
            <div class="space-y-1 sm:px-3 pb-3">
                @foreach($nav_links as $nav_link)
                    <a href="{{url("/".$nav_link['route'])}}"
                       class="text-gray-200 hover:bg-gray-700 hover:text-white block px-3 py-2 text-base font-medium">{{$nav_link['text']}}</a>
                @endforeach
            </div>
        </div>
    </div>
</nav>
