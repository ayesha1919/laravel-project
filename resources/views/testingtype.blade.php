<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Testing Types | Lab Automation</title>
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
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
      min-height: 100vh;
      padding: 80px 20px 40px 240px;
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

    .page-container {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 30px;
      max-width: 1000px;
      margin: 40px auto;
      box-shadow: var(--shadow);
      animation: fadeInCenter 0.6s ease-in-out;
      transform: translateY(20px);
    }

    @keyframes fadeInCenter {
      from {
        opacity: 0;
        transform: translateY(20px) scale(0.98);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    h1 {
      color: var(--primary);
      font-size: 24px;
      margin-bottom: 20px;
    }

    .btn-add {
      background: var(--primary);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 8px;
      cursor: pointer;
      margin-bottom: 20px;
      transition: background 0.3s ease;
    }

    .btn-add:hover {
      background: #1e40af;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background: var(--primary);
      color: white;
    }

    td {
      color: var(--text-color);
      background: #f9fafb;
    }

    .actions a, .actions form {
      display: inline-block;
      margin-right: 8px;
    }

    .actions form {
      margin: 0;
    }

    .actions button {
      background: none;
      border: none;
      color: red;
      cursor: pointer;
    }

    @media (max-width: 1024px) {
      .menu-toggle {
        display: block;
      }

      .user-name {
        display: none;
      }

      body {
        padding-left: 15px;
      }

      .sidebar {
        transform: translateX(-100%);
        position: fixed;
        z-index: 999;
      }

      .sidebar.active {
        transform: translateX(0);
      }
    }

    @media (max-width: 768px) {
      body {
        padding: 100px 15px;
      }

      .page-container {
        padding: 20px;
      }

      table th, table td {
        font-size: 14px;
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

  <div class="page-container">
    <h1>🧪 Testing Types</h1>

    <a href="{{ route('testing-types.create') }}">
      <button class="btn-add">+ Add New Type</button>
    </a>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Type Name</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($testingTypes as $type)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $type->type_name }}</td>
            <td>{{ $type->description }}</td>
            <td class="actions">
              <a href="{{ route('testing-types.edit', $type->id) }}">✏️</a>
              <form action="{{ route('testing-types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Delete this type?')">
                @csrf
                @method('DELETE')
                <button type="submit">🗑️</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4">No testing types found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('active');
    }
  </script>

</body>
</html>
