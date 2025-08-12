<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Testers | Lab Automation</title>
  <style>
    :root {
      --primary: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --card-bg: #ffffff;
      --sidebar-bg: #f8fafc;
      --hover-bg: #e0f2fe;
      --text-color: #111827;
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

    .app-name {
      font-size: 20px;
      font-weight: bold;
      color: var(--primary);
    }

    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 24px;
      color: var(--primary);
      cursor: pointer;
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
      text-decoration: none;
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
      color: var(--text-color);
    }

    .card {
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: var(--shadow);
      max-width: 1000px;
      margin: 0 auto;
    }

    .section-heading {
      text-align: center;
      
      color: var(--primary);
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 24px;
      font-weight: bolder
    }

    .table-responsive {
      width: 100%;
      overflow-x: auto;
      animation: fadeInUp 0.6s ease-in-out;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .table-responsive table {
      min-width: 600px;
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      padding: 12px;
      border: 1px solid #e5e7eb;
      text-align: left;
  
    }
    th {
      /* background-color: var(--hover-bg); */
      background: var(--primary);

      color: white;
    }

    .actions form {
      display: inline;
    }

    .actions button {
      background: none;
      border: none;
      color: red;
      cursor: pointer;
    }

    .alert {
      background: #dcfce7;
      color: #166534;
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    @media (max-width: 768px) {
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

      .menu-toggle {
        display: inline;
      }
    }
  </style>
</head>
<body>

  <!-- Top Navbar -->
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

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h2>Dashboard</h2>
    <ul>
      <li><a href="/">🏠 Home</a></li>
      <li><a href="/products">📦 Products</a></li>
      <li><a href="/tests">🧪 Tests</a></li>
      <li><a href="/testing-types">⚙️ Testing Types</a></li>
      <li><a href="/testers" class="active">👥 Testers</a></li>
      <li><a href="/search">🔍 Search</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main">
    <div class="card">
      <h2 class="section-heading">Testers Record</h2>
      <div style="text-align: right; margin-bottom: 20px;">
        <a href="{{ route('testers.create') }}" class="theme-button">+ Add Tester</a>
      </div>

      @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
      @endif

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Department</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($testers as $index => $tester)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $tester->name }}</td>
                <td>{{ $tester->email }}</td>
                <td>{{ $tester->department }}</td>
                <td class="actions">
                  <a href="{{ route('testers.edit', $tester->id) }}">✏️</a>
                  <form action="{{ route('testers.destroy', $tester->id) }}" method="POST" onsubmit="return confirm('Delete this tester?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">🗑️</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align: center;">No testers found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('active');
    }
  </script>

</body>
</html>
