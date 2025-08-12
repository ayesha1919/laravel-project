<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Test</title>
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

    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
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
      padding: 100px 40px 40px;
    }

    .form-container {
      background-color: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: var(--shadow);
      max-width: 600px;
      margin: auto;
    }

    h1 {
      text-align: center;
      color: white;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      color: var(--text-color);
      font-weight: 500;
    }

    input[type="text"], select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .btn {
      background-color: var(--primary);
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #1d4ed8;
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
  <div class="main">
    <h1>Edit Test Record</h1>

    <div class="form-container">
      <form action="{{ route('tests.update', $test->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="product_id">Select Product</label>
        <select name="product_id" required>
          @foreach($products as $product)
            <option value="{{ $product->id }}" {{ $product->id == $test->product_id ? 'selected' : '' }}>
              {{ $product->product_id }} - {{ $product->product_code }}
            </option>
          @endforeach
        </select>

        <label for="type_of_testing">Type of Testing</label>
        <input type="text" name="type_of_testing" value="{{ $test->type_of_testing }}" required>

        <label for="status">Status</label>
        <select name="status" required>
          <option value="Passed" {{ $test->status == 'Passed' ? 'selected' : '' }}>Passed</option>
          <option value="Failed" {{ $test->status == 'Failed' ? 'selected' : '' }}>Failed</option>
          <option value="Pending" {{ $test->status == 'Pending' ? 'selected' : '' }}>Pending</option>
        </select>

        <label for="tested_by">Tested By</label>
        <input type="text" name="tested_by" value="{{ $test->tested_by }}" required>
    

<div class="form-group">
  <label>CPRI Approval</label>
  <select name="cpri_status" required>
    <option value="Pending" {{ old('cpri_status', $test->cpri_status) == 'Pending' ? 'selected' : '' }}>Pending</option>
<option value="Approved" {{ old('cpri_status', $test->cpri_status) == 'Approved' ? 'selected' : '' }}>Approved</option>
<option value="Rejected" {{ old('cpri_status', $test->cpri_status) == 'Rejected' ? 'selected' : '' }}>Rejected</option>
  </select>
</div>


        <label for="remarks">Remarks</label>
        <textarea name="remarks" rows="3">{{ $test->remarks }}</textarea>

        <button type="submit" class="btn">Update Test</button>
      </form>
    </div>
  </div>

</body>
</html>
