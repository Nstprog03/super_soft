<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title') | {{ getAppName() }}</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset(getAppFavicon()) }}" type="image/png">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- General CSS Files -->

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/third-party.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages.css') }}">
    <!-- Add this in the head section of your HTML -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    @if(!Auth::user()->dark_mode)
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css?version='.time()) }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}">
    @else
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style-dark.css?version='.time()) }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.dark.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom-pages-dark.css?version='.time()) }}">
    @endif
    <style>
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css">
    <link href="<?php echo asset('js/tagify/tagify.css')?>" rel="stylesheet">

    @livewireStyles
    @routes
    <script src="{{ asset('vendor/livewire/livewire.js') }}"></script>
    @include('layouts.livewire-turbo')
    <script src="https://cdn.jsdelivr.net/gh/livewire/turbolinks@v0.1.x/dist/livewire-turbolinks.js" data-turbolinks-eval="false" data-turbo-eval="false"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="{{ asset('js/third-party.js') }}"></script>
    <script src="{{ asset('js/custom-scripts.js') }}"></script>
    <script src="{{ asset('js/pages.js') }}"></script>
    <script src="<?php echo asset('js/tagify/tagify.js');?>"></script>
    <script src="<?php echo asset('js/sweetalert2.js');?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
@php
    $staff_data = App\Models\staffMoods::orderby('id', 'DESC')->first();
@endphp

    <style>
        .lds-dual-ring.hidden {
            display: none;
        }
        .lds-dual-ring {
            display: inline-block;
            width: 80px;
            height: 80px;
        }
        .lds-dual-ring:after {
            content: " ";
            display: block;
            width: 64px;
            height: 64px;
            margin: 5% auto;
            border-radius: 50%;
            border: 6px solid #fff;
            border-color: #fff transparent #fff transparent;
            animation: lds-dual-ring 1.2s linear infinite;
        }
        @keyframes lds-dual-ring {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0,0,0,.8);
            z-index: 99999999;
            opacity: 1;
            transition: all 0.5s;
        }
    </style>
    <script>
        function loaderShow(type=null) {
            if(type==1){
                $('#loader').addClass('hidden')
            } else {
                $('#loader').removeClass('hidden')
            }
        }
    </script>
    <script>function base_url(geturl){
        const site_url = '{{url('/')}}';

        return site_url +'/'+geturl;
    }</script>
</head>
@php $styleCss = 'style'; @endphp
@stack('css-style')
<body>
<div id="richList"></div>
<div id="loader" class="lds-dual-ring hidden overlay"></div>
<div class="d-flex flex-column flex-root">
    <div class="d-flex flex-row flex-column-fluid">
        @include('layouts.sidebar')
        <?php $moods = Config::get('constants.moods');
        $style = '';
        if((isset($staff_data) && !empty($staff_data) && isset($moods[$staff_data->mood_type])) && $staff_data->mood_type == 'happy'){
            $style = 'background-color:'.$moods[$staff_data->mood_type].' !important;';
        }
        ?>
        <div class="wrapper d-flex flex-column flex-row-fluid">
            <!-- <div class='container-fluid d-flex align-items-stretch justify-content-between px-0 {{(Auth()->user()->dark_mode) ? 'bg-light' : 'bg-white' }}' style="{{$style}}"> -->
            <div class='container-fluid d-flex align-items-stretch justify-content-between px-0 {{(Auth()->user()->dark_mode) ? 'bg-light' : 'bg-white' }}' >
                @include('layouts.header')
            </div>
            <div class='content d-flex flex-column flex-column-fluid pt-7'>
                @yield('header_toolbar')
                <div class=''>
                    @yield('content')
                </div>
            </div>
            <div class='container-fluid'>
                @include('layouts.footer')
            </div>
        </div>
    </div>
    {{Form::hidden('currentLanguage',checkLanguageSession(),['class'=>'currentLanguage'])}}
</div>

