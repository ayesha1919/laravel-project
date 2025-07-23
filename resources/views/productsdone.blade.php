<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Product</title>

  <style>
    :root {
      --primary-blue: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --card-bg: rgba(255, 255, 255, 0.95);
      --text-dark: #333;
      --text-light: #666;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%);
      min-height: 100vh;
      color: var(--text-dark);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.1);
      width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: var(--primary-blue);
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
    }

    input {
      width: 100%;
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 10px;
      margin-bottom: 1rem;
    }

    button {
      width: 100%;
      padding: 0.75rem;
      background: var(--primary-blue);
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #1d4ed8;
    }

    .errors {
      background: #fef2f2;
      color: #b91c1c;
      padding: 1rem;
      border-radius: 10px;
      margin-bottom: 1rem;
    }
  </style>
</head>

<body>
  <div class="form-container">
    <h2>Add New Product</h2>

    @if ($errors->any())
      <div class="errors">
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>
    @endif

<form action="{{ route('products.store') }}" method="POST">


      @csrf

      <label>Product Code</label>
      <input type="text" name="product_code" required>

      <label>Product Revision</label>
      <input type="text" name="product_revision" required>

      <label>Manufacturing Number</label>
      <input type="text" name="manufacturing_number" required>

      <button type="submit">Save Product</button>
    </form>
  </div>
</body>
</html>
