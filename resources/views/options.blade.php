@extends('layout.main-with-navbar')

@section('content')
    <div class="w-full mt-10">
        @foreach($options as $option)
            <div class="mb-6">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{$option['key']}}</label>
                <input type="text" data-label="{{$option['key']}}" value="{{$option['value']}}"
                       class="option bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                       placeholder="" required>
            </div>
        @endforeach
    </div>

    <div class="w-full mt-10">
        <h2>Structure</h2>
        @foreach($structure_fields as $structure_field)
            <div class="mb-6">
                <input type="text" data-id="{{$structure_field['id']}}" value="{{$structure_field['key']}}"
                       class="structure_field bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                       placeholder="" required>
            </div>
        @endforeach
    </div>

    <script>
        document.querySelectorAll(".option").forEach(elem => {
            elem.addEventListener("change", e => {
                const key = elem.dataset.label;
                const value = e.target.value;

                const callback = (res)=>{
                    if(!res.option || !res.option.key) return showError("Something went wrong");

                    showSuccess("Option '"+res.option.key+"' successfully saved");
                }

                post("{{url("/save-option")}}", {key, value}, callback)
            })
        })

        document.querySelectorAll(".structure_field").forEach(elem => {
            elem.addEventListener("change", e => {
                const id = elem.dataset.id;
                const key = e.target.value;

                const callback = (res)=>{
                    if(!res.field || !res.field.key) return showError("Something went wrong");
                    showSuccess("Structure field '"+res.field.key+"' successfully saved");
                }

                post("{{url("/save-structure-field")}}", {id, key}, callback)
            })
        })
    </script>
@endsection
