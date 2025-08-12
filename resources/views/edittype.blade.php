<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Testing Type</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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

    html, body {
      height: 100%;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
      display: flex;
      flex-direction: column;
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
      z-index: 999;
      transform: translateX(0); /* Visible by default */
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

    .main-container {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 90px 20px 20px 240px;
      min-height: 100vh;
    }

    .edit-form {
      background: white;
      max-width: 600px;
      width: 100%;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      animation: fadeIn 0.7s ease-in-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    h2 {
      color: var(--primary);
      margin-bottom: 20px;
      text-align: center;
    }

    label {
      display: block;
      margin: 10px 0 5px;
      color: #333;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    button {
      background: var(--primary);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      display: block;
      margin: auto;
    }

    button:hover {
      background: #1e40af;
    }

    /* 🔄 Responsive Layout */
    @media (max-width: 768px) {
      .main-container {
        padding: 100px 20px 20px 20px;
      }

      .menu-toggle {
        display: inline-block;
      }

      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.hidden {
        transform: translateX(0);
      }

      .user-name {
        display: none;
      }
    }

    @media (max-width: 480px) {
      .edit-form {
        padding: 20px;
      }

      input, textarea {
        font-size: 16px;
      }

      .theme-button {
        padding: 6px 12px;
      }
    }
  </style>
</head>
<body>
  <!-- ✅ Top Navigation -->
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

  <!-- ✅ Sidebar (Visible by default) -->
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

  <!-- ✅ Main Content -->
  <div class="main-container">
    <div class="edit-form">
      <h2>✏️ Edit Testing Type</h2>
      <form method="POST" action="{{ route('testing-types.update', $type->id) }}">
        @csrf
        @method('PUT')

        <label>Type Name</label>
        <input type="text" name="type_name" value="{{ $type->type_name }}" required>

        <label>Description</label>
        <textarea name="description" rows="4">{{ $type->description }}</textarea>

        <button type="submit">Update</button>
      </form>
    </div>
  </div>

  <!-- ✅ Toggle Script -->
  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('hidden');
    }
  </script>
</body>
</html>
