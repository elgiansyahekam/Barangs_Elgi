<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Login') - Sistem Inventaris</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icheck-bootstrap/3.0.1/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/adminlte.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body.login-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Source Sans Pro', sans-serif;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            padding: 20px;
        }

        .login-logo a {
            color: #fff;
            font-size: 48px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            display: block;
            text-align: center;
            margin-bottom: 30px;
            text-decoration: none;
            transition: transform 0.3s ease, text-shadow 0.3s ease;
        }

        .login-logo a:hover {
            transform: scale(1.1);
            text-shadow: 2px 2px 12px rgba(0,0,0,0.5);
        }

        .login-box .card {
            box-shadow: 0 15px 50px rgba(0,0,0,0.25);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
        }

        .login-card-body {
            background: #fff;
            padding: 45px;
            position: relative;
        }

        .login-card-body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .login-box h3 {
            text-align: center;
            color: #333;
            margin-bottom: 15px;
            font-weight: 700;
            font-size: 28px;
            letter-spacing: -0.5px;
        }

        .login-box-msg {
            color: #888;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 30px;
            text-align: center;
            line-height: 1.5;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-text {
            background-color: transparent;
            border: none;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 16px;
            z-index: 5;
        }

        .form-control {
            border: 2px solid #e8e8e8;
            height: 50px;
            font-size: 14px;
            border-radius: 12px;
            padding-left: 18px;
            padding-right: 45px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            font-weight: 500;
        }

        .form-control::placeholder {
            color: #aaa;
            font-weight: 500;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.1), inset 0 0 0 0 rgba(102, 126, 234, 0.1);
            background-color: #fff;
            outline: none;
        }

        .form-control:hover {
            border-color: #667eea;
            background-color: #fff;
        }

        .form-control.is-invalid {
            border-color: #dc3545 !important;
            background-color: #fff5f5;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.1);
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 12px;
            margin-top: 6px;
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            height: 50px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 15px;
            letter-spacing: 0.5px;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .icheck-primary input:checked + label::before {
            background-color: #667eea;
            border-color: #667eea;
            box-shadow: inset 0 0 0 2px #fff;
        }

        .icheck-primary label {
            padding-left: 8px;
            font-size: 14px;
            color: #666;
            font-weight: 500;
            cursor: pointer;
        }

        .row {
            display: flex;
            margin: -10px;
        }

        .col-8, .col-4 {
            padding: 10px;
        }

        .col-8 {
            flex: 0 0 66.66%;
        }

        .col-4 {
            flex: 0 0 33.33%;
        }

        hr {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, #ddd, transparent);
            margin: 25px 0;
        }

        p {
            margin-bottom: 12px;
            font-size: 14px;
            color: #666;
        }

        a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .demo-info {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
            font-size: 12px;
            color: #999;
            background: linear-gradient(180deg, transparent, rgba(102, 126, 234, 0.02));
            padding: 20px;
            margin: 20px -45px -45px -45px;
            border-radius: 0 0 20px 20px;
        }

        .demo-info strong {
            color: #667eea;
            font-weight: 600;
        }

        .demo-info p {
            margin: 5px 0;
            color: #888;
        }

        @media (max-width: 480px) {
            .login-box {
                max-width: 100%;
                padding: 10px;
            }

            .login-card-body {
                padding: 30px 20px;
            }

            .login-logo a {
                font-size: 40px;
                margin-bottom: 20px;
            }

            .login-box h3 {
                font-size: 24px;
            }

            .col-8, .col-4 {
                padding: 5px;
            }

            .col-8 {
                flex: 0 0 100%;
            }

            .col-4 {
                flex: 0 0 100%;
                margin-top: 10px;
            }

            .row {
                flex-direction: column;
                margin: 0;
            }
        }
    </style>
</head>
<body class="login-page">
<div class="login-box">
    <div class="login-logo">
        <a href="{{ url('/') }}"><i class="fas fa-warehouse"></i></a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <h3>Sistem Inventaris</h3>
            @yield('content')
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.1/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/adminlte.min.js"></script>
</body>
</html>
