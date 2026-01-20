<!DOCTYPE html>
    <head>
        <meta charset="UTF-8"/>
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <link rel="icon" type="image/x-icon" href="{{ getFile(basicControl()->favicon_driver,basicControl()->favicon) }}"/>
        <title>{{ basicControl()->site_title }} | @yield('title')</title>
        <link rel="stylesheet" href="{{ asset($themeTrue . 'css/bootstrap.css') }}"/>
    <style>
        .error-section {
            height: 100vh;
            width: 100vw;
            background-color: #f76b6a0a;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .error-section .error-content {
            color: #26282c;
        }
        .error-section .error-thum {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-section .error-content .error-title {
            font-size: 120px;
            font-family: sans-serif;
            font-weight: 700;
            line-height: 1;
        }
        .error-section .error-content .error-info {
            font-size: 40px;
            line-height: 1.3;
        }
        .error-section .error-content .btn-area {
            margin-top: 30px;
        }
        .error-section .error-content .btn-area .cmn-btn {
            text-transform: none;
        }

        .cmn-btn {
            background: #f76b6a;
            padding: 10px 20px;
            border-radius: 9999px;
            transition: all 0.3s ease-in-out;
            font-size: 16px;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 500;
            text-transform: capitalize;
            text-decoration: none;
        }

        .cmn-btn:hover{
            text-decoration: underline;
        }

        @media (max-width: 991px) {
            .error-section {
                padding: 100px 0;
            }
            .error-section .error-content .error-title {
                font-size: 100px;
            }
            .error-section .error-content .error-info {
                font-size: 30px;
            }
        }
        @media (max-width: 575px) {
            .error-section {
                text-align: center;
                min-height: 100%;
                min-width: 100%;
            }
        }
    </style>
    </head>
    <body class="">
        @yield('content')
        <script src="{{ asset($themeTrue . 'js/bootstrap.min.js')}}"></script>
    </body>
</html>
