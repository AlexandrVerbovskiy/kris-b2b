@extends('layout.main-with-navbar')

@php
    function labelByOptionKey($key){
        if($key=="ragic user name")
            return "Ragic database name";
        return ucfirst($key);
    }
@endphp

@section('content')
    <h2 class="mt-10 mb-6" style="font-size: 25px; font-weight: 600;">Main settings</h2>

    <div class="w-full">
        @foreach($options as $option)
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-900">{{labelByOptionKey($option['key'])}}</label>
                <input type="text" data-label="{{$option['key']}}" value="{{$option['value']}}"
                       class="option bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                       placeholder="" required>
            </div>
        @endforeach
    </div>

    @if(isset($structure_fields))
        @include("components.settings-structure-fields")
    @endif

    @if(isset($relations))
        @include("components.settings-relations")
    @endif

    <script>
        document.querySelectorAll(".option").forEach(elem => {
            elem.addEventListener("change", e => {
                const key = elem.dataset.label;
                const value = e.target.value;

                const callback = (res) => {
                    if (!res.option || !res.option.key) return showError("Something went wrong");
                    if (res.key) document.querySelector("[data-label='ragic api key']").value = res.key;
                    showSuccess("Option '" + res.option.key + "' successfully saved");
                }

                post("{{url("/save-option")}}", {key, value}, callback)
            })
        })

        const keyInput = document.querySelector('[data-label="ragic api key"]');
        keyInput.insertAdjacentHTML("afterend", `
         <div class="w-full d-flex justify-end">
            <button data-type="distributor 3" type="button" onclick="generateKey()"
                class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                Generate key
            </button>
        </div>
        `);

        function generateKey() {
            const callback = res => {
                keyInput.value = res;
            }
            myGet("{{url("/generate-api-key")}}", callback)
        }
    </script>
@endsection
