@php
    $body_center = true;
    $messsage = "";
    if($errors->any()) $messsage =$errors->first();
    if(session('error')) $messsage =session('error');
    if(!isset($reverse_action)) $reverse_action = "";
@endphp

@extends('layout.main')

@section('content')
    <a href="#" class="flex items-center mb-6 text-2xl font-semibold text-gray-900 dark:text-white">
        <img class="w-8 h-8 mr-2" src="{{$site_logo}}" alt="logo"> {{$site_name}}
    </a>
    <div
        class="w-full bg-white rounded-lg shadow dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
        <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
            <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white">
                {{$title}}
            </h1>
            <form class="space-y-4 md:space-y-6" method="post" action="{{isset($form_url)?url($form_url):""}}">
                @csrf

                @yield('inputs')

                <button type="submit"
                        class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                    {{$title}}
                </button>

                @if(!is_null($messsage))
                    <p class="m-0 mt-1 text-sm text-center text-red-500">{{$messsage}}</p>
                @endif

                <p class="text-sm font-light text-gray-500 dark:text-gray-400">
                    {!! $reverse_action !!}
                </p>
            </form>
        </div>
    </div>
@endsection
