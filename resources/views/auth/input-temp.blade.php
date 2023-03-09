@php
    if(!isset($placeholder)) $placeholder = "";
    if(!is_null(old($name))) $value = old($name);
    else $value="";
@endphp

<div>
    @if(isset($description))
        <label for="{{$name}}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{$description}}</label>
    @endif

    <input type="{{$type}}" name="{{$name}}" id="{{$name}}" placeholder="{{$placeholder}}"
           value="{{$value}}"
           class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
           required>
</div>
