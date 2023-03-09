@extends('layout.header')
@include("layout.menu")
@extends('layout.content')

<script>
    document.querySelector('[aria-controls="mobile-menu"]').addEventListener('click', function() {
        var menu = document.querySelector('#mobile-menu');
        if (menu.classList.contains('menu-hidden')) {
            menu.classList.remove('menu-hidden');
            menu.classList.add('menu-block');
        } else {
            menu.classList.remove('menu-block');
            menu.classList.add('menu-hidden');
        }
    });
</script>

@include("layout.footer")
