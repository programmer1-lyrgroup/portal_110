<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="application-name" content="FS">
    <meta name="apple-mobile-web-app-title" content="FS">
    <meta name="theme-color" content="#343a40">
    <meta name="msapplication-navbutton-color" content="#343a40">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="msapplication-starturl" content="/">
    <link rel="shortcut icon" href="{{ asset( config('layout.resources.favicon') ) }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="@yield('title', config('messenger-ui.site_name'))">
    <title>@yield('title', config('messenger-ui.site_name'))</title>
    @auth
        <link id="main_css" href="{{ asset(mix(messenger()->getProviderMessenger()->dark_mode ? 'dark.css' : 'app.css', 'vendor/messenger')) }}" rel="stylesheet">
    @else
        <link id="main_css" href="{{ asset(mix('dark.css', 'vendor/messenger')) }}" rel="stylesheet">
    @endauth
    <!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.7.1/css/all.min.css">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    -->
    <link rel="stylesheet" href="{{ asset('/custom/RTippin-Online-Resources/font-awesome/5.7.1/css/all.min.css') }}" >
    <link rel="stylesheet" href="{{ asset('/custom/RTippin-Online-Resources/datatables.net/1.10.19/css/dataTables.bootstrap4.min.css') }}" >
    @stack('css')

    <style type="text/css">
        #thread_header_area{
            /* https://www.colorzilla.com/gradient-editor/ */
            /* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#000000+0,474e8e+100&0+0,0.65+100 */
            background: -moz-linear-gradient(top,  rgba(0,0,0,0) 0%, rgba(71,78,142,0.65) 100%); /* FF3.6-15 */
            background: -webkit-linear-gradient(top,  rgba(0,0,0,0) 0%,rgba(71,78,142,0.65) 100%); /* Chrome10-25,Safari5.1-6 */
            background: linear-gradient(to bottom,  rgba(0,0,0,0) 0%,rgba(71,78,142,0.65) 100%); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
            filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00000000', endColorstr='#a6474e8e',GradientType=0 ); /* IE6-9 */
        }
    </style>
</head>
<body>
<wrapper class="d-flex flex-column">
    <nav id="FS_navbar" class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="{{url('/')}}">
            <img src="{{ asset('media/logos/LYRLogo.png') }}" width="30" height="30" class="d-inline-block align-top" alt="Messenger">
            {{config('messenger-ui.site_name')}}
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            <span class="badge badge-pill badge-danger mr-n2" id="nav_mobile_total_count"></span>
        </button>
        <div id="navbarNavDropdown" class="navbar-collapse collapse">
            @auth
                @include('messenger::nav')
            @endauth
        </div>
    </nav>
    <main id="FS_main_section" class="pt-5 mt-4 flex-fill">
        <div id="app">
            @yield('content')
        </div>
    </main>
</wrapper>
<?php
    $has_dll_m1 = "0";
    $has_dll_m2 = "0";
    $servername = "localhost";
    $username = "lyrcomph_netadmin";
    $password = "laborday";
    $user_emp_id = Auth::user()->EMPID;
    // Create connection
    $conn = new mysqli($servername, $username, $password);

    // Check connection
    if ($conn->connect_error) {
        // Do Nothing
    }else{
        // Perform query
        $result = $conn->query("Select portal.fn_messenger_has_dll_m1($user_emp_id) As has_dll_m1, portal.fn_messenger_has_dll_m2($user_emp_id) As has_dll_m2");
        if($result){
            // Associative array
            $row = $result -> fetch_array(MYSQLI_ASSOC);
            foreach($result as $row) {
                $has_dll_m1 = $row["has_dll_m1"];
                $has_dll_m2 = $row["has_dll_m2"];
                break;
            }
            $result->free_result();
        }
    }
    $conn -> close();
?>
<script>
    var local_config = {
        has_dll_m1: "{{$has_dll_m1}}"
        ,has_dll_m2: "{{$has_dll_m2}}"
    };
</script>
@include('messenger::scripts')
</body>
</html>