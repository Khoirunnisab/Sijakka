<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: url('{{ asset("images/alunalun.jpg") }}') center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 420px;
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 15px 35px rgba(0,0,0,.25);
        }

        .login-title {
            text-align: center;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 30px;
            padding-left: 45px;
        }

        .icon {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            color: #999;
        }

        .btn-login {
            border-radius: 30px;
            font-weight: 500;
        }

        .forgot {
            font-size: 13px;
            float: right;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h5 class="login-title">Login Admin</h5>

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

<form action="{{ route('admin.login.process') }}" method="POST">
    @csrf

    <div class="mb-3 position-relative">
        <i class="fa fa-user icon"></i>
        <input type="email"
               name="email"
               class="form-control"
               placeholder="Email"
               required>
    </div>

    <div class="mb-2 position-relative">
        <i class="fa fa-lock icon"></i>
        <input type="password"
               name="password"
               class="form-control"
               placeholder="Password"
               required>
    </div>

    <a href="#" class="forgot">Forget password?</a>

    <div class="d-grid mt-4">
        <button class="btn btn-primary btn-login">Login</button>
    </div>
</form>

</div>

</body>
</html>
