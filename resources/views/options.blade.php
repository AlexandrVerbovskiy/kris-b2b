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

    <div id="main_structure_fields" class="w-full mt-10">
        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Structure fields</label>
        <div class="button-parent flex justify-end mb-10">
            <button id="add_structure_field" type="button"
                    class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Add structure field
            </button>
        </div>
    </div>

    <script>
        function addChangeFieldKeyHandler(elem){
            elem.addEventListener("change", e => {
                const id = elem.dataset.id;
                const key = e.target.value;

                const callback = (res) => {
                    if (!res.field || !res.field.key) return showError("Something went wrong");
                    showSuccess("Structure field '" + res.field.key + "' successfully saved");
                }

                post("{{url("/save-structure-field")}}", {id, key}, callback)
            })
        }
        function addRemoveFieldKeyHandler(elem){
            elem.addEventListener("click", e => {
                const id = elem.dataset.id;
                const callback = res => {
                    if (!res.id) return showError("Something went wrong");
                    const elem = document.querySelector(`[data-structure-field="${res.id}"]`);
                    if (!elem) return showError("Something went wrong");
                    elem.remove();
                    showSuccess("Structure field successfully removed");
                }
                showAcceptModal("Are you sure you want to delete this structure field?", async () => await post("{{url("/remove-structure-field")}}", {id}, callback));
            })
        }

        function addFieldToMainBlock(field) {
            const html = `<div class="mb-6 d-flex" data-structure-field="${field['id']}">
                <input type="text" data-id="${field['id']}" value="${field['key']}"
                       class="structure-field bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                       placeholder="" required>
                <button type="button" data-id="${field['id']}"
                        class="remove-structure-field bg-transparent rounded-md p-2 inline-flex items-center justify-center text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="sr-only">Delete structure option</span>
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>`;
            document.querySelector("#main_structure_fields .button-parent").insertAdjacentHTML("beforebegin", html);
            addChangeFieldKeyHandler(document.querySelector(`[data-structure-field="${field['id']}"] .structure-field`));
            addRemoveFieldKeyHandler(document.querySelector(`[data-structure-field="${field['id']}"] .remove-structure-field`));
        }

        document.querySelectorAll(".option").forEach(elem => {
            elem.addEventListener("change", e => {
                const key = elem.dataset.label;
                const value = e.target.value;

                const callback = (res) => {
                    if (!res.option || !res.option.key) return showError("Something went wrong");

                    showSuccess("Option '" + res.option.key + "' successfully saved");
                }

                post("{{url("/save-option")}}", {key, value}, callback)
            })
        })
        document.querySelector("#add_structure_field").addEventListener("click", e => {
            const callback = (res) => {
                if (!res.field || !res.field.key) return showError("Something went wrong");
                addFieldToMainBlock(res.field);
                showSuccess("Structure field successfully saved");
                hideCreateStructureFieldModal();
            }

            showCreateStructureFieldModal(key => post("{{url("/save-structure-field")}}", {key}, callback));
        })

        const structure_fields = @json($structure_fields);
        structure_fields.forEach(addFieldToMainBlock);
    </script>
@endsection
