<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lab Automation Dashboard</title>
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

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, var(--gradient-start), var(--gradient-end));
    }

    /* 🌟 NEW NAVBAR STYLING */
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
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-top: 40px;
    }

    .card {
      background-color: var(--card-bg);
      color: var(--text-color);
      padding: 20px;
      border-radius: 15px;
      box-shadow: var(--shadow);
      text-align: center;
      min-height: 150px;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .icon {
      font-size: 28px;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: var(--primary);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 10px;
    }

    .recent-section {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 40px;
    }

    .recent-tests-card {
      flex: 1;
      min-width: 350px;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: var(--shadow);
    }

    .recent-tests-card h3 {
      font-size: 20px;
      color: var(--text-color);
      margin-bottom: 15px;
    }

    .test-entry {
      border-bottom: 1px solid #e5e7eb;
      padding: 12px 0;
    }

    .test-title {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 16px;
      font-weight: 600;
      color: var(--text-color);
    }

    .status {
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 13px;
      text-transform: capitalize;
    }

    .status.passed { background: #dcfce7; color: #15803d; }
    .status.failed { background: #fee2e2; color: #b91c1c; }
    .status.pending { background: #fef9c3; color: #b45309; }

    .test-meta {
      font-size: 13px;
      color: #4b5563;
      margin-top: 5px;
      line-height: 1.4;
    }

    .progress-wrapper {
      flex: 1;
      min-width: 350px;
      background: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: var(--shadow);
    }

    .progress-wrapper h3 {
      color: var(--text-color);
      margin-bottom: 20px;
      font-size: 20px;
    }

    .progress-bar-group {
      margin-bottom: 20px;
    }

    .progress-label {
      font-weight: 600;
      color: var(--text-color);
      margin-bottom: 6px;
    }

    .progress {
      background: #e5e7eb;
      border-radius: 10px;
      overflow: hidden;
      height: 18px;
    }

    .progress div {
      height: 100%;
      text-align: right;
      padding-right: 8px;
      color: white;
      font-size: 12px;
      line-height: 18px;
    }

    .progress .approved { background: #16a34a; }
    .progress .rejected { background: #b91c1c; }
    .progress .pending  { background: #eab308; }

    @media (max-width: 768px) {
      .main { margin-left: 0; padding: 100px 15px; }
      .sidebar { display: none; }
      .recent-section { flex-direction: column; }
    }
  </style>
</head>
<body>
  <!-- ✅ NEW NAVBAR -->
  <div class="top-nav">
    <div class="left-section">
      <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
      <div class="app-name">Lab Automation </div>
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

     <aside class="sidebar" id="sidebar">
    <h2>Dashboard</h2>
    <ul>
      <li><a href="/" class="active">🏠 Home</a></li>
      <li><a href="/products">📦 Products</a></li>
      <li><a href="/tests">🧪 Tests</a></li>
      <li><a href="/testing-types">⚙️ Testing Types</a></li>
      <li><a href="/testers">👥 Testers</a></li>
      {{-- <li><a href="/remarks">📝 Remarks</a></li> --}}
      <li><a href="/search">🔍 Search</a></li>
    </ul>
  </aside>


  <div class="main">
    <div class="cards">
      <div class="card"><div class="icon">📦</div><h3>Total Products</h3><p>{{ $totalProducts }}</p></div>
      <div class="card"><div class="icon">🧪</div><h3>Total Tests</h3><p>{{ $totalTests }}</p></div>
      <div class="card"><div class="icon">✅</div><h3>Passed Tests</h3><p>{{ $passedTests }}</p></div>
      <div class="card"><div class="icon">❌</div><h3>Failed Tests</h3><p>{{ $failedTests }}</p></div>
      <div class="card"><div class="icon">⏳</div><h3>Pending Tests</h3><p>{{ $pendingTests }}</p></div>
    </div>

    <div class="recent-section">
      <div class="recent-tests-card">
        <h3>📊 Recent Test Activity</h3>
        @foreach ($recentTests as $test)
          <div class="test-entry">
            <div class="test-title">
              <strong>{{ $test->testing_id }}</strong>
              <span class="status {{ strtolower($test->status) }}">{{ ucfirst($test->status) }}</span>
            </div>
            <p class="test-meta">
              Product: {{ $test->product?->product_id ?? 'N/A' }}<br>
              <span class="tester">👤 {{ $test->tested_by }}</span>
              <span class="type">{{ $test->type_of_testing }}</span>
              <span class="time">{{ $test->created_at->diffForHumans() }}</span>
            </p>
          </div>
        @endforeach
      </div>

      <div class="progress-wrapper">
        <h3>📈 CPRI Approval Status</h3>
        @php
          $total = $cpriApproved + $cpriRejected + $cpriPending;
          $approvedPct = $total > 0 ? round(($cpriApproved / $total) * 100) : 0;
          $rejectedPct = $total > 0 ? round(($cpriRejected / $total) * 100) : 0;
          $pendingPct  = $total > 0 ? round(($cpriPending / $total) * 100) : 0;
        @endphp

        <div class="progress-bar-group">
          <div class="progress-label">Approved ({{ $approvedPct }}%)</div>
          <div class="progress"><div class="approved" style="width: {{ $approvedPct }}%">{{ $cpriApproved }}</div></div>
        </div>

        <div class="progress-bar-group">
          <div class="progress-label">Rejected ({{ $rejectedPct }}%)</div>
          <div class="progress"><div class="rejected" style="width: {{ $rejectedPct }}%">{{ $cpriRejected }}</div></div>
        </div>

        <div class="progress-bar-group">
          <div class="progress-label">Pending ({{ $pendingPct }}%)</div>
          <div class="progress"><div class="pending" style="width: {{ $pendingPct }}%">{{ $cpriPending }}</div></div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function toggleMenu() {
      document.getElementById('nav-links').classList.toggle('active');
    }
  </script>
</body>
</html>
