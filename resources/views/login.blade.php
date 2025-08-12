<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Lab Automation</title>
  <style>
    :root {
      --primary: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --card-bg: #ffffff;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .login-card {
      background: var(--card-bg);
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: var(--shadow);
      max-width: 400px;
      width: 100%;
    }

    h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 25px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
      color: #333;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    .btn-login {
      width: 100%;
      margin-top: 25px;
      padding: 12px;
      background-color: var(--primary);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn-login:hover {
      background-color: #1e40af;
    }

    .footer-link {
      text-align: center;
      margin-top: 15px;
    }

    .footer-link a {
      color: var(--primary);
      text-decoration: none;
      font-weight: bold;
    }

    .error {
      color: red;
      font-size: 14px;
      margin-top: 8px;
    }

    @media (max-width: 480px) {
      .login-card {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h2>Lab Automation <br> Login</h2>
    <form method="POST" action="{{ route('login') }}">
      @csrf

      <label for="email">Email</label>
      <input type="email" name="email" id="email" required />
      @error('email') <div class="error">{{ $message }}</div> @enderror

      <label for="password">Password</label>
      <input type="password" name="password" id="password" required />
      @error('password') <div class="error">{{ $message }}</div> @enderror

      <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer-link">
      <a href="#">Forgot password?</a>
    </div>
  </div>

</body>
</html>
