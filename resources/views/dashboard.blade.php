<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lab Automation System - Dashboard</title>
  <style>
    :root {
      --primary-blue: #2563eb; /* Navbar logo and hover links */
      --gradient-start: #667eea; /* Page background gradient start */
      --gradient-end: #764ba2; /* Page background gradient end */
      --nav-bg: rgba(255, 255, 255, 0.95); /* Navbar background */
      --card-bg: rgba(255, 255, 255, 0.95); /* Card background */
      --card-shadow: rgba(0, 0, 0, 0.1); /* Card shadow */
      --text-dark: #333; /* Main text color */
      --text-light: #666; /* Card label text color */
      --icon-products: linear-gradient(135deg, #2563eb, #3b82f6); /* Products icon bg */
      --icon-tests: linear-gradient(135deg, #059669, #10b981); /* Tests icon bg */
      --icon-passed: linear-gradient(135deg, #22c55e, #16a34a); /* Passed icon bg */
      --icon-failed: linear-gradient(135deg, #ef4444, #dc2626); /* Failed icon bg */
      --icon-pending: linear-gradient(135deg, #f59e0b, #fbbf24); /* Pending icon bg */
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, var(--gradient-start) 0%, var(--gradient-end) 100%); /* page gradient */
      min-height: 100vh;
      color: var(--text-dark); /* main text color */
    }

    .navbar {
      background: var(--nav-bg); /* navbar bg */
      backdrop-filter: blur(10px);
      padding: 1rem 2rem;
      box-shadow: 0 2px 20px var(--card-shadow); /* navbar shadow */
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .navbar-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      color: var(--primary-blue); /* logo colour */
      text-decoration: none;
    }

    .nav-links {
      display: flex;
      gap: 2rem;
      list-style: none;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--text-dark); /* nav links color */
      font-weight: 500;
      transition: color 0.3s ease;
      position: relative;
    }

    .nav-links a:hover {
      color: var(--primary-blue); /* nav link hover color */
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -5px;
      left: 0;
      background-color: var(--primary-blue); /* underline hover */
      transition: width 0.3s ease;
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
    }

    .header {
      text-align: center;
      margin-bottom: 3rem;
      color: white; /* header text */
    }

    .header h1 {
      font-size: 3rem;
      margin-bottom: 1rem;
      animation: fadeInUp 1s ease;
    }

    .header p {
      font-size: 1.2rem;
      opacity: 0.9;
      animation: fadeInUp 1s ease 0.2s both;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      margin-bottom: 3rem;
    }

    .stat-card {
      background: var(--card-bg); /* card background */
      backdrop-filter: blur(10px);
      padding: 2rem;
      border-radius: 20px;
      box-shadow: 0 8px 32px var(--card-shadow); /* card shadow */
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: fadeInUp 1s ease;
    }

    .stat-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px var(--card-shadow); /* card hover shadow */
    }

    .stat-card .icon {
      width: 60px;
      height: 60px;
      margin: 0 auto 1rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: white;
    }

    .stat-card.products .icon {
      background: var(--icon-products); /* products icon gradient */
    }

    .stat-card.tests .icon {
      background: var(--icon-tests); /* tests icon gradient */
    }

    .stat-card.passed .icon {
      background: var(--icon-passed); /* passed icon gradient */
    }

    .stat-card.failed .icon {
      background: var(--icon-failed); /* failed icon gradient */
    }

    .stat-card.pending .icon {
      background: var(--icon-pending); /* pending icon gradient */
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: bold;
      color: var(--text-dark); /* stat number colour */
      margin-bottom: 0.5rem;
    }

    .stat-label {
      color: var(--text-light); /* stat label colour */
      font-size: 1rem;
      font-weight: 500;
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="navbar-content">
      <a href="#" class="logo">🔬 Lab Automation System</a>
      <ul class="nav-links">
        <li><a href="#">Dashboard</a></li>
        <li><a href="/products">Products</a></li>
        <li><a href="#">Tests</a></li>
        <li><a href="#">Testing Types</a></li>
        <li><a href="/search">🔍</a></li>
      </ul>
    </div>
  </nav>

  <div class="container">
    <div class="header">
      <h1>Laboratory Dashboard</h1>
      <p>Comprehensive testing management for electrical appliances</p>
    </div>

    <div class="stats-grid">
      <div class="stat-card products">
  <div class="icon">📦</div>
  <div class="stat-number">{{$totalProducts}}</div>
  <div class="stat-label">Total Products</div>
</div>
  

      

      
      <div class="stat-card tests">
        <div class="icon">🧪</div>
        <div class="stat-label">Total Tests</div>
      </div>
      <div class="stat-card passed">
        <div class="icon">✅</div>
        <div class="stat-label">Passed Tests</div>
      </div>
      <div class="stat-card failed">
        <div class="icon">❌</div>
        <div class="stat-label">Failed Tests</div>
      </div>
      <div class="stat-card pending">
        <div class="icon">⏳</div>
        <div class="stat-label">Pending Tests</div>
      </div>
    </div>
  
</body>
</html>
