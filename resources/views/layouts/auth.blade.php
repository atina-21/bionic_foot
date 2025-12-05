<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>@yield('title')</title>

    {{-- <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}"> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            padding: 0;
            /* background: #263951;  */
            background: url('{{ asset("images/bg.png") }}') no-repeat center center fixed;
            font-family: 'Inter', sans-serif;
            background-size: cover;
        }

        .auth-wrapper {
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            backdrop-filter: blur(2px);
            background: rgba(0,0,0,0.45);
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 18px;
            box-shadow: 0px 10px 28px rgba(0,0,0,0.35);
            text-align: center;
            backdrop-filter: blur(6px);
        }

        .auth-title {
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 25px;
            color: #263951;
        }

        label {
            display: block;
            text-align: left;
            font-weight: 600;
            margin: 10px 0 6px;
            color: #263951;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            font-size: 1rem;
            border-radius: 8px;
            border: 1px solid #cfd3d7;
            margin-bottom: 12px;
            box-sizing: border-box; 
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            margin-top: 8px;
            background: #2596be;
            color: white;
            font-size: 1rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: #1a7c9c;
        }

        .auth-back {
            display: inline-block;
            margin-top: 14px;
            font-size: 0.95rem;
            color: #2596be;
        }

        .auth-back:hover {
            text-decoration: underline;
        }

        /* ========================== */
        /* RESPONSIVE DESIGN MOBILE  */
        @media (max-width: 480px) {
            .auth-card {
                padding: 28px 26px;
                border-radius: 14px;
            }

            .auth-title {
                font-size: 1.45rem;
            }

            input {
                padding: 10px 12px;
            }

            .btn-primary {
                padding: 10px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>

@yield('content')

</body>
</html>
