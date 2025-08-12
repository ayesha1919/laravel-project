<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products List</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    :root {
      --primary-blue: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --card-bg: rgba(255, 255, 255, 0.95);
      --text-dark: #333;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
      min-height: 100vh;
      margin: 0;
    }

    .top-nav {
      height: 70px;
      background-color: #fff;
      box-shadow: var(--shadow);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
    }

    .top-nav .left-section {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .menu-toggle {
      font-size: 24px;
      background: none;
      border: none;
      color: var(--primary-blue);
      cursor: pointer;
      display: none;
    }

    .logo {
      color: var(--primary-blue);
      font-weight: bold;
      font-size: 20px;
    }

    .top-nav .right-section {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .theme-button{
      background-color: var(--primary-blue);
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }

    .user-name {
      font-weight: bold;
      color: var(--primary-blue);
    }

    .sidebar {
      width: 220px;
      background-color: #f8fafc;
      padding: 30px 15px;
      position: fixed;
      top: 70px;
      bottom: 0;
      left: 0;
      overflow-y: auto;
      transition: transform 0.3s ease;
      z-index: 999;
    }

    .sidebar.hidden {
      transform: translateX(-100%);
    }

    .sidebar.active {
      transform: translateX(0);
    }

    .sidebar h2 {
      color: var(--primary-blue);
      text-align: center;
      font-size: 22px;
      margin-bottom: 35px;
    }

    .sidebar ul {
      list-style: none;
      padding-left: 0;
    }

    .sidebar ul li a {
      display: block;
      padding: 12px 15px;
      border-radius: 10px;
      color: #111827;
      text-decoration: none;
      transition: background 0.3s, transform 0.2s;
    }

    .sidebar ul li a:hover {
      background: #e0f2fe;
      transform: translateX(5px);
      color: var(--primary-blue);
    }

    .main-content {
      margin-left: 220px;
      padding: 100px 20px 40px;
      transition: margin-left 0.3s ease;
    }

    .container {
      max-width: 1100px;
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

    .action-btns a,
    .action-btns form {
      display: inline-block;
      margin: 0 5px;
    }

    .action-btns form {
      display: inline;
    }

    .action-btns button {
      background: transparent;
      border: none;
      color: red;
      cursor: pointer;
      font-weight: bold;
    }

    .action-btns button:hover {
      color: darkred;
    }

    .action-btns a.edit {
      color: #2563eb;
      text-decoration: underline;
    }

    @media (max-width: 1024px) {
      .menu-toggle {
        display: block;
      }

      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
      }

      .user-name {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="top-nav">
    <div class="left-section">
      <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
      <div class="logo">Lab Automation</div>
    </div>
   <div class="right-section">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="theme-button">Logout</button>
    </form>
    <div class="user-name">Hi, Aisha</div>
</div>

  </div>

  <div class="sidebar" id="sidebar">
    <h2>Dashboard</h2>
    <ul>
      <li><a href="/">🏠 Home</a></li>
      <li><a href="/products">📦 Products</a></li>
      <li><a href="/tests">🧪 Tests</a></li>
      <li><a href="/testing-types">⚙️ Testing Types</a></li>
      <li><a href="/testers">👥 Testers</a></li>
      <li><a href="/search">🔍 Search</a></li>
    </ul>
  </div>

  <div class="main-content">
    <div class="container">
      <h2>Products List</h2>

      @if (session('success'))
        <div class="success">{{ session('success') }}</div>
      @endif

      <a href="{{ route('products.create') }}" class="button">Add New Product</a>

      <table>
        <tr>
          <th>ID</th>
          <th>Product ID</th>
          <th>Code</th>
          <th>Revision</th>
          <th>Manufacturing No.</th>
          <th>Product Type</th>
          {{-- <th>Testing Type</th> --}}
          <th>Remarks</th>
          <th>Actions</th>
        </tr>

        @foreach ($products as $product)
        <tr>
          <td>{{ $product->id }}</td>
          <td>{{ $product->product_id }}</td>
          <td>{{ $product->product_code }}</td>
          <td>{{ $product->product_revision }}</td>
          <td>{{ $product->manufacturing_number }}</td>
          <td>{{ $product->product_type }}</td>
          {{-- <td>{{ $product->testing_type }}</td> --}}
          <td>{{ $product->remarks ?? '-' }}</td>
          <td class="action-btns">
            <a href="{{ route('products.edit', $product->id) }}" class="edit">✏️</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?');">
              @csrf
              @method('DELETE')
              <button type="submit">🗑️</button>
            </form>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('active');
    }
  </script>

</body>
</html>
