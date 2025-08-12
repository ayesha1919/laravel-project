<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Test</title>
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

    * { margin: 0; padding: 0; box-sizing: border-box; }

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
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
    }

    .menu-toggle {
      font-size: 26px;
      background: none;
      border: none;
      color: var(--primary);
      cursor: pointer;
      display: none; /* default hidden, show on small screens */
    }

    .app-name {
      font-size: 20px;
      font-weight: bold;
      color: var(--primary);
      margin-left: 10px;
    }

    .right-section {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .theme-button {
      background-color: var(--primary);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: bold;
      cursor: pointer;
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

    .main-content {
      margin-left: 220px;
      padding: 100px 20px 40px;
      display: flex;
      justify-content: center;
      transition: margin-left 0.3s ease;
    }

    .form-wrapper {
      width: 100%;
      max-width: 900px;
    }

    .form-container {
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    }

    h2 {
      text-align: center;
      margin-bottom: 2rem;
      color: var(--primary);
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      margin-bottom: 0.5rem;
      font-weight: 600;
      color: var(--text-color);
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 10px;
    }

    .form-group textarea {
      resize: vertical;
    }

    .form-footer {
      margin-top: 2rem;
    }

    .form-footer button {
      width: 100%;
      padding: 0.75rem;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.3s;
    }

    .form-footer button:hover {
      background: #1e40af;
    }

    @media (max-width: 1024px) {
      .menu-toggle {
        display: block !important;
      }

      .sidebar {
        transform: translateX(-100%);
        z-index: 999;
      }

      .sidebar.show {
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
    <!-- HAMBURGER BUTTON LEFT -->
    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>

    <!-- APP NAME LEFT -->
    <div class="app-name">Lab Automation</div>

    <!-- LOGOUT & USER RIGHT -->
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
        <h2>Add New Test</h2>
        <form action="{{ route('tests.store') }}" method="POST">
          @csrf

          <div class="grid">
            <div class="form-group">
              <label>Product</label>
              <select name="product_id" required>
                <option value="">Select Product</option>
                @foreach ($products as $product)
                  <option value="{{ $product->id }}">
                    {{ $product->product_code }} - {{ $product->product_revision }} - {{ $product->manufacturing_number }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label>Type of Testing</label>
              <select name="type_of_testing" required>
                <option value="">-- Select Testing Type --</option>
                @foreach ($testingTypes as $type)
                  <option value="{{ $type->type_name }}">{{ $type->type_name }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label>Status</label>
              <select name="status" required>
                <option value="">Select Status</option>
                <option value="Passed">Passed</option>
                <option value="Failed">Failed</option>
                <option value="Pending">Pending</option>
              </select>
            </div>

            <div class="form-group">
              <label>Tested By</label>
              <select name="tested_by" required>
                <option value="">-- Select Tester --</option>
                @foreach($testers as $tester)
                  <option value="{{ $tester->id }}">{{ $tester->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label>CPRI Approval</label>
              <select name="cpri_status" required>
                <option value="">-- Select CPRI Status --</option>
                <option value="Pending" {{ old('cpri_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Approved" {{ old('cpri_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Rejected" {{ old('cpri_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
              </select>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
              <label>Remarks (Optional)</label>
              <textarea name="remarks" rows="3"></textarea>
            </div>
          </div>

          <div class="form-footer">
            <button type="submit">Save Test</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('show');
    }
  </script>

</body>
</html>
