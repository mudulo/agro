<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Agricultural Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Manrope', sans-serif;
        background: #0f1419;
        color: #e8e6e3;
        line-height: 1.5;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
      }

      .login-container {
        width: 100%;
        max-width: 420px;
      }

      .logo {
        text-align: center;
        margin-bottom: 3rem;
      }

      .logo-text {
        font-size: 2rem;
        font-weight: 800;
        color: #a8dadc;
        letter-spacing: -0.02em;
      }

      .login-card {
        background: #1a1f26;
        border: 1px solid #2d3748;
        padding: 2.5rem;
      }

      .login-header {
        text-align: center;
        margin-bottom: 2rem;
      }

      .login-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #e8e6e3;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
      }

      .login-header p {
        font-size: 0.9rem;
        color: #718096;
      }

      .form-group {
        margin-bottom: 1.5rem;
      }

      label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #a0aec0;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }

      input[type="email"],
      input[type="password"] {
        width: 100%;
        padding: 0.75rem 1rem;
        background: #0f1419;
        border: 1px solid #2d3748;
        color: #e8e6e3;
        font-size: 0.9rem;
        font-family: 'Manrope', sans-serif;
        transition: all 0.2s;
      }

      input[type="email"]:focus,
      input[type="password"]:focus {
        outline: none;
        border-color: #a8dadc;
        background: #1a1f26;
      }

      .checkbox-group {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
      }

      input[type="checkbox"] {
        width: 16px;
        height: 16px;
        margin-right: 0.5rem;
        cursor: pointer;
      }

      .checkbox-group label {
        margin: 0;
        font-size: 0.85rem;
        text-transform: none;
        letter-spacing: 0;
        font-weight: 500;
        cursor: pointer;
      }

      .btn {
        width: 100%;
        padding: 0.875rem 1.5rem;
        font-size: 0.9rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Manrope', sans-serif;
      }

      .btn-primary {
        background: #a8dadc;
        color: #0f1419;
      }

      .btn-primary:hover {
        background: #8fc4c7;
      }

      .alert {
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
      }

      .alert-danger {
        background: rgba(245, 101, 101, 0.15);
        border: 1px solid rgba(245, 101, 101, 0.3);
        color: #f56565;
      }

      .alert-success {
        background: rgba(72, 187, 120, 0.15);
        border: 1px solid rgba(72, 187, 120, 0.3);
        color: #48bb78;
      }

      .error {
        color: #f56565;
        font-size: 0.8rem;
        margin-top: 0.25rem;
      }

      .login-footer {
        text-align: center;
        margin-top: 2rem;
        font-size: 0.85rem;
        color: #718096;
      }

      .login-footer a {
        color: #a8dadc;
        text-decoration: none;
        font-weight: 600;
      }

      .login-footer a:hover {
        color: #8fc4c7;
      }

      .back-link {
        text-align: center;
        margin-top: 1.5rem;
      }

      .back-link a {
        color: #718096;
        text-decoration: none;
        font-size: 0.85rem;
      }

      .back-link a:hover {
        color: #a0aec0;
      }
    </style>
  </head>
  <body>

    <div class="login-container">

      <div class="logo">
        <div class="logo-text">AGRO</div>
      </div>

      <div class="login-card">
        <div class="login-header">
          <h1>Welcome Back</h1>
          <p>Sign in to your account</p>
        </div>

        @if($errors->any())
          <div class="alert alert-danger">
            @foreach($errors->all() as $error)
              {{ $error }}
            @endforeach
          </div>
        @endif

        @if(session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
          @csrf

          <div class="form-group">
            <label for="email">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              required
              autofocus
            >
            @error('email')
              <div class="error">{{ $message }}</div>
            @enderror
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input
              type="password"
              id="password"
              name="password"
              required
            >
            @error('password')
              <div class="error">{{ $message }}</div>
            @enderror
          </div>

          <div class="checkbox-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me</label>
          </div>

          <button type="submit" class="btn btn-primary">Sign In</button>
        </form>

        <div class="login-footer">
          Don't have an account? <a href="{{ route('register') }}">Sign up</a>
        </div>
      </div>

    

    </div>

  </body>
</html>
