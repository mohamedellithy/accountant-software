<!DOCTYPE html>
<html lang="ar" class="light-style layout-menu-fixed" dir="rtl">

<head>
    <meta name="google-site-verification" content="40aCnX7tt4Ig1xeLHMATAESAkTL2pn15srB14sB-EOs" />
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>برنامج محاسبي شامل </title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('theme_2/assets/img/favicon/favicon.ico') }}" />
    <link rel="stylesheet" href="{{ asset('theme_2/assets/css/bootstrap.min.css') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('theme_2/assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ==" crossorigin="anonymous" referrerpolicy="no-referrer"
    />
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('theme_2/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('theme_2/assets/vendor/css/rtl.css') }}" />
    <link rel="stylesheet" href="{{ asset('theme_2/assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('theme_2/assets/css/demo.css') }}" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('theme_2/assets/vendor/css/custome.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('theme_2/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('theme_2/assets/vendor/libs/apex-charts/apex-charts.css') }}" />

    <link href="{{ asset('theme_2/assets/css/select2.min.css') }}" rel="stylesheet">


    <!-- Helpers -->
    <script src="{{ asset('/theme_2/assets/vendor/js/helpers.js') }}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('theme_2//assets/js/config.js') }}"></script>
    {{-- jquery --}}
    <script src="{{ asset('theme_2/assets/js/jquery.min.js') }}"></script>
    <link href="{{ asset('theme_2/assets/editor/summernote-lite.min.css') }}" rel="stylesheet">
    <style>
        .table th {
            padding: 15px 10px;
            color: white !important;
        }

        .table .crud {
            padding: 0px 12px;
            cursor: pointer;
        }

        .form-label {
            font-weight: bold
        }
        .modal-content{
            padding: 20px;
        }
        .select2-container--default .select2-selection--single{
            height: 36px;
            border: 1px solid #d8d3d3;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            line-height: 35px;
        }
        .select2-container{
            display: block !important;
        }
        .select2-container--open, .select2-dropdown {
            z-index: 999999 !important;
        }
        #mobileFilterModal .modal-content {
            max-height: 85vh !important;
            display: flex !important;
            flex-direction: column !important;
            overflow: visible !important;
        }
        #mobileFilterModal .modal-body {
            max-height: 60vh !important;
            overflow-y: auto !important;
            -webkit-overflow-scrolling: touch !important;
            padding-bottom: 25px !important;
        }
        #mobileFilterModal .select2-container {
            width: 100% !important;
            display: block !important;
        }
        #mobileFilterModal .select2-selection {
            height: 45px !important;
            display: flex !important;
            align-items: center !important;
            cursor: pointer !important;
        }
        @media(max-width:1000px){
            .card-header form#filter-data,
            .card-body form#filter-data{
                display: none !important;
            }
            form#filter-data label{
                font-size: 11px;
            }
            .table:not(.table-dark) tr th:first-child, .table:not(.table-dark) tr th:nth-child(2),
            .table:not(.table-static) tr th:first-child, .table:not(.table-static) tr th:nth-child(2),{
                background-color:#233446 !important;
            }
            .table:not(.table-dark) tr td:first-child, .table:not(.table-dark) tr td:nth-child(2),
            .table:not(.table-static) tr td:first-child, .table:not(.table-static) tr td:nth-child(2),{
                background-color:white !important;
            }
            .table .crud {
                padding: 0px 4px;
            }
            .table th , .table td {
                padding: 10px 10px;
                font-size: 12px;
            }
        }

        @media print {
            @page {
                margin: 10mm;
            }
        }
    </style>
    
    <!-- Dynamic Navbar & Sidebar Customization Styles -->
    <style>
        @php
            $sidebar_color = get_setting('sidebar_color', '#1e293b');
            $navbar_color = get_setting('navbar_color', '#ffffff');
        @endphp
        
        .bg-menu-theme {
            background-color: {{ $sidebar_color }} !important;
        }
        .bg-menu-theme .menu-inner-shadow {
            background: linear-gradient({{ $sidebar_color }} 41%, rgba(30, 41, 59, 0.11) 95%, rgba(30, 41, 59, 0)) !important;
        }
        .app-brand .layout-menu-toggle {
            border-color: {{ $sidebar_color }} !important;
        }
        
        .layout-navbar, .bg-navbar-theme {
            background-color: {{ $navbar_color }} !important;
        }

        /* Adjust Navbar text color for contrast if it is dark */
        @if(color_is_dark($navbar_color))
            .bg-navbar-theme .navbar-search-wrapper .search-input,
            .bg-navbar-theme .navbar-nav > .nav-link,
            .bg-navbar-theme .navbar-nav > .nav-item > .nav-link,
            .bg-navbar-theme .navbar-nav .show > .nav-link,
            .bg-navbar-theme .navbar-nav .active > .nav-link,
            .bg-navbar-theme .navbar-nav .nav-link i {
                color: #f8fafc !important;
            }
            .bg-navbar-theme .navbar-search-wrapper .navbar-search-icon {
                color: #cbd5e1 !important;
            }
            .bg-navbar-theme .header-org-name {
                color: #f8fafc !important;
            }
        @else
            .bg-navbar-theme .navbar-search-wrapper .search-input,
            .bg-navbar-theme .navbar-nav > .nav-link,
            .bg-navbar-theme .navbar-nav > .nav-item > .nav-link {
                color: #697a8d !important;
            }
            .bg-navbar-theme .header-org-name {
                color: #2e7d32 !important;
            }
        @endif
    </style>
    @stack('style')
