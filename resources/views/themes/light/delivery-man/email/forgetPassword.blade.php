<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@lang('Forget Password')</title>
</head>
<body>
<h1>@lang('Forget Password Email')</h1>

@lang('You can reset password from bellow link'):
<a href="{{ route('deliveryman.password.reset', ['token' => $token, 'email' => $email]) }}">@lang('Reset Password')</a>
</body>
</html>
