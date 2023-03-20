@extends('layout.main-with-navbar')

@section('content')
    <div class="w-full mt-10">
        @foreach($distributors as $distributor)
            <div class="mb-6 d-flex items-center" data-distributor="{{$distributor['distributor']}}">
                <label
                    class="block text-sm font-medium text-gray-900 dark:text-white">{{ucfirst($distributor['distributor'])}}</label>
                @if($distributor['status']=="unactive")
                <button
                    class="mx-4 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                    onclick="activateDistributor('{{$distributor['distributor']}}')">Activate process
                </button>
                @elseif($distributor['status']=="active")
                    <div class="mx-4 process-success text-green-600">Operation in progress</div>
                @endif
                <div class="process-error text-red-600"></div>
                <div class="process-success text-green-600"></div>
                <div class="process-loader text-black-600 d-none">Processing...</div>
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

            distributor = distributor.replaceAll(" ", "");
            loader.classList.remove("d-none");
            await myGet("{{URL("/")}}/" + distributor + "-activate", data => {
                loader.classList.add("d-none");
                console.log(data);
                if(!data["started"]){
                    success.innerHTML="There are no records in the file, so the operation is completed!";
                }else{
                    success.innerHTML="Operation started!";
                }
            }, errorMess => {
                loader.classList.add("d-none");
                error.innerHTML = errorMess;
            })
        }
    </script>
@endsection
