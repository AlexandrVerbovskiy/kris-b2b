@extends('layout.main-with-navbar')

@section('content')
    <div class="w-full mt-10">
        @foreach($distributors as $distributor)
            <div class="mb-6 d-flex @if($distributor['distributor']=="distributor 3" && $distributor['status']=="unactive") flex-column items-start @else items-center @endif" data-distributor="{{$distributor['distributor']}}">
                <label
                    class="block text-sm font-medium text-gray-900 dark:text-white">{{ucfirst($distributor['distributor'])}}</label>
                @if($distributor['status']=="unactive")
                    @if($distributor['distributor']=="distributor 3")
                        <div>Key for two-factor authentication: <input type="text" name="distributor3-key"></div>
                    @endif
                    <div class="d-flex">
                        <button
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800
                            @if($distributor['distributor']!="distributor 3") mx-4 @endif"
                            onclick="activateDistributor('{{$distributor['distributor']}}')">Activate process
                        </button>

                        <div class="process-error text-red-600 @if($distributor['distributor']=="distributor 3") ml-4 @endif"></div>
                        <div class="process-success text-green-600"></div>
                        <div class="process-loader text-black-600 d-none">Processing...</div>
                    </div>
                @elseif($distributor['status']=="active")
                    <div class="mx-4 process-success text-green-600">Operation in progress</div>
                @elseif($distributor['status']=="upload")
                    <div class="mx-4 process-success text-black-600">Processing...</div>
                @endif
            </div>
        @endforeach
    </div>

    <script>
        async function activateDistributor(distributor) {
            const parent = document.querySelector(`[data-distributor='${distributor}']`)
            const error = parent.querySelector(".process-error");
            const success = parent.querySelector(".process-success");
            const loader = parent.querySelector(".process-loader");
            error.innerHTML = "";
            success.innerHTML = "";

            let dop = "";
            if (distributor == "distributor 3") {
                const key = parent.querySelector("[name=distributor3-key]");
                if (!key) return error.innerHTML = "Something is wrong with the two-factor authentication";

                const keyValue = key.value;
                if (!keyValue) return error.innerHTML = "Two-factor authentication key can't be empty";
                dop = "?key=" + keyValue;
            }

            distributor = distributor.replaceAll(" ", "");
            loader.classList.remove("d-none");

            const baseUrl = "{{URL("/")}}/" + distributor + "-activate";
            const finalUrl = dop ? baseUrl + dop : baseUrl;

            await myGet(finalUrl, data => {
                loader.classList.add("d-none");
                if (!data["started"]) {
                    success.innerHTML = "There are no records in the file, so the operation is completed!";
                } else {
                    parent.querySelector("button").remove();
                    success.classList.add("mx-4");
                    success.innerHTML = "Operation started!";
                }
            }, errorMess => {
                loader.classList.add("d-none");
                error.innerHTML = errorMess;
            })
        }
    </script>
@endsection
