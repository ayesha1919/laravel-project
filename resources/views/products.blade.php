<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products List</title>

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
      padding: 2rem;
    }

    .container {
      max-width: 1000px;
      margin: 0 auto;
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: var(--primary-blue);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2rem;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 0.75rem;
      text-align: center;
    }

    th {
      background: var(--primary-blue);
      color: white;
    }

    a.button {
      display: inline-block;
      padding: 0.75rem 1.5rem;
      background: var(--primary-blue);
      color: white;
      text-decoration: none;
      border-radius: 10px;
      transition: background 0.3s ease;
      margin-bottom: 1rem;
    }

    a.button:hover {
      background: #1d4ed8;
    }

    .success {
      background: #dcfce7;
      color: #166534;
      padding: 1rem;
      border-radius: 10px;
      margin-bottom: 1rem;
      text-align: center;
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Products List</h2>

    @if (session('success'))
      <div class="success">{{ session('success') }}</div>
    @endif

<a href="/products/create" class="button">Add New Product</a>

    <table>
      <tr>
        <th>ID</th>
        <th>Product ID</th>
        <th>Code</th>
        <th>Revision</th>
        <th>Manufacturing Number</th>
      </tr>

      @foreach ($products as $product)
      <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->product_id }}</td>
        <td>{{ $product->product_code }}</td>
        <td>{{ $product->product_revision }}</td>
        <td>{{ $product->manufacturing_number }}</td>
      </tr>
      @endforeach
    </table>

    {{ $products->links() }}
  </div>
</body>
</html>
