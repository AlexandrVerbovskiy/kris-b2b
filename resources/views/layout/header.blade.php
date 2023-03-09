<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>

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

    <style>
        @media (min-width: 768px) {
            /* Show the menu items */
            .hidden-md {
                display: block !important;
            }

            /* Hide the burger menu */
            .block-md {
                display: none !important;
            }
        }

        .main-navbar{
            z-index: 1;
            position: relative;
        }

        /* Transition for mobile menu */
        #mobile-menu {
            flex-wrap: wrap;
            position: relative;
            transition: transform 0.3s ease-in-out;
            transform-origin: top;
        }

        /* Slide in mobile menu when it is shown */
        #mobile-menu.menu-block {
            transform: translateY(0%);
        }

        /* Slide out mobile menu when it is hidden */
        #mobile-menu.menu-hidden {
            transform: translateY(-100%);
        }
    </style>
</head>
<body>
