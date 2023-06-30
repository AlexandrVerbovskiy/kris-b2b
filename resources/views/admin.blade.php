@php
    //@if($distributor['distributor']=="distributor 2"||$distributor['distributor']=="distributor 1") @continue @endif
@endphp

@extends('layout.main-with-navbar')

@section('content')
    <div class="w-full mt-10">
        @foreach($distributors as $distributor)
            <div class="mb-6 d-flex items-center" data-distributor="{{$distributor['distributor']}}">
                <label
                    class="block text-sm font-medium text-gray-900">{{ucfirst($distributors_names[$distributor['distributor']])}}</label>
                @if($distributor['status']=="unactive")
                    <div class="action-block" style="display: flex;align-items: center;">
                        @if($distributor['distributor']=="distributor 3")
                            <input class="mx-4 w-[300px] rounded-lg" type="text" name="distributor3-key"
                                   placeholder="Key for two-factor authentication">
                        @endif
                        <button
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 text-center  @if($distributor['distributor']=="distributor 3") mr-4 @else mx-4 @endif"
                            onclick="activateDistributor('{{$distributor['distributor']}}')">Activate process
                        </button>
                    </div>

                    @if(isset($distributor["updated_at"]))
                        <div class="last-update-date text-black-600">{{$distributor["updated_at"]}}</div>
                    @endif

                    <div class="process-error text-red-600"></div>
                    <div class="process-success text-green-600"></div>
                    <div class="process-loader text-black-600 d-none">Processing...</div>
                @elseif($distributor['status']=="active")
                    <div class="mx-4 process-success text-green-600">Operation in progress</div>
                @elseif($distributor['status']=="upload")
                    <div class="mx-4 process-success text-black-600">Processing...</div>
                @endif
            </div>
        @endforeach
    </div>

    <script>
        const onSuccessStartedDistributor = (distributor) => {
            const parent = document.querySelector(`[data-distributor='${distributor}']`);
            const success = parent.querySelector(".process-success");
            const loader = parent.querySelector(".process-loader");

            if (!loader || !parent || !success) return;

            loader.classList.add("d-none");
            parent.querySelector(".action-block").remove();
            success.classList.add("mx-4");
            success.innerHTML = "Operation started!";
        }

        const onErrorStartedDistributor = (distributor, errorMess) => {
            const parent = document.querySelector(`[data-distributor='${distributor}']`)
            const error = parent.querySelector(".process-error");
            const loader = parent.querySelector(".process-loader");

            if (!loader || !error) return;
            loader.classList.add("d-none");
            error.innerHTML = errorMess;
        }

        async function activateDistributor(distributor) {
            const parent = document.querySelector(`[data-distributor='${distributor}']`)
            const error = parent.querySelector(".process-error");
            const success = parent.querySelector(".process-success");
            const loader = parent.querySelector(".process-loader");
            const distributorNumber = distributor.split(" ")[1];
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

            const distributorName = distributor.replaceAll(" ", "");
            loader.classList.remove("d-none");

            const baseUrl = "{{URL("/")}}/" + distributorName + "-activate";
            const finalUrl = dop ? baseUrl + dop : baseUrl;

            await myGet(finalUrl, data => {
                onSuccessStartedDistributor(distributor);
            }, errorMess => {
                onErrorStartedDistributor(distributor, errorMess);
            })
        }
    </script>
@endsection