@include('profile.changePassword')
@include('profile.email_notification')
@include('profile.changelanguage')
<script>

    $(document).click(function (event) {
        // Check if the screen width is for mobile/tablet
        if (window.matchMedia("(max-width: 1200px)").matches) {
            // Check if the clicked element is NOT inside the .aside-menu-container__aside-menubar or #sidebar
            if (!$(event.target).closest('.aside-menu-container__aside-menubar, #sidebar').length) {
                $('#sidebar').css({ 'left': '-265px' });
            }
        }
    });

    // Original click handler for opening the sidebar
    $('.aside-menu-container__aside-menubar').click(function () {
        // Apply only for mobile/tablet
        if (window.matchMedia("(max-width: 1200px)").matches) {
            $('#sidebar').css({ 'left': '0' });
        }
    });


    $('#openBookingSlotsPopup').click(function(e){
        e.preventDefault();
        $.ajax({
            url : '{{ route('bookingslots_limit') }}',
            type : 'GET',
            beforeSend : function(){
                loaderShow();
            },
            success : function(response){
                console.log(response);
                loaderShow(1);
                $('#openSlotsPopup').find('#booking_slots_value').val(response.message);
                $('#openSlotsPopup').modal('show');
            },
            error : function(){
                loaderShow(1);
                Swal.fire({
                    title: 'Error',
                    text: "Opps something went wrong!",
                    icon: 'warning',
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Okay'
                });
            }
        })
    });
    
    
    $('#openDefaultSentencePopup').click(function(e){
        e.preventDefault();
        $.ajax({
            url : '{{ route('default_sentence_question') }}',
            type : 'GET',
            beforeSend : function(){
                loaderShow();
            },
            success : function(response){
                console.log(response);
                loaderShow(1);
                $('#defaultSentencePopup').find('#defaultsentence').val(response.message);
                $('#defaultSentencePopup').modal('show');
            },
            error : function(){
                loaderShow(1);
                Swal.fire({
                    title: 'Error',
                    text: "Opps something went wrong!",
                    icon: 'warning',
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Okay'
                });
            }
        })
    });

    $('#updateSlostsLimit').submit(function(e){
        e.preventDefault();
        $.ajax({
            url : '{{ route('bookingslots_limit.update') }}',
            type : 'POST',
            data : $('#updateSlostsLimit').serialize(),
            beforeSend : function(){
                loaderShow();
            },
            success : function(response){
                loaderShow(1);
                Swal.fire({
                    text: response.message,
                    icon: response.status,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Okay'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#openSlotsPopup').find('#booking_slots_value').val('');
                        $('#openSlotsPopup').modal('hide');
                    }
                });
            },
            error : function(){
                loaderShow(1);
                Swal.fire({
                    title: 'Error',
                    text: "Opps something went wrong!",
                    icon: 'warning',
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Okay'
                });
            }
        })
    })
    
    
    $('#updateDefaultSentence').submit(function(e){
        e.preventDefault();
        $.ajax({
            url : '{{ route('default_sentence_question_submit') }}',
            type : 'POST',
            data : $('#updateDefaultSentence').serialize(),
            beforeSend : function(){
                loaderShow();
            },
            success : function(response){
                loaderShow(1);
                Swal.fire({
                    text: response.message,
                    icon: response.status,
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Okay'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#defaultSentencePopup').find('#defaultsentence').val('');
                        $('#defaultSentencePopup').modal('hide');
                    }
                });
            },
            error : function(){
                loaderShow(1);
                Swal.fire({
                    title: 'Error',
                    text: "Opps something went wrong!",
                    icon: 'warning',
                    showCancelButton: false,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Okay'
                });
            }
        });
    });

    $(document).ready(function () {
        setInterval(function () {
            $.ajax({
                url: '{{ route("update_last_time") }}',
                method: 'post',
                data: { '_token': '{{ csrf_token() }}' },
                success: function () {
                    console.log('Last active time updated');
                    // Emit Livewire event to refresh the component
                    @if(Request::is('admin/waste_units'))
                    Livewire.emit('refresh');
                    @endif
                }
            });
        }, 10000);
    });
</script>
@stack('js-scripts')
</body>
</html>
