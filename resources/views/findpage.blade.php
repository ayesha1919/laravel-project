<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Advanced Search | Lab Automation</title>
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
      min-height: 100vh;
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
      font-size: 14px;
    }

    .user-name {
      font-weight: bold;
      color: var(--primary);
      font-size: 14px;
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
      margin-top: 70px;
      padding: 40px;
      width: calc(100% - 220px);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: calc(100vh - 70px);
    }

    .search-box {
      background: var(--card-bg);
      padding: 30px;
      border-radius: 20px;
      box-shadow: var(--shadow);
      max-width: 800px;
      width: 100%;
      animation: fadeIn 0.6s ease-in-out;
    }

    .search-box h1 {
      color: var(--primary);
      text-align: center;
      margin-bottom: 20px;
    }

    form {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.2rem;
      margin-bottom: 20px;
    }

    form input,
    form select {
      padding: 0.7rem;
      border: 1px solid #ccc;
      border-radius: 10px;
      background: #f9f9f9;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    form input:focus,
    form select:focus {
      border-color: var(--primary);
      background: #fff;
      box-shadow: 0 0 8px rgba(37, 99, 235, 0.3);
      outline: none;
    }

    form button {
      padding: 0.75rem 2rem;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
      grid-column: 1 / -1;
      justify-self: center;
    }

    form button:hover {
      background: #1e40af;
      transform: translateY(-2px);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th,
    td {
      border: 1px solid #ddd;
      padding: 0.75rem;
      text-align: center;
    }

    th {
      background: var(--primary);
      color: white;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @media (max-width: 768px) {
      .main {
        margin-left: 0;
        padding: 20px;
        width: 100%;
        flex-direction: column;
      }

      .sidebar {
        position: fixed;
        top: 70px;
        left: 0;
        width: 100%;
        height: auto;
        background-color: var(--sidebar-bg);
        transform: translateX(-100%);
        z-index: 999;
      }

      .sidebar.hidden {
        transform: translateX(0);
      }

      .menu-toggle {
        display: block;
      }

      .right-section {
        flex-direction: column;
        align-items: flex-end;
      }

      .theme-button {
        padding: 6px 12px;
        font-size: 14px;
      }

      table,
      thead,
      tbody,
      th,
      td,
      tr {
        display: block;
      }

      table tr {
        margin-bottom: 1rem;
        box-shadow: var(--shadow);
        border-radius: 10px;
        background: white;
        overflow: hidden;
      }

      table td {
        text-align: left;
        padding: 10px;
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
      }

      table td::before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: var(--primary);
      }

      table th {
        display: none;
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
      <button class="theme-button" onclick="location.href='/logout'">Logout</button>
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

  <!-- ✅ Main Content -->
  <div class="main">
    <div class="search-box">
      <h1>Advanced Search</h1>
      <form action="{{ route('tests.searchResults') }}" method="POST">
        @csrf
        <input type="text" name="product_id" placeholder="Product ID">
        <input type="text" name="testing_id" placeholder="Testing ID">
        <input type="text" name="type_of_testing" placeholder="Type of Testing">
        <input type="text" name="tested_by" placeholder="Tested By">
        <select name="status">
          <option value="">Status</option>
          <option value="Passed">Passed</option>
          <option value="Failed">Failed</option>
          <option value="Pending">Pending</option>
        </select>
        <select name="cpri_status">
          <option value="">CPRI Status</option>
          <option value="Approved">Approved</option>
          <option value="Rejected">Rejected</option>
          <option value="Pending">Pending</option>
        </select>
        <button type="submit">🔍 Search</button>
      </form>

      <!-- ✅ Search Results -->
      @isset($results)
        @if($results->count())
          <table>
            <tr>
              <th>ID</th>
              <th>Product ID</th>
              <th>Testing ID</th>
              <th>Type</th>
              <th>Status</th>
              <th>Tester</th>
              <th>CPRI</th>
            </tr>
            @foreach ($results as $test)
              <tr>
                <td data-label="ID">{{ $test->id }}</td>
                <td data-label="Product ID">{{ $test->product_id }}</td>
                <td data-label="Testing ID">{{ $test->testing_id }}</td>
                <td data-label="Type">{{ $test->type_of_testing }}</td>
                <td data-label="Status">{{ $test->status }}</td>
                <td data-label="Tester">{{ $test->tested_by }}</td>
                <td data-label="CPRI">{{ $test->cpri_status }}</td>
              </tr>
            @endforeach
          </table>
        @else
          <p>No results found.</p>
        @endif
      @endisset
    </div>
  </div>

  <!-- ✅ Sidebar Toggle Script -->
  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('hidden');
    }
  </script>

</body>
</html>
