<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    :root {
      --primary: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --card-bg: #ffffff;
      --sidebar-bg: #f8fafc;
      --hover-bg: #e0f2fe;
      --text-color: #111827;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
      min-height: 100vh;
    }

    .top-nav {
      background: #fff;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
    }

    .left-section,
    .right-section {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .app-name {
      font-size: 20px;
      font-weight: bold;
      color: var(--primary);
    }

    .menu-toggle {
      font-size: 24px;
      background: none;
      border: none;
      color: var(--primary);
      cursor: pointer;
      display: none;
    }

    .theme-button {
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .user-name {
      font-weight: bold;
      color: var(--primary);
    }

    .sidebar {
      width: 220px;
      background-color: var(--sidebar-bg);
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

    .sidebar h2 {
      color: var(--primary);
      text-align: center;
      font-size: 22px;
      margin-bottom: 30px;
    }

    .sidebar ul {
      list-style: none;
      padding-left: 0;
    }

    .sidebar ul li a {
      display: block;
      padding: 12px 15px;
      border-radius: 10px;
      color: var(--text-color);
      text-decoration: none;
      transition: background 0.3s, transform 0.2s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background: var(--hover-bg);
      transform: translateX(5px);
      color: var(--primary);
      font-weight: bold;
    }

    .main-content {
      margin-left: 220px;
      padding: 100px 20px 40px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      transition: margin-left 0.3s;
    }

    .form-wrapper {
      width: 100%;
      max-width: 600px;
      padding: 1rem;
      margin: 0 auto;
    }

    .form-container {
      background: var(--card-bg);
      padding: 1.5rem;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      animation: fadeInUp 0.6s ease forwards;
      opacity: 0;
      transform: translateY(40px);
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: var(--primary);
    }

    .grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }

    @media (max-width: 640px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      margin-bottom: 0.4rem;
      font-weight: 600;
      color: var(--text-color);
      font-size: 0.9rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      padding: 0.5rem;
      font-size: 0.9rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: border 0.2s, box-shadow 0.2s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      border-color: var(--primary);
      outline: none;
      box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
    }

    .form-footer {
      margin-top: 1.5rem;
    }

    .form-footer button {
      width: 100%;
      padding: 0.65rem;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.95rem;
      transition: background 0.3s;
    }

    .form-footer button:hover {
      background: #1e40af;
    }

    @media (max-width: 1024px) {
  .menu-toggle {
    display: block;
  }

  .sidebar {
    transform: translateX(-100%);
  }

  .sidebar.hidden {
    transform: translateX(0);
  }

  .main-content {
    margin-left: 0;
  }

  .top-nav {
    justify-content: space-between;
  }

  .app-name {
    position: static;
    transform: none;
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
    <div class="app-name">Lab Automation</div>
  </div>
  <div class="right-section">
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="theme-button">Logout</button>
    </form>
    <div class="user-name">Hi, Aisha</div>
  </div>
</div>


  <aside class="sidebar" id="sidebar">
    <h2>Dashboard</h2>
    <ul>
      <li><a href="/" class="active">🏠 Home</a></li>
      <li><a href="/products">📦 Products</a></li>
      <li><a href="/tests">🧪 Tests</a></li>
      <li><a href="/testing-types">⚙️ Testing Types</a></li>
      <li><a href="/testers">👥 Testers</a></li>
      <li><a href="/search">🔍 Search</a></li>
    </ul>
  </aside>

  <div class="main-content">
    <div class="form-wrapper">
      <div class="form-container">
        <h2>Edit Product</h2>
        <form action="{{ route('products.update', $product->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="grid">
            <div class="form-group">
              <label>Product Code</label>
              <input type="text" name="product_code" value="{{ $product->product_code }}" required>
            </div>
            <div class="form-group">
              <label>Product Revision</label>
              <input type="text" name="product_revision" value="{{ $product->product_revision }}" required>
            </div>
            <div class="form-group">
              <label>Manufacturing Number</label>
              <input type="text" name="manufacturing_number" value="{{ $product->manufacturing_number }}" required>
            </div>
            <div class="form-group">
              <label>Product Type</label>
              <input type="text" name="product_type" value="{{ $product->product_type }}" required>
            </div>
            <div class="form-group" style="grid-column: 1 / -1;">
              <label>Remarks</label>
              <textarea name="remarks" rows="3">{{ $product->remarks }}</textarea>
            </div>
          </div>
          <div class="form-footer">
            <button type="submit">Update Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('hidden');
    }

    window.addEventListener('resize', () => {
      const sidebar = document.getElementById('sidebar');
      if (window.innerWidth >= 1024) {
        sidebar.classList.remove('hidden');
      }
    });
  </script>
</body>
</html>