</head>

<body id="rtl">
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('Theme_2.inc.side_navbar')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">

                <!-- Navbar -->
                @include('Theme_2.inc.top_navbar')
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">

                    @if(flash()->message)
                    <div class="show-notify {{ flash()->class }}">
                        {{ flash()->message }}
                    </div>
                    @endif @if($errors->any())
                    <div class="show-notify alert alert-danger">
                        هناك خطأ يمكنك مراجعته
                    </div>
                    @endif

                    <!-- Content -->
                    @yield('content')
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('Theme_2.inc.bottom_footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>
        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->
    <div class="modal fade" id="modalCenter" tabindex="-1" style="display: none;" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" id="modal-content-inner">
            </div>
        </div>
    </div>

    <!-- Core JS -->

    <script src="{{ asset('/theme_2/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('/theme_2/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('/theme_2/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('/theme_2/assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('/theme_2/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('/theme_2/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('/theme_2/assets/js/dashboards-analytics.js') }}"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    {{--
    <script async defer src="https://buttons.github.io/buttons.js"></script> --}} {{--
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script> --}}
    {{-- <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script> --}}
    <script src="{{ asset('/theme_2/assets/js/select2.min.js') }}"></script>

    <script>
        jQuery('document').ready(function() {
            // paginate page 1
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });
        // In your Javascript (external .js resource or <script> tag)
        jQuery(document).ready(function() {
            jQuery('.form-select2').select2();
        });

        // print div (supports 'pos' full-width receipt mode and 'a4' report mode)
        function printDiv(element_id, mode = 'pos') {
            var divToPrint = document.getElementById(element_id);
            if (!divToPrint) return;

            var posWidth = {{ in_array((int) get_setting('pos_paper_width', 80), [58, 80]) ? (int) get_setting('pos_paper_width', 80) : 80 }};
            var isNarrow = posWidth <= 58;
            var isA4 = (mode === 'a4');
            var winWidth = isA4 ? 950 : 850;
            var newWin = window.open('', 'Print-Window', 'width=' + winWidth + ',height=700');

            var posStyles = `
                <style>
                    @page {
                        margin: 1mm;
                    }
                    * {
                        box-sizing: border-box !important;
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                        letter-spacing: 0 !important;
                        color: #000000 !important;
                        -webkit-font-smoothing: none !important;
                    }
                    html, body {
                        width: 100% !important;
                        max-width: none !important;
                        margin: 0 !important;
                        padding: 0 !important;
                        background: #ffffff !important;
                        color: #000000 !important;
                        font-family: 'Arial', 'Tahoma', 'Segoe UI', sans-serif !important;
                        font-size: ${isNarrow ? '12.5px' : '15px'} !important;
                        font-weight: 900 !important;
                        line-height: 1.3 !important;
                        direction: rtl !important;
                        -webkit-text-stroke: 0.35px #000000;
                    }
                    .pos-receipt {
                        width: 100% !important;
                        max-width: none !important;
                        padding: ${isNarrow ? '1mm' : '1mm 1.5mm'} !important;
                        margin: 0 !important;
                        background: #ffffff !important;
                    }
                    .card, .card-header, .card-body, .py-3, .mb-4, .table-responsive {
                        width: 100% !important;
                        max-width: none !important;
                        padding: 0 !important;
                        margin: 0 !important;
                        border: none !important;
                        box-shadow: none !important;
                        background: #ffffff !important;
                        min-height: 0 !important;
                        overflow: visible !important;
                    }
                    .text-nowrap {
                        white-space: normal !important;
                    }
                    .d-flex {
                        display: flex !important;
                    }
                    .align-items-center {
                        align-items: center !important;
                    }
                    /* Header */
                    .card-header br {
                        display: none !important;
                    }
                    .invoice-header {
                        display: flex !important;
                        flex-direction: column !important;
                        align-items: center !important;
                        justify-content: center !important;
                        text-align: center !important;
                        gap: 2px !important;
                        padding-bottom: 5px !important;
                        margin-bottom: 5px !important;
                        border-bottom: 2px solid #000000 !important;
                        width: 100% !important;
                    }
                    .invoice-header > div {
                        display: flex !important;
                        flex-direction: column !important;
                        align-items: center !important;
                        justify-content: center !important;
                        width: 100% !important;
                        margin: 0 !important;
                    }
                    .invoice-header img {
                        max-height: ${isNarrow ? '36px' : '50px'} !important;
                        max-width: ${isNarrow ? '110px' : '150px'} !important;
                        object-fit: contain !important;
                        display: block !important;
                        margin: 0 auto 3px auto !important;
                        filter: contrast(160%) grayscale(100%);
                    }
                    .invoice-header .head {
                        text-align: center !important;
                    }
                    .invoice-header .head strong {
                        font-size: ${isNarrow ? '16px' : '20px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                        display: block !important;
                        line-height: 1.25 !important;
                    }
                    .invoice-header .head p {
                        margin: 2px 0 0 0 !important;
                        font-size: ${isNarrow ? '12.5px' : '15px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                    }
                    .invoice-header .date {
                        flex-direction: row !important;
                        justify-content: center !important;
                        gap: 4px !important;
                        font-size: ${isNarrow ? '12px' : '14.5px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                        margin-top: 2px !important;
                    }
                    .invoice-header .date span {
                        padding: 0 !important;
                    }
                    .invoice-type-title {
                        text-align: center !important;
                        margin: 4px 0 !important;
                        font-size: ${isNarrow ? '14px' : '17px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                    }
                    .custom {
                        display: flex !important;
                        flex-wrap: wrap !important;
                        justify-content: space-between !important;
                        align-items: center !important;
                        gap: 3px 6px !important;
                        padding: 4px 0 5px 0 !important;
                        margin-bottom: 5px !important;
                        border-bottom: 2px solid #000000 !important;
                        font-size: ${isNarrow ? '12.5px' : '15px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                        width: 100% !important;
                    }
                    .custom label, .custom strong {
                        margin: 0 !important;
                        color: #000000 !important;
                        font-weight: 900 !important;
                    }
                    /* Tables */
                    table, .table {
                        width: 100% !important;
                        max-width: none !important;
                        border-collapse: collapse !important;
                        margin: 3px 0 5px 0 !important;
                        color: #000000 !important;
                        table-layout: fixed !important;
                        background: #ffffff !important;
                    }
                    .table thead tr,
                    .table tbody tr {
                        border: none !important;
                        background: #ffffff !important;
                    }
                    .table th,
                    .table td {
                        border: 1.5px solid #000000 !important;
                        padding: ${isNarrow ? '8px 3px' : '10px 4px'} !important;
                        font-size: ${isNarrow ? '12px' : '14.5px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                        background: #ffffff !important;
                        vertical-align: middle !important;
                        text-align: center !important;
                        word-wrap: break-word !important;
                        overflow-wrap: break-word !important;
                        line-height: 1.85 !important;
                    }
                    .table thead th,
                    .table-light th {
                        background-color: #ffffff !important;
                        color: #000000 !important;
                        font-weight: 900 !important;
                        font-size: ${isNarrow ? '12.5px' : '15px'} !important;
                        padding: ${isNarrow ? '9px 3px' : '11px 4px'} !important;
                        text-transform: none !important;
                        border: 2px solid #000000 !important;
                        line-height: 1.75 !important;
                    }
                    /* 4-column invoice items layout: البيان | الكمية | السعر | الإجمالي */
                    .invoice-items-table thead th:nth-child(1),
                    .invoice-items-table tbody tr.item-row td:nth-child(1) {
                        width: 42% !important;
                        text-align: right !important;
                        padding-right: 4px !important;
                    }
                    .invoice-items-table thead th:nth-child(2),
                    .invoice-items-table tbody tr.item-row td:nth-child(2) {
                        width: 12% !important;
                        text-align: center !important;
                    }
                    .invoice-items-table thead th:nth-child(3),
                    .invoice-items-table tbody tr.item-row td:nth-child(3) {
                        width: 23% !important;
                        text-align: center !important;
                    }
                    .invoice-items-table thead th:nth-child(4),
                    .invoice-items-table tbody tr.item-row td:nth-child(4) {
                        width: 23% !important;
                        text-align: center !important;
                    }
                    /* Summary rows */
                    .invoice-items-table tbody tr.summary-row td:first-child {
                        text-align: right !important;
                        padding-right: 4px !important;
                        font-weight: 900 !important;
                    }
                    .invoice-items-table tbody tr.summary-row td.invoice-summary-val {
                        text-align: left !important;
                        padding-left: ${isNarrow ? '5px' : '8px'} !important;
                        font-weight: 900 !important;
                        white-space: nowrap !important;
                    }
                    .invoice-items-table tbody tr.summary-row-start td {
                        border-top: 2.5px solid #000000 !important;
                    }
                    .invoice-items-table tbody tr.summary-row-highlight td {
                        background-color: #ffffff !important;
                        border-top: 2px solid #000000 !important;
                        border-bottom: 2px solid #000000 !important;
                        font-weight: 900 !important;
                        font-size: ${isNarrow ? '13px' : '16px'} !important;
                    }
                    /* Payments receipt table */
                    .table-payments th,
                    .table-payments td {
                        width: 50% !important;
                        text-align: center !important;
                        background: #ffffff !important;
                        color: #000000 !important;
                    }
                    .pos-receipt h5 {
                        text-align: center !important;
                        margin: 0 0 5px 0 !important;
                        padding-bottom: 4px !important;
                        border-bottom: 2px solid #000000 !important;
                        font-size: ${isNarrow ? '15px' : '18px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                    }
                    .pos-receipt > p,
                    .pos-receipt .card-body > p {
                        margin: 3px 0 !important;
                        font-size: ${isNarrow ? '12.5px' : '15px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                    }
                    /* Footer & Signatures */
                    .footer {
                        display: flex !important;
                        justify-content: space-between !important;
                        align-items: center !important;
                        gap: 6px !important;
                        padding-top: 6px !important;
                        margin-top: 4px !important;
                        font-size: ${isNarrow ? '12px' : '14px'} !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                        width: 100% !important;
                    }
                    .footer label, .footer strong {
                        margin: 0 !important;
                        color: #000000 !important;
                        font-weight: 900 !important;
                    }
                    hr {
                        border: none !important;
                        border-top: 2px solid #000000 !important;
                        margin: 6px 0 !important;
                    }
                    .footer table,
                    .table-borderless {
                        border: none !important;
                        margin: 0 !important;
                        width: 100% !important;
                        background: #ffffff !important;
                    }
                    .footer table tr,
                    .footer table th,
                    .footer table td,
                    .table-borderless tr,
                    .table-borderless th,
                    .table-borderless td {
                        border: none !important;
                        background: #ffffff !important;
                        color: #000000 !important;
                        padding: 2px 3px !important;
                        text-align: center !important;
                        font-size: ${isNarrow ? '12px' : '14px'} !important;
                        font-weight: 900 !important;
                    }
                    .footer table p {
                        margin: 2px 0 0 0 !important;
                        padding: 0 !important;
                        font-weight: 900 !important;
                        color: #000000 !important;
                    }
                    .pos-hide {
                        display: none !important;
                    }
                    .pos-dev-footer {
                        text-align: center !important;
                        margin-top: 6px !important;
                        padding-top: 4px !important;
                        border-top: 1px dashed #000000 !important;
                        font-size: ${isNarrow ? '10px' : '13px'} !important;
                        font-weight: 600 !important;
                        -webkit-text-stroke: 0 !important;
                        line-height: 1.4 !important;
                        color: #000000 !important;
                    }
                    /* Medium paper (341px - 599px) */
                    @media (min-width: 341px) {
                        html, body {
                            font-size: 19px !important;
                            -webkit-text-stroke: 0.45px #000000;
                        }
                        .pos-receipt {
                            padding: 2mm 3mm !important;
                        }
                        .invoice-header img {
                            max-height: 65px !important;
                            max-width: 190px !important;
                        }
                        .invoice-header .head strong {
                            font-size: 26px !important;
                        }
                        .invoice-header .head p,
                        .invoice-header .date,
                        .custom,
                        .footer,
                        .footer table th,
                        .footer table td,
                        .table-borderless th,
                        .table-borderless td,
                        .pos-receipt > p,
                        .pos-receipt .card-body > p {
                            font-size: 18px !important;
                        }
                        .invoice-type-title,
                        .pos-receipt h5 {
                            font-size: 22px !important;
                        }
                        .table th,
                        .table td {
                            padding: 12px 6px !important;
                            font-size: 19px !important;
                            border-width: 2px !important;
                        }
                        .table thead th,
                        .table-light th {
                            padding: 13px 6px !important;
                            font-size: 20px !important;
                            border-width: 2.5px !important;
                        }
                        .invoice-items-table tbody tr.summary-row-highlight td {
                            font-size: 21px !important;
                        }
                        .pos-dev-footer {
                            font-size: 10px !important;
                            font-weight: 400 !important;
                            -webkit-text-stroke: 0 !important;
                        }
                    }
                    /* Wide paper / A4-scaled-to-POS thermal drivers (600px+) */
                    @media (min-width: 600px) {
                        html, body {
                            font-size: 24px !important;
                            -webkit-text-stroke: 0.6px #000000;
                        }
                        .pos-receipt {
                            padding: 3mm 4mm !important;
                        }
                        .invoice-header img {
                            max-height: 85px !important;
                            max-width: 240px !important;
                        }
                        .invoice-header .head strong {
                            font-size: 36px !important;
                        }
                        .invoice-header .head p,
                        .invoice-header .date,
                        .custom,
                        .footer,
                        .footer table th,
                        .footer table td,
                        .table-borderless th,
                        .table-borderless td,
                        .pos-receipt > p,
                        .pos-receipt .card-body > p {
                            font-size: 23px !important;
                        }
                        .invoice-type-title,
                        .pos-receipt h5 {
                            font-size: 28px !important;
                        }
                        .table th,
                        .table td {
                            padding: 16px 8px !important;
                            font-size: 24px !important;
                            border-width: 2.5px !important;
                        }
                        .table thead th,
                        .table-light th {
                            padding: 18px 8px !important;
                            font-size: 26px !important;
                            border-width: 3px !important;
                        }
                        .invoice-items-table tbody tr.summary-row-highlight td {
                            font-size: 27px !important;
                            border-top-width: 3.5px !important;
                            border-bottom-width: 3.5px !important;
                        }
                        .invoice-items-table tbody tr.summary-row-start td {
                            border-top-width: 3.5px !important;
                        }
                        .pos-dev-footer {
                            font-size: 12px !important;
                            font-weight: 400 !important;
                            -webkit-text-stroke: 0 !important;
                        }
                    }
                </style>
            `;

            var a4Styles = `
                <style>
                    @page {
                        size: A4 portrait;
                        margin: 10mm;
                    }
                    * {
                        box-sizing: border-box;
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                    body {
                        direction: rtl;
                        background: #ffffff;
                        color: #000000;
                        font-family: 'Tahoma', 'Segoe UI', Arial, sans-serif;
                        font-size: 12px;
                        margin: 0;
                        padding: 10px;
                    }
                    .print-header {
                        display: block !important;
                    }
                    .print-hide {
                        display: none !important;
                    }
                    .card, .card-header, .card-body {
                        border: none !important;
                        box-shadow: none !important;
                        padding: 0 !important;
                    }
                    .table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 10px;
                    }
                    .table th, .table td {
                        border: 1px solid #333;
                        padding: 7px 6px;
                        text-align: center;
                        font-size: 12px;
                        color: #000;
                    }
                    .table th {
                        background-color: #e8f5e9;
                        color: #1b5e20;
                        font-weight: bold;
                    }
                    .pos-dev-footer {
                        text-align: center;
                        margin-top: 14px;
                        padding-top: 6px;
                        border-top: 1px dashed #666;
                        font-size: 9px;
                        font-weight: 400;
                        color: #333;
                    }
                </style>
            `;

            var wrapperClass = isA4 ? 'a4-report' : 'pos-receipt';
            newWin.document.open();
            newWin.document.write(`
                <!DOCTYPE html>
                <html lang="ar" dir="rtl">
                    <head>
                        <meta charset="utf-8" />
                        <title>طباعة</title>
                        ${isA4 ? a4Styles : posStyles}
                    </head>
                    <body>
                        <div class="${wrapperClass}">
                            ${divToPrint.innerHTML}
                            <div class="pos-dev-footer">
                                تطوير وتشغيل بواسطة [multi-solutions] لحلول البرمجيات وتكنولوجيا المعلومات ( 201080766906 )
                            </div>
                        </div>
                        <script>
                            (function() {
                                var printed = false;
                                function triggerPrint() {
                                    if (printed) return;
                                    printed = true;
                                    window.focus();
                                    window.print();
                                }
                                window.onafterprint = function() {
                                    window.close();
                                };
                                var imgs = document.querySelectorAll('img');
                                var pending = 0;
                                imgs.forEach(function(img) {
                                    if (!img.complete) {
                                        pending++;
                                        img.onload = img.onerror = function() {
                                            pending--;
                                            if (pending <= 0) setTimeout(triggerPrint, 100);
                                        };
                                    }
                                });
                                if (pending === 0) {
                                    window.onload = function() { setTimeout(triggerPrint, 120); };
                                    setTimeout(triggerPrint, 250);
                                } else {
                                    setTimeout(triggerPrint, 1500);
                                }
                            })();
                        <\/script>
                    </body>
                </html>
            `);
            newWin.document.close();
        }
    </script>
    <script>
        jQuery("form").on('submit',function(){
            if (jQuery(this).hasClass('ajax-form') || this.id === 'quickAddCustomerForm' || this.id === 'quickAddSupplierForm') {
                return;
            }
            jQuery(this).find("button[type='submit'], input[type='submit']").attr('disabled',true);
        });

        jQuery(document).ready(function($) {
            // --- MOBILE FILTERS DYNAMIC POPUP ---
            if ($(window).width() < 992) {
                var $filterForm = $('#filter-data');
                if ($filterForm.length > 0) {
                    // Create and insert mobile filter trigger button right before the filter form (above the table)
                    var $filterTrigger = $('<button type="button" class="btn btn-outline-primary w-100 mb-3 d-lg-none py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#mobileFilterModal"><i class="bx bx-filter-alt me-2 fs-5"></i>تصفية وترشيح النتائج</button>');
                    $filterForm.before($filterTrigger);
                    
                    // Append filter form to the bottom sheet modal body
                    $filterForm.appendTo('#mobileFilterModalBody');
                    
                    // Format the form elements nicely inside the bottom sheet modal
                    $filterForm.removeClass('d-flex justify-content-between').addClass('row g-3');
                    $filterForm.find('.col-12, .col-md-4, .col-md-3, .nav-item, .mb-3').each(function() {
                        $(this).removeClass('col-md-4 col-md-3 d-flex align-items-center m-2').addClass('col-12 mb-2');
                    });
                    $filterForm.find('.d-flex').each(function() {
                        if (!$(this).hasClass('filters-fields')) {
                            $(this).removeClass('d-flex').addClass('row g-2 m-0 p-0');
                        }
                    });
                    $filterForm.find('select, input').addClass('form-control-lg');

                    // Remove inline onchange and onblur so filter fields don't submit automatically on mobile
                    $filterForm.find('select, input, textarea').each(function() {
                        this.removeAttribute('onchange');
                        this.removeAttribute('onblur');
                        this.onchange = null;
                        this.onblur = null;
                    }).off('change blur');
                    
                    function initMobileSelect2() {
                        if ($.fn.select2) {
                            $('#mobileFilterModalBody').find('.form-select2, select').each(function() {
                                var $select = $(this);
                                if ($select.data('select2')) {
                                    $select.select2('destroy');
                                }
                                $select.select2({
                                    dropdownParent: $('#mobileFilterModal'),
                                    width: '100%'
                                });
                            });
                        }
                    }
                    initMobileSelect2();
                }
            }

            // Ensure Select2 dropdown opens properly when modal is shown
            $('#mobileFilterModal').on('show.bs.modal shown.bs.modal', function() {
                if ($.fn.select2) {
                    $('#mobileFilterModalBody').find('.form-select2, select').each(function() {
                        var $select = $(this);
                        if ($select.data('select2')) {
                            $select.select2('destroy');
                        }
                        $select.select2({
                            dropdownParent: $('#mobileFilterModal'),
                            width: '100%'
                        });
                    });
                }
            });

            // Explicit tap/click handler for mobile select2 container in filter modal
            $(document).on('click mousedown touchstart', '#mobileFilterModalBody .select2-container', function(e) {
                var $select = $(this).siblings('select');
                if (!$select.length) {
                    $select = $(this).prev('select');
                }
                if ($select.length && $.fn.select2) {
                    if (!$select.data('select2') || !$select.data('select2').isOpen()) {
                        $select.select2('open');
                    }
                }
            });

            // Bind Apply button in filter modal to submit the form
            $('#mobileFilterModal .btn-primary').on('click', function() {
                $('#filter-data').submit();
            });

            // --- MOBILE TABLE ACTIONS DYNAMIC POPUP ---
            var $activeTd = null;
            
            $('table tbody tr').each(function() {
                var $row = $(this);
                var $lastTd = $row.find('td:last-child');
                var $actions = $lastTd.find('> a, > button, > form, div.d-flex > a, div.d-flex > button, div.d-flex > form');
                if ($actions.length > 0) {
                    $actions.addClass('d-none d-lg-inline-flex m-1');
                    var $mobileBtn = $('<button type="button" class="btn btn-sm btn-outline-primary d-lg-none py-1 px-2 mobile-actions-trigger-btn" style="font-size:12px; font-weight:600;"><i class="bx bx-dots-vertical-rounded"></i> الإجراءات</button>');
                    $lastTd.append($mobileBtn);
                }
            });

            $(document).on('click', '.mobile-actions-trigger-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var $btn = $(this);
                var $td = $btn.parent();
                $activeTd = $td;
                
                var $row = $btn.closest('tr');
                var $table = $row.closest('table');
                
                // Find entity name dynamically
                var entityName = "";
                var nameColIndex = -1;
                $table.find('thead th').each(function(index) {
                    var text = $(this).text().trim();
                    if (text.indexOf('اسم') !== -1 || text.indexOf('الاسم') !== -1 || text.indexOf('البيان') !== -1) {
                        nameColIndex = index;
                        return false;
                    }
                });
                if (nameColIndex !== -1) {
                    entityName = $row.find('td').eq(nameColIndex).text().trim().replace(/\s+/g, ' ');
                }
                
                // Find entity code dynamically
                var entityCode = "";
                var codeColIndex = -1;
                $table.find('thead th').each(function(index) {
                    var text = $(this).text().trim();
                    if (text.indexOf('كود') !== -1 || text.indexOf('رقم') !== -1) {
                        codeColIndex = index;
                        return false;
                    }
                });
                if (codeColIndex !== -1) {
                    entityCode = $row.find('td').eq(codeColIndex).text().trim().replace(/\s+/g, ' ');
                }
                
                // Fallback for code
                if (!entityCode) {
                    entityCode = $row.find('td:first-child').text().trim().replace(/\s+/g, ' ');
                }
                
                var label = "";
                if (entityName) {
                    label = 'خيارات: ' + entityName;
                    if (entityCode) {
                        label += ' (' + entityCode + ')';
                    }
                } else {
                    label = 'خيارات سجل رقم ' + (entityCode || ($row.index() + 1));
                }
                
                $('#mobileActionsModalLabel').html('<i class="bx bx-cog me-2"></i>' + label);
                
                // Save original parent, HTML and classes before modifying
                $td.find('.d-none').each(function() {
                    var $el = $(this);
                    if (!$el.data('original-parent')) {
                        $el.data('original-parent', $el.parent());
                    }
                    if (!$el.data('original-html')) {
                        $el.data('original-html', $el.html());
                    }
                    if (!$el.data('original-class')) {
                        $el.data('original-class', $el.attr('class'));
                    }
                    if ($el.is('form')) {
                        var $inner = $el.find('a, button');
                        if ($inner.length && !$inner.data('original-html')) {
                            $inner.data('original-html', $inner.html());
                        }
                        if ($inner.length && !$inner.data('original-class')) {
                            $inner.data('original-class', $inner.attr('class'));
                        }
                    }
                });

                var $modalBody = $('#mobileActionsModalBody');
                $modalBody.empty();
                
                // Move elements to modal
                $td.find('.d-none').appendTo($modalBody).removeClass('d-none');
                
                // Style and label each action beautifully
                $modalBody.children().each(function() {
                    var $el = $(this);
                    var isForm = $el.is('form');
                    var $actionEl = isForm ? $el.find('a, button') : $el;
                    
                    var html = $actionEl.html() || '';
                    var isDelete = $actionEl.hasClass('delete-item') || html.indexOf('fa-trash') !== -1 || html.indexOf('bx-trash') !== -1;
                    var isEdit = $actionEl.hasClass('edit-customer') || $actionEl.hasClass('edit-supplier') || $actionEl.hasClass('edit-product') || $actionEl.hasClass('edit-stock') || $actionEl.hasClass('edit-expense') || $actionEl.hasClass('edit-payment') || html.indexOf('fa-edit') !== -1 || html.indexOf('bx-edit') !== -1;
                    var isView = html.indexOf('fa-eye') !== -1 || html.indexOf('bx-show') !== -1 || ($actionEl.attr('href') && $actionEl.attr('href').indexOf('show') !== -1);
                    
                    // Reset class and set layout
                    $actionEl.removeClass().addClass('btn w-100 mb-3 py-3 px-4 text-start d-flex align-items-center justify-content-between');
                    
                    if (isDelete) {
                        $actionEl.addClass('btn-label-danger');
                        $actionEl.html(`
                            <div class="d-flex align-items-center">
                                <i class="bx bx-trash me-3 fs-3 text-danger"></i>
                                <div class="text-start">
                                    <div class="fw-bold text-danger fs-5">حذف السجل</div>
                                    <small class="text-muted">حذف هذا السجل نهائياً من قاعدة البيانات</small>
                                </div>
                            </div>
                            <i class="bx bx-chevron-left text-danger"></i>
                        `);
                    } else if (isEdit) {
                        $actionEl.addClass('btn-label-primary');
                        $actionEl.html(`
                            <div class="d-flex align-items-center">
                                <i class="bx bx-edit me-3 fs-3 text-primary"></i>
                                <div class="text-start">
                                    <div class="fw-bold text-primary fs-5">تعديل البيانات</div>
                                    <small class="text-muted">تعديل وتحديث تفاصيل هذا السجل</small>
                                </div>
                            </div>
                            <i class="bx bx-chevron-left text-primary"></i>
                        `);
                    } else if (isView) {
                        $actionEl.addClass('btn-label-success');
                        $actionEl.html(`
                            <div class="d-flex align-items-center">
                                <i class="bx bx-show me-3 fs-3 text-success"></i>
                                <div class="text-start">
                                    <div class="fw-bold text-success fs-5">عرض التفاصيل</div>
                                    <small class="text-muted">عرض البيانات التفصيلية وكشف الحركات</small>
                                </div>
                            </div>
                            <i class="bx bx-chevron-left text-success"></i>
                        `);
                    } else {
                        var currentText = $actionEl.text().trim() || "إجراء إضافي";
                        $actionEl.addClass('btn-label-secondary');
                        $actionEl.html(`
                            <div class="d-flex align-items-center">
                                <i class="bx bx-cog me-3 fs-3 text-secondary"></i>
                                <div class="text-start">
                                    <div class="fw-bold text-secondary fs-5">${currentText}</div>
                                    <small class="text-muted">تنفيذ هذا الإجراء المخصص</small>
                                </div>
                            </div>
                            <i class="bx bx-chevron-left text-secondary"></i>
                        `);
                    }
                });
                
                $('#mobileActionsModal').modal('show');
            });
 
            $('#mobileActionsModal').on('hidden.bs.modal', function () {
                if ($activeTd) {
                    // Restore original HTML, classes and parent
                    $('#mobileActionsModalBody').children().each(function() {
                        var $el = $(this);
                        
                        var origHtml = $el.data('original-html');
                        var origClass = $el.data('original-class');
                        if (origHtml) $el.html(origHtml);
                        if (origClass) $el.attr('class', origClass);
                        
                        if ($el.is('form')) {
                            var $inner = $el.find('a, button');
                            var innerHtml = $inner.data('original-html');
                            var innerClass = $inner.data('original-class');
                            if (innerHtml) $inner.html(innerHtml);
                            if (innerClass) $inner.attr('class', innerClass);
                        }
                        
                        var $parent = $el.data('original-parent');
                        if ($parent && $parent.length) {
                            $el.appendTo($parent).addClass('d-none');
                        } else {
                            $el.appendTo($activeTd).addClass('d-none');
                        }
                    });
                    
                    $activeTd = null;
                }
            });
        });
   </script>
   @stack('script')

    <!-- Mobile Filter Modal -->
    <div class="modal fade bottom-sheet" id="mobileFilterModal" aria-labelledby="mobileFilterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <h5 class="modal-title" id="mobileFilterModalLabel">تصفية وترشيح النتائج</h5>
                </div>
                <div class="modal-body" id="mobileFilterModalBody">
                    <!-- Filters move here -->
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-primary w-100 py-2" data-bs-dismiss="modal">تطبيق وعرض</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Actions Modal -->
    <div class="modal fade bottom-sheet" id="mobileActionsModal" tabindex="-1" aria-labelledby="mobileActionsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <h5 class="modal-title" id="mobileActionsModalLabel">إجراءات الصف</h5>
                </div>
                <div class="modal-body" id="mobileActionsModalBody">
                    <!-- Actions move here -->
                </div>
            </div>
        </div>
    </div>

</body>

</html>
