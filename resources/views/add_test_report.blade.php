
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


       <!-- This is Add Test report -->
     <main class="main-section">
      <div class="addproduct main-container ">
           <div class="product-top mt-4">
      <div class="product-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package h-5 w-5 mr-3"><path d="m7.5 4.27 9 5.15"></path><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>
      </div>
      <div class="product-info">
        <h2>Test Management</h2>
      <p>Manage product testing and results</p>
      </div>
    </div>
    <!-- Add Test -->
<div class="product-form p-2 ">
  <form>
    <div class="row g-lg-3 g-2">
      <div class="col-md-6">
        <label class="form-label mb-1">Product *</label>
        <select class="form-select" required>
          <option value="">Select a product</option>
          <option value="23Capacitors662521">Capacitors (23Capacitors662521)</option>
          <option value="11Switch Gear443893">Switch Gear (11Switch Gear443893)</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Test Type *</label>
        <select class="form-select" required>
          <option value="Electrical" selected>Electrical</option>
          <option value="Mechanical">Mechanical</option>
          <option value="Thermal">Thermal</option>
          <option value="Environmental">Environmental</option>
          <option value="Endurance">Endurance</option>
          <option value="Safety">Safety</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Test Code *</label>
        <input type="text" class="form-control shadow-none" placeholder="Enter test code" required>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Roll Number</label>
        <input type="text" class="form-control shadow-none" placeholder="Enter test roll number" readonly value="5801">
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Status *</label>
        <select class="form-select" required>
          <option value="pending">Pending</option>
          <option value="in-progress">In-progress</option>
          <option value="completed">Completed</option>
          <option value="failed">Failed</option>
          <option value="retest">Retest</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Result *</label>
        <select class="form-select" required>
          <option value="Pass">Pass</option>
          <option value="Fail">Fail</option>
          <option value="CPRI">CPRI</option>
          <option value="Remanufacture">Remanufacture</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Tester Name *</label>
        <input type="text" class="form-control shadow-none" placeholder="Enter your name" required>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Test Date *</label>
        <input type="date" class="form-control shadow-none" required value="2025-07-22">
      </div>

      <div class="col-12">
        <label class="form-label mb-1">Test Criteria *</label>
        <textarea class="form-control shadow-none" rows="3" required placeholder="Describe the testing criteria, standards used, and testing conditions..."></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Testing Conditions</label>
        <textarea class="form-control shadow-none" rows="2" placeholder="Environmental conditions during testing..."></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Equipment Used</label>
        <textarea class="form-control shadow-none" rows="2" placeholder="Testing equipment and instruments used..."></textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Temperature (°C)</label>
        <input type="number" class="form-control shadow-none" placeholder="Testing temperature">
      </div>

      <div class="col-md-6">
        <label class="form-label mb-1">Humidity (%)</label>
        <input type="number" class="form-control shadow-none" placeholder="Testing humidity">
      </div>

      <div class="col-12">
        <label class="form-label mb-1">Expected Output</label>
        <textarea class="form-control shadow-none" rows="3" placeholder="Describe the expected test results and acceptance criteria..."></textarea>
      </div>

      <div class="col-12">
        <label class="form-label mb-1">Actual Output</label>
        <textarea class="form-control shadow-none" rows="3" placeholder="Describe the actual test results observed and measurements taken..."></textarea>
      </div>

      <div class="col-12">
        <label class="form-label mb-1">Remarks</label>
        <textarea class="form-control shadow-none" rows="3" placeholder="Additional remarks about the test, observations, and any issues encountered..."></textarea>
      </div>

      <div class="col-12">
        <label class="form-label mb-1">Suggestions</label>
        <textarea class="form-control shadow-none" rows="3" placeholder="Suggestions for improvement, corrective actions, or next steps for failed tests..."></textarea>
      </div>
    </div>

 <div class="d-flex justify-content-end  mt-4 w-100">
      <button type="submit" >Add Test</button>
    </div>
  </form>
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

