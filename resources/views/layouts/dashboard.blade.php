<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="AFS">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Inventory Masjid Al-Nasr') }}</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stylecustom.css') }}">
    <script src="{{ asset('js/app.js') }}"></script>



</head>

<body>

    <div class="d-flex" id="wrapper">
        <div class="bg-primary border-right" id="sidebar-wrapper">
<div class="sidebar-heading d-flex justify-content-between align-items-center text-white px-3 py-3">
    <div class="fw-semibold text-uppercase small">
        SI Inventory Masjid<br>
        <span class="fw-normal opacity-75">Al-Nasr</span>
    </div>

</div>





            <div class="list-group list-group-flush">
                <a href="{{ url('dashboard') }}" class="list-group-item list-group-item-action {{ Request::is('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ url('barang') }}" class="list-group-item list-group-item-action {{ Request::is('barang') ? 'active' : '' }}">Barang</a>
                <a href="{{ url('barangmsk') }}" class="list-group-item list-group-item-action {{ Request::is('barangmsk') ? 'active' : '' }}">Barang Masuk</a>
                <a href="{{ url('barangklr') }}" class="list-group-item list-group-item-action {{ Request::is('barangklr') ? 'active' : '' }}">Barang Keluar</a>

                <a class="list-group-item list-group-item-action" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

            </div>
        </div>
        <div id="page-content-wrapper">
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>


</body>

</html>