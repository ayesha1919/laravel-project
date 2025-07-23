<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Advanced Search | Lab Automation</title>

  <style>
    :root {
      --primary-blue: #2563eb;
      --gradient-start: #667eea;
      --gradient-end: #764ba2;
      --card-bg: rgba(255, 255, 255, 0.95);
      --text-dark: #333;
      --text-light: #666;
    }

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
      min-height: 100vh;
      color: var(--text-dark);
      margin: 0;
      padding: 0;
    }

    .navbar {
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      padding: 1rem 2rem;
      box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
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
      color: var(--primary-blue);
      text-decoration: none;
    }

    .container {
      max-width: 1200px;
      margin: 2rem auto;
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 20px;
    }

    h1 {
      text-align: center;
      margin-bottom: 2rem;
      color: var(--primary-blue);
      font-size: 1.8rem;
    }

    form {
      display: grid;
      gap: 1.5rem;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      margin-bottom: 2rem;
    }

    form input,
    form select {
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 10px;
      background: #f9f9f9;
      transition: all 0.3s ease;
      font-size: 1rem;
    }

    form input:focus,
    form select:focus {
      outline: none;
      border-color: var(--primary-blue);
      background: #fff;
      box-shadow: 0 0 8px rgba(37, 99, 235, 0.3);
    }

    form button {
      grid-column: span 2;
      padding: 0.75rem;
      background: var(--primary-blue);
      color: white;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    form button:hover {
      background: #1e40af;
      transform: translateY(-2px);
    }

    form button:active {
      transform: scale(0.98);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      overflow-x: auto;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 0.75rem;
      text-align: center;
      font-size: 0.95rem;
    }

    th {
      background: var(--primary-blue);
      color: white;
    }

    @media (max-width: 600px) {
      .navbar-content {
        flex-direction: column;
        align-items: flex-start;
      }

      .container {
        padding: 1rem;
        margin: 1rem;
      }

      form button {
        grid-column: span 1;
      }

      h1 {
        font-size: 1.4rem;
      }

      th, td {
        font-size: 0.85rem;
      }
    }
  </style>
</head>

<body>
  <nav class="navbar">
    <div class="navbar-content">
      <a href="#" class="logo">🔬 Lab Automation System</a>
    </div>
  </nav>

  <div class="container">
    <h1>Advanced Search</h1>

    <form action="{{ route('tests.searchResults') }}" method="POST">
      @csrf
      <input type="text" name="product_id" placeholder="Product ID">
      <input type="text" name="testing_id" placeholder="Testing ID">
      <input type="text" name="type_of_testing" placeholder="Type of Testing">
      <select name="status">
        <option value="">Select Status</option>
        <option value="Pass">Pass</option>
        <option value="Fail">Fail</option>
        <option value="Pending">Pending</option>
      </select>
      <button type="submit">Search</button>
    </form>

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
          </tr>
          @foreach($results as $test)
            <tr>
              <td>{{ $test->id }}</td>
              <td>{{ $test->product_id }}</td>
              <td>{{ $test->testing_id }}</td>
              <td>{{ $test->type_of_testing }}</td>
              <td>{{ $test->status }}</td>
              <td>{{ $test->tester_name }}</td>
            </tr>
          @endforeach
        </table>
      @else
        <p>No results found.</p>
      @endif
    @endisset

  </div>
</body>
</html>
