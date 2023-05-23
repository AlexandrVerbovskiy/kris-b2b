<h2 class="mt-10 mb-6" style="font-size: 25px; font-weight: 600;">Relations between files and distributors</h2>
<div id="relations_distributor_1" class="w-full">
    <label class="block mb-2 text-sm font-medium text-gray-900">{{ucfirst($distributors_names["distributor 1"])}}</label>
    <div class="button-parent flex justify-end mb-10">
        <button data-type="distributor 1" type="button"
                class="add-relation text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            Add relation
        </button>
    </div>
</div>

<div id="relations_distributor_2" class="w-full">
    <label class="block mb-2 text-sm font-medium text-gray-900">{{ucfirst($distributors_names["distributor 2"])}}</label>
    <div class="button-parent flex justify-end mb-10">
        <button data-type="distributor 2" type="button"
                class="add-relation text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            Add relation
        </button>
    </div>
</div>

<div id="relations_distributor_3" class="w-full">
    <label class="block mb-2 text-sm font-medium text-gray-900">{{ucfirst($distributors_names["distributor 3"])}}</label>
    <div class="button-parent flex justify-end mb-10">
        <button data-type="distributor 3" type="button"
                class="add-relation text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            Add relation
        </button>
    </div>
</div>

<div id="relations_distributor_4" class="w-full">
    <label class="block mb-2 text-sm font-medium text-gray-900">{{ucfirst($distributors_names["distributor 4"])}}</label>
    <div class="button-parent flex justify-end mb-10">
        <button data-type="distributor 4" type="button"
                class="add-relation text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            Add relation
        </button>
    </div>
</div>

<div id="relations_distributor_5" class="w-full">
    <label class="block mb-2 text-sm font-medium text-gray-900">{{ucfirst($distributors_names["distributor 5"])}}</label>
    <div class="button-parent flex justify-end mb-10">
        <button data-type="distributor 5" type="button"
                class="add-relation text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            Add relation
        </button>
    </div>
</div>



<script>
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
        const firstInputDisabled = relation.file_type=="distributor 5"?"disabled":"";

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
