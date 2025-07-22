<!doctype html>
<html lang="en">
    <head>
        <title>dashboard</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

           <!-- Bootstrap CSS v5.2.1 -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <!-- font family -->
     <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oleo+Script:wght@400;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
   
   <!-- header-css -->

<link rel="stylesheet" href="css/style.css" />
   
    </head>

    <body>
        <!-- This is Header -->
      <x-Header/>

      <!-- This is Sidebar -->
       <x-Sidebar/>


       <!-- This is daahboard -->
           <!-- dashboard -->
     <main class="main-section">
      <div class="dashboard main-container ">
        <h1 >Welcome Our Lab System </h1>
        <!-- row-1 -->
<div class="row mt-lg-2 mt-1 gy-4 ">
  <div class="col-lg-3 col-md-6 ">
    <div class="total-products">
  <div class="text">
    <p>Total Products</p>
    <h2>2</h2>
  
  </div>
  <div class="icon">
     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package h-5 w-5 mr-3"><path d="m7.5 4.27 9 5.15"></path><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>
  </div>
</div>
  </div>
    <div class="col-lg-3 col-md-6 ">
    <div class="total-products">
  <div class="text">
    <p>Total Tests</p>
    <h2>1</h2>
  
  </div>
  <div class="icon">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-test-tube h-6 w-6"><path d="M14.5 2v17.5c0 1.4-1.1 2.5-2.5 2.5h0c-1.4 0-2.5-1.1-2.5-2.5V2"></path><path d="M8.5 2h7"></path><path d="M14.5 16h-5"></path></svg>
  </div>
</div>
  </div>
  <div class="col-lg-3 col-md-6 ">
    <div class="total-products">
  <div class="text">
    <p>Passed Tests</p>
    <h2>1</h2>
  
  </div>
  <div class="icon">
     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle h-6 w-6"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><path d="m9 11 3 3L22 4"></path></svg>
  </div>
</div>
  </div>
   <div class="col-lg-3 col-md-6 ">
    <div class="total-products">
  <div class="text">
    <p>Failed Tests</p>
    <h2>0</h2>
  
  </div>
  <div class="icon">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-xcircle h-6 w-6"><circle cx="12" cy="12" r="10"></circle><path d="m15 9-6 6"></path><path d="m9 9 6 6"></path></svg>
  </div>
</div>
  </div>
</div>

<!-- row-2 -->
 <div class="row gy-4  mt-1">
  <div class="col-lg-6 col-md-6">
 <div class="total-products">
  <div class="text">
    <p>Pending Tasks</p>
    <h2>1</h2>
  
  </div>
  <div class="icon">
   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock h-6 w-6"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
  </div>
</div>
  </div>
   <div class="col-lg-6 col-md-6">
 <div class="total-products">
  <div class="text">
    <p>In Progress</p>
    <h2>1</h2>
  
  </div>
  <div class="icon">
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alert-circle h-6 w-6"><circle cx="12" cy="12" r="10"></circle><line x1="12" x2="12" y1="8" y2="12"></line><line x1="12" x2="12.01" y1="16" y2="16"></line></svg>
  </div>
</div>
  </div>
 </div>

 

<!-- row-3 -->
 <div class="row gy-4 mt-1 ">
  <div class="col-lg-6 col-md-6">
<div class="result-distribution">
  <h4>Test Results Distribution</h4>
  <div class="results">
  <div class="result">
    <p><span>
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#28a745" stroke-width="2" viewBox="0 0 24 24" width="24" height="20">
  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
</svg>

    </span>Pass</p>
<p>1 &nbsp;(100.0%)</p>
  </div>
  <div class="result">
    <p>
      <span><svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#dc3545" stroke-width="2" viewBox="0 0 24 24" width="24" height="20">
  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
</svg>
</span>
      Fail</p>
    <p>0&nbsp;(0.0%)</p>
  </div>
   <div class="result">
    <p><span>
      <svg xmlns="http://www.w3.org/2000/svg" fill="#ffc107" viewBox="0 0 24 24" width="24" height="20">
  <path d="M13 2L3 14h9l-1 8L21 10h-9l1-8z"/>
</svg>

    </span>CPRI</p>
    <p>0&nbsp;(0.0%)</p>
  </div>
   <div class="result">
    <p><span><svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#17a2b8" stroke-width="2" viewBox="0 0 24 24" width="20" height="30">
  <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10a8 8 0 0 1 14.5-2.5M20 4v5h-5M19.5 14a8 8 0 0 1-14.5 2.5M4 20v-5h5" />
</svg>


</span> Remanufacture</p>
    <p>0&nbsp;(0.0%)</p>
  </div>
  <hr>
  <div class="total-test">
    <p>Total Tests</p>
    <p>1</p>
  </div>
  </div>
</div>
  </div>
  <div class="col-lg-6 col-md-6">
<div class="recent-tests">
  <h4>Recent Tests</h4>
  <div class="test-detail">
    <p class="test-id">Test #23012265136997 <span class="test-result">Pass</span></p>
    <p class="test-info">Electrical • Product: 23Capacitors662521
Tester: Faizan • Jul 9, 2025</p>
  </div>
  <hr>
  <a href="#">View all tests</a>
</div>
  </div>
 </div>

 <!-- row-4 -->
  <div class="row mt-4">
    <div class="col-lg-12">
     <div class="testing-overview ">
       <h4 class="mb-2">Testing Overview</h4>
      <div class="row justify-content-center text-center w-100 gy-3 max-auto">
        <div class="col-lg-3">
          <h3 class="mb-1">100.0%</h3>
<p class="green">Pass Rate</p>
        </div>
        <div class="col-lg-3">
          <h3 class="mb-1">0</h3>
<p class="orange">Sent to CPRI</p>
        </div>
        <div class="col-lg-3">
          <h3 class="mb-1">0</h3>
<p class="red">For Remanufacture</p>
        </div>
      </div>
     </div>
    </div>
  </div>
      </div>
     </main>
       <!-- script.js-->
        <script src="js/script.js"></script>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
