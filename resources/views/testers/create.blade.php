<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Tester</title>
  <style>
    :root {
      --primary: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --text-color: #111827;
      --card-bg: #ffffff;
      --sidebar-bg: #f8fafc;
      --hover-bg: #e0f2fe;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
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
      padding: 8px 16px;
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

    .main {
      margin-left: 220px;
      padding: 100px 20px 40px;
      color: white;
      transition: margin-left 0.3s ease;
    }

    .sidebar.hidden ~ .main {
      margin-left: 0;
    }

    .form-wrapper {
      max-width: 600px;
      margin: 0 auto;
      background: var(--card-bg);
      border-radius: 12px;
      padding: 30px;
      box-shadow: var(--shadow);
    }

    .form-wrapper h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
      color: var(--text-color);
    }

    input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }

    button {
      margin-top: 25px;
      width: 100%;
      padding: 12px;
      background-color: var(--primary);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    button:hover {
      background-color: #1e40af;
    }

    .back-link {
      text-align: center;
      margin-top: 15px;
    }

    .back-link a {
      text-decoration: none;
      color: var(--primary);
      font-weight: bold;
    }

    @media (max-width: 768px) {
      .menu-toggle {
        display: block;
      }

      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .main {
        margin-left: 0;
      }

      .user-name {
        display: none;
      }

      .left-section .app-name {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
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

  <!-- ✅ Main Section -->
  <main class="main">
    <div class="form-wrapper">
      <h2>🧪 Add New Tester</h2>

      <form action="{{ route('testers.store') }}" method="POST">
        @csrf

        <label for="name">Name</label>
        <input type="text" name="name" required>

        <label for="email">Email</label>
        <input type="email" name="email" required>

        <label for="department">Department</label>
        <input type="text" name="department">

        <button type="submit">➕ Add Tester</button>
      </form>

      <div class="back-link">
        <a href="{{ route('testers') }}">← Back to List</a>
      </div>
    </div>
  </main>

  <!-- ✅ Sidebar Toggle Script -->
  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('active');
    }
  </script>
</body>
</html>
