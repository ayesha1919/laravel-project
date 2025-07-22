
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


       <!-- This is Add Product -->
     <main class="main-section">
      <div class="addproduct main-container ">
           <div class="product-top mt-lg-4 mt-2">
      <div class="product-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package h-5 w-5 mr-3"><path d="m7.5 4.27 9 5.15"></path><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path><path d="m3.3 7 8.7 5 8.7-5"></path><path d="M12 22V12"></path></svg>
      </div>
      <div class="product-info">
        <h2>Product Management</h2>
      <p>Manage electrical products and their specifications</p>
      </div>
    </div>
    <!-- Add Product -->
<div class="product-form p-lg-4 p-2">
  <form>
    <div class="row g-lg-3 g-2">
      <!-- Product Code -->
      <div class="col-md-6">
        <label class="form-label mb-1  ">Product Code *</label>
        <input type="text" placeholder="Enter your product code" class="form-control shadow-none border-" required>
      </div>

      <!-- Product Name -->
      <div class="col-md-6">
        <label class="form-label mb-1 ">Product Name *</label>
        <input type="text"  placeholder="Enter your product name"  class="form-control shadow-none border-none" required>
      </div>

      <!-- Product Type -->
      <div class="col-md-6">
        <label class="form-label mb-1 ">Product Type *</label>
        <select class="form-select" required>
          <option value="Switch Gear">Switch Gear</option>
          <option value="Fuses">Fuses</option>
          <option value="Capacitors" selected>Capacitors</option>
          <option value="Resistors">Resistors</option>
          <option value="Transformers">Transformers</option>
          <option value="Circuit Breakers">Circuit Breakers</option>
        </select>
      </div>

      <!-- Revision -->
      <div class="col-md-6">
        <label class="form-label mb-1 ">Revision *</label>
        <input type="text"  placeholder="Enter your revision name"  class="form-control shadow-none " required>
      </div>

      <!-- Manufacturing Number -->
      <div class="col-md-6">
        <label class="form-label mb-1 ">Manufacturing Number *</label>
        <input type="text"  placeholder="Enter your manufacturing number"  class="form-control shadow-none border-none" required>
      </div>

      <!-- Status -->
      <div class="col-md-6">
        <label class="form-label mb-1">Status</label>
        <select class="form-select shadow-none">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </div>
    </div>

    <!-- Buttons -->
    <div class="d-flex justify-content-end  mt-4 w-100">
      <button type="submit" >Add Product</button>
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
