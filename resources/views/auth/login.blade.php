<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
    <div class="login-container">
    </div class="login-card">
        <div class="login-header">
            <h1>Welcome</h1>
            <p>Please Login To Your Account</p>

        </div>
        @if($errors->any())
        <div class="alert alert denger">
            @foreach($errors->all() as $errors)
                {{$error}}
            @endforeach
        </div>
        @endif
        <form method="POST" action="{{route('login')}}">
            @csrf
            <div class="form-group">
                <label for="email" class="form-label">Email Addresss</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                id="email" name="email" value="{{old('email') }}"
                required autofocus placeholder="Enter your email">
                @error('email')
                    <span class="invalid-feedback">{{$message}}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                id="password" name="password" value="{{old('password') }}"
                required autofocus placeholder="Enter your password">
                @error('password')
                    <span class="invalid-feedback">{{$message}}</span>
                @enderror
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
