<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Test Records</title>
  <style>
    :root {
      --primary: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --sidebar-bg: #f8fafc;
      --hover-bg: #e0f2fe;
      --text-color: #111827;
      --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
    }

    .top-nav {
      height: 70px;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      box-shadow: var(--shadow);
    }

    .top-nav .menu-toggle {
      font-size: 24px;
      background: none;
      border: none;
      color: var(--primary);
      cursor: pointer;
      display: none;
    }

    .top-nav .app-name {
      font-size: 20px;
      font-weight: bold;
      color: var(--primary);
    }

    .top-nav .right-section {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .theme-button {
      background-color: var(--primary);
      color: #fff;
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
      box-shadow: var(--shadow);
      transition: transform 0.3s ease;
    }

    .sidebar.hidden {
      transform: translateX(-100%);
    }

    .sidebar.active {
      transform: translateX(0);
    }

    .sidebar h2 {
      text-align: center;
      color: var(--primary);
      margin-bottom: 20px;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li a {
      display: block;
      padding: 12px;
      color: var(--text-color);
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
      background: var(--hover-bg);
      color: var(--primary);
      font-weight: bold;
    }

    .main {
      margin-left: 220px;
      padding: 100px 40px 40px;
      transition: margin-left 0.3s ease;
    }

    h1 {
      color: white;
      text-align: center;
      margin-bottom: 20px;
    }

    .button {
      background-color: var(--primary);
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      display: inline-block;
      margin-bottom: 20px;
    }

    .button:hover {
      background-color: #1d4ed8;
    }

    .table-wrapper {
      overflow-x: auto;
      background: white;
      border-radius: 12px;
      box-shadow: var(--shadow);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 900px;
    }

    th, td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }

    th {
      background-color: var(--primary);
      color: white;
    }

    @media (max-width: 1024px) {
      .top-nav .menu-toggle {
        display: block;
      }

      .sidebar {
        transform: translateX(-100%);
        z-index: 999;
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .main {
        margin-left: 0;
        padding: 100px 20px 40px;
      }

      .user-name {
        display: none;
      }
    }
  </style>
</head>
<body>

  <div class="top-nav">
    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
    <div class="app-name">Lab Automation</div>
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

  <div class="main" id="main-content">
    <h1>Test Records</h1>

    <a href="{{ route('tests.create') }}" class="button">Add New Test</a>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Product ID</th>
            <th>Testing ID</th>
            <th>Product Code</th>
            <th>Revision</th>
            <th>Type</th>
            <th>Status</th>
            <th>Tested By</th>
            <th>CPRI Status</th>
            <th>Remarks</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($tests as $test)
            <tr>
              <td>{{ $test->product->product_id ?? 'N/A' }}</td>
              <td>{{ $test->testing_id }}</td>
              <td>{{ $test->product->product_code ?? 'N/A' }}</td>
              <td>{{ $test->product->product_revision ?? 'N/A' }}</td>
              <td>{{ $test->type_of_testing }}</td>
              <td>{{ $test->status }}</td>
              <td>{{ $test->tester->name ?? 'N/A' }}</td>
              <td>
                @if ($test->cpri_status === 'Approved')
                  <span style="color: green; font-weight: bold;">Approved</span>
                @elseif ($test->cpri_status === 'Rejected')
                  <span style="color: red; font-weight: bold;">Rejected</span>
                @else
                  <span style="color: orange;">Pending</span>
                @endif
              </td>
              <td>{{ $test->remarks ?? 'N/A' }}</td>
              <td>
                <a href="{{ route('tests.edit', $test->id) }}">✏️</a>
                <form action="{{ route('tests.destroy', $test->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this test?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" style="background: none; border: none; color: red;">🗑️</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="10">No test records found.</td></tr>
          @endforelse
        </tbody>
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
