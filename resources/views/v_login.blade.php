{{-- v_login.blade.php --}}
{{--
* v_login
* Login user
* @Author 64160267 Kanokpol Promtha
* @Create Date 08-01-2023
--}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="img\title_img.png" type="image/x icon">
    <title>Mission Impossible System</title>
    <link rel="stylesheet" href="css/login.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>
    {{-- wrapper start --}}
    <div class="wrapper">
        {{-- form start --}}
        <form method="POST" action="{{ route('login') }}" name="loginForm" > {{-- Add a name attribute --}}
            @csrf {{-- Add CSRF token --}}
            {{-- Display errors if they exist --}}
            @if (Session::has('user'))
                {{-- <script>
                    swal("Message", "{{ Session::get('user') }}", 'info', {
                        icon: 'info',
                        title: 'ไม่พบชื่อผู้ใช้',
                        showConfirmButton: false,
                        timer: 2000,
                        buttons: false,
                    });
                </script> --}}
            @elseif (Session::has('pass'))
                <script>
                    swal("Message", "{{ Session::get('pass') }}", 'error', {
                        icon: 'error',
                        title: 'ข้อมูลไม่ถูกต้อง',
                        showConfirmButton: false,
                        timer: 2000,
                        buttons: false,
                    });
                </script>
            @endif
            {{-- logo start --}}
            <div class="logo">
                <h1>MIS</h1>
            </div>
            {{-- logo end --}}
            {{-- input-box start --}}
            <label class="input-box username-field">
                <img src="img/login_img/icon username.png" alt="">
                <input type="text" name="user_username" class="username" placeholder="USERNAME" maxlength="15">
                {{-- alert --}}
                <span class="error username-error">
                    <i class='bx bxs-error-circle' ></i>
                    <p class="error-text"></p>
                </span>
            </label>
            {{-- input-box end --}}
            {{-- input-box start --}}
            <label class="input-box password-field">
                <img src="img/login_img/icon password.png" alt="">
                <input type="password" name="user_password" id="password" class="password" placeholder="PASSWORD" maxlength="15">
                {{-- show password --}}
                <div class="hide"><i class='bx bx-hide show-hide' aria-hidden="true" id="eye" onclick="toggle()"></i></div>
                {{-- alert --}}
                <span class="error password-error">
                    <i class='bx bxs-error-circle' ></i>
                    <p class="error-text"></p>
                </span>
            </label>
            {{-- input-box end --}}
            {{-- login-box start --}}
            <div class="login-box">
                {{-- login-box start --}}
                <div class="login-button">
                    <h3>LOGIN</h3>
                    {{-- button start --}}
                    <button type="submit" class="btn" >
                        <img src="img/login_img/ant-design_login-outlined.png" alt="">
                    </button>
                    {{-- button end --}}
                </div>
                {{-- login-box end --}}
            </div>
            {{-- login-box end --}}
        </form>
        {{-- form end --}}
    </div>
    {{-- wrapper end --}}
</body>
<script type="text/javascript" src="{{ URL::asset('js/login.js') }}"></script>
</html>
