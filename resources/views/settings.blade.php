@extends('layout.main-with-navbar')

@php
    $labelByOptionKey = function ($key) use($distributors_names){
        $key = strtolower($key);
        $distributors = ["distributor 1", "distributor 2", "distributor 3", "distributor 4", "distributor 5"];

        foreach ($distributors as $distributor){
            if(str_contains($key, $distributor)){
                $part1 = explode($distributor, $key)[0];
                $part2 = explode($distributor, $key)[1];
                if(strlen($part2)>0) return ucfirst(trim($part2));
                if(strlen($part1)>0) return ucfirst(trim($part1));
            }
        }

        if($key=="ragic user name")
            return "Ragic database name";
        return ucfirst($key);
    }
@endphp

@section('content')
    <div class="mt-10"></div>
    @foreach($distributors_names as $key=>$name)
        <h2 class="mt-2" style="font-size: 25px; font-weight: 600;">{{ucfirst($name)}}</h2>

        <div class="w-full section">
            <h4 class="mt-4 mb-3" style="font-size: 20px; font-weight: 600;">Name</h4>
            <input type="text" data-label="{{$key}}" value="{{$name}}"
                   class="distributor_name bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                   placeholder="" required>

            <h4 class="mt-10 mb-3" style="font-size: 20px; font-weight: 600;">Options</h4>
            @foreach($options as $option)
                @if(str_contains($option["key"], $key))
                    <div class="mb-2">
                        <label
                            style="font-size: 14px;"
                            class="block mb-2 font-medium text-gray-900">{{$labelByOptionKey($option['key'])}}</label>
                        <input type="text" data-label="{{$option['key']}}" value="{{$option['value']}}"
                               class="option bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                               placeholder="" required>
                    </div>
                @endif
            @endforeach

            <h4 class="mt-10 mb-3" style="font-size: 20px; font-weight: 600;">Relations</h4>
            <div id="{{"relations_".str_replace(" ", "_", $key)}}" class="w-full">
                <div class="button-parent flex justify-end mb-10">
                    <button data-type="{{$key}}" type="button"
                            class="add-relation text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                        Add relation
                    </button>
                </div>
            </div>
        </div>
    @endforeach

    <h2 class="mt-10 mb-3" style="font-size: 25px; font-weight: 600;">Main settings</h2>

    <div class="w-full section pb-10">
        @foreach($options as $option)
            @if(!str_contains($option["key"], "distributor"))
                <div class="mb-2">
                    <label
                        class="block mb-2 text-sm font-medium text-gray-900">{{$labelByOptionKey($option['key'])}}</label>
                    <input type="text" data-label="{{$option['key']}}" value="{{$option['value']}}"
                           class="option bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                           placeholder="" required>
                </div>
            @endif
        @endforeach
    </div>






    <script>
        //для опцій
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
    </script>

    <script>
        //для опцій реджика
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

    <script>
        //для назв дестриб'ютерів
        document.querySelectorAll(".distributor_name").forEach(elem => {
            elem.addEventListener("change", e => {
                const distributor = elem.dataset.label;
                const name = e.target.value;

                const callback = (res) => {
                    if (!res.distributorname || !res) return showError("Something went wrong");
                    showSuccess("Distributor name '" + name + "' successfully saved");
                }

                post("{{url("/save-distributor-name")}}", {distributor, name}, callback)
            })
        })
    </script>

    <script>
        //для зв'язків
        function addChangeRelationPartHandler(elem) {
            elem.addEventListener("change", e => {
                const id = elem.dataset.id;
                const parent = document.querySelector(`[data-relation="${id}"]`);
                const db_key = parent.querySelector("[name='db_key']").value;
                const file_key = parent.querySelector("[name='file_key']").value;
                const file_type = parent.querySelector("[name='file_type']").value;

                const callback = (res) => {
                    if (!res.relation || !res.relation.id) return showError("Something went wrong");
                    showSuccess("Relation successfully saved");
                }

                post("{{url("/save-relation")}}", {id, db_key, file_key, file_type}, callback)
            })
        }

        function addRemoveRelationHandler(elem) {
            elem.addEventListener("click", e => {
                const id = elem.dataset.id;
                const callback = res => {
                    if (!res.id) return showError("Something went wrong");
                    const elem = document.querySelector(`[data-relation="${res.id}"]`);
                    if (!elem) return showError("Something went wrong");
                    elem.remove();
                    showSuccess("Structure field successfully removed");
                }
                showAcceptModal("Are you sure you want to delete this relation?", async () => await post("{{url("/remove-relation")}}", {id}, callback));
            })
        }

        function addRelationToBlock(relation) {
            const firstInputDisabled = relation.file_type == "distributor 5" ? "disabled" : "";

            const html = `<div class="mb-6 d-flex" data-relation="${relation['id']}">
                <input type="text" data-id="${relation['id']}" value="${relation['file_key']}"
                       class="disabled:bg-gray-100 relation-part bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        name="file_key"
                        placeholder="" required ${firstInputDisabled}>
                <input type="text" data-id="${relation['id']}" value="${relation['db_key']}"
                       class="relation-part bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        name="db_key"
                        placeholder="" required>
                <input type="hidden" name="file_type" value="${relation['file_type']}">
                <button type="button" data-id="${relation['id']}"
                        class="remove-relation bg-transparent rounded-md p-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="sr-only">Delete relation</span>
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>`;
            document.querySelector("#relations_" + relation['file_type'].replaceAll(" ", "_") + " .button-parent ")
                .insertAdjacentHTML("beforebegin", html);
            addChangeRelationPartHandler(document.querySelector(`[data-relation="${relation['id']}"] [name="file_key"]`));
            addChangeRelationPartHandler(document.querySelector(`[data-relation="${relation['id']}"] [name="db_key"]`));
            addRemoveRelationHandler(document.querySelector(`[data-relation="${relation['id']}"] .remove-relation`));
        }

        document.querySelectorAll(".add-relation").forEach(btn => {
            btn.addEventListener("click", e => {
                const file_type = e.target.dataset.type;
                const callback = (res) => {
                    if (!res.relation || !res.relation.id) return showError("Something went wrong");
                    addRelationToBlock(res.relation);
                    showSuccess("Structure field successfully saved");
                    hideCreateRelationModal();
                }

                showCreateRelationModal(file_type, ({db_key, file_key}) => post("{{url("/save-relation")}}", {
                    db_key,
                    file_key,
                    file_type
                }, callback));
            })
        })

        const relations = @json($relations);
        relations.forEach(addRelationToBlock);
    </script>
@endsection
