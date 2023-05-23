<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>Ragic scrapper</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
            integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"
            async></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
            integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"
            async></script>
    <link href="{{ URL('css/style.bundle.css')}}" rel="stylesheet" type="text/css"/>
</head>
<body class="h-screen bg-gray-50">
<script>
    async function myGet(url, callback = () => {
    }, errorCallback = null) {
        const innerCallback = res => {
            if (res.error) {
                if (errorCallback) return errorCallback(res.message);
                return showError(res.message);
            }
            return callback(res.data)
        }

        try {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            });
            const json = await response.json();
            innerCallback(json);
        } catch (e) {
            console.log(e.message);
        }
    }


    async function post(url, body, callback = () => {
    }) {
        const innerCallback = res => {
            if (res.error) return showError(res.message)
            callback(res.data)
        }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(body)
            });
            const json = await response.json();
            innerCallback(json);
        } catch (e) {
            console.log(e.message);
        }
    }

    let timerToCloseMessage = null;

    function activateMessage(message, type) {
        document.querySelector(".message").innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert" style="margin: 0;">
            ${message}
            <div class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></div>
        </div>`;
        if (timerToCloseMessage) clearTimeout(timerToCloseMessage);
        document.querySelector(".btn-close").addEventListener("click", e => clearTimeout(timerToCloseMessage))
        timerToCloseMessage = setTimeout(() => document.querySelector(".message .btn-close").click(), 5000)
    }

    function showError(message) {
        activateMessage(message, "danger");
    }

    function showSuccess(message) {
        activateMessage(message, "success");
    }
</script>
