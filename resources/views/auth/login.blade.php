<!DOCTYPE html>
<html>
<head>
    <title>HosuTrackInn Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="login-container">

    <div class="login-box">

        <div class="login-logo">
            <img src="{{ asset('images/logo.jpeg') }}" alt="HosuTrackInn Logo">
        </div>

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>
                    <i class="bi bi-person-fill"></i>Login ID / Email
                    @error('login')
                        <span class="input-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input type="text"  name="login"  value="{{ old('login') }}" placeholder="Enter ID or Email...">
            </div>

            <div class="form-group">
                <label>
                    <i class="bi bi-lock-fill"></i>Password
                    @error('password')
                        <span class="input-error">* {{ $message }}</span>
                    @enderror
                </label>
                <input  type="password"  name="password"  placeholder="Enter Password...">
            </div>    
            <button type="submit" class="login-btn">Login</button>
        </form>

    </div>

</div>
</body>
</html>