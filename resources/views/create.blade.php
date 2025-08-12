<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Add New Testing Type</title>
  <style>
    :root {
      --primary: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --card-bg: #ffffff;
            --sidebar-bg: #f8fafc;

      --text-dark: #1f2937;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
      color: var(--text-dark);
      min-height: 100vh;
    }
     .top-nav {
      background: #fff;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      box-shadow: var(--shadow);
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

    .left-section .app-name {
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
      padding: 8px 5px;
      font-weight: bold;
      cursor: pointer;
      box-shadow: var(--shadow);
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


    .container {
      max-width: 600px;
      margin: 80px auto;
      background: var(--card-bg);
      border-radius: 15px;
      box-shadow: var(--shadow);
      padding: 2rem;
    }

    h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 1.5rem;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
    }

    button {
      background-color: var(--primary);
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      font-size: 1rem;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #1e40af;
    }

    .back-link {
      display: inline-block;
      margin-top: 10px;
      text-decoration: none;
      color: var(--primary);
      font-size: 0.95rem;
    }

    .back-link:hover {
      text-decoration: underline;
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

  <!-- ✅ Sidebar -->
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

 
  <div class="container">
    <h2>➕ Add New Testing Type 
    </h2>

    <form action="{{ route('testing-types.store') }}" method="POST">
      @csrf

      <label for="type_name">Testing Type Name</label>
      <input type="text" name="type_name" id="type_name" required>

      <label for="description">Description (optional)</label>
      <textarea name="description" id="description" rows="4" placeholder="Brief details..."></textarea>

      <button type="submit">Add Type</button>
    </form>

    <a href="{{ route('testing-types.index') }}" class="back-link">← Back to List</a>
  </div>
</body>
</html>
