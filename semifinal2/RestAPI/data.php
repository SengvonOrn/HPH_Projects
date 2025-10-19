<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Responsive Sidebar</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <style>
      @media (max-width: 768px) {
        #sidebar {
          transform: translateX(-100%);
          transition: transform 0.3s ease;
        }
        #sidebar.show {
          transform: translateX(0);
        }
      }
    </style>
  </head>
  <body class="bg-gray-100">
    <div class="flex flex-col md:flex-row min-h-screen">
      <!-- Mobile Toggle Button -->
      <button
        class="md:hidden bg-gray-800 text-white p-3"
        onclick="document.getElementById('sidebar').classList.toggle('show')"
      >
        ☰ ម៉ឺនុយ
      </button>

      <!-- Sidebar -->
      <aside id="sidebar" class="w-64 bg-gray-800 text-white p-5 space-y-6 md:translate-x-0 fixed md:relative z-10">
        <h2 class="text-xl font-bold mb-4">ម៉ឺនុយ</h2>
        <nav class="flex flex-col gap-3">
          <a href="#" class="hover:bg-gray-700 p-2 rounded">ទំព័រដើម</a>
          <a href="#" class="hover:bg-gray-700 p-2 rounded">បញ្ជីអតិថិជន</a>
          <a href="#" class="hover:bg-gray-700 p-2 rounded">បង្កើតថ្មី</a>
        </nav>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 p-4 mt-4 md:mt-0">
        <form id="customerForm" method="post">
          <!-- Navbar -->
          <div class="bg-primary p-3 rounded text-white mb-4">
            <div class="container d-flex justify-content-between align-items-center">
              <h3 class="m-0">ខេត្តក្រុងកម្ពុជា</h3>
              <button
                type="button"
                class="btn btn-light"
                data-bs-toggle="modal"
                data-bs-target="#exampleModalCenter"
              >
                បង្កើតខេត្តក្រុង
              </button>
            </div>
          </div>

          <!-- Modal -->
          <div class="modal fade" id="exampleModalCenter" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">បង្កើតខេត្ត</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body mx-3">
                  <!-- Input Fields -->
                  <label>ឈ្មោះអតិថិជន</label>
                  <input type="text" name="name" class="form-control mt-2 mb-3" />

                  <select name="gender" class="form-select mb-3">
                    <option selected>សូមជ្រើសរើសភេទ</option>
                    <option value="male">ប្រុស</option>
                    <option value="female">ស្រី</option>
                  </select>

                  <label>លេខទូរសព្ទ</label>
                  <input name="phone" type="text" class="form-control mt-2 mb-3" placeholder="+855" />

                  <select name="province" class="form-select mb-3" id="province">
                    <option selected>សូមជ្រើសរើសខេត្ត</option>
                    <?php
                      require_once "./connect.php";
                      $sql = "SELECT * FROM province";
                      $result = mysqli_query($conn, $sql);
                      while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                      <option value="<?php echo $row["PROCODE"]; ?>">
                        <?php echo $row["PROVINCE_KH"]; ?>
                      </option>
                    <?php } ?>
                  </select>
                  <select name="district" class="form-select mb-3" id="district">
                    <option selected>សូមជ្រើសរើសស្រុក</option>
                  </select>
                  
                  <select name="commune" class="form-select mb-3" id="commune">
                    <option selected>សូមជ្រើសរើសឃំុ</option>
                  </select>

                  <select name="village" class="form-select mb-3" id="village">
                    <option selected>សូមជ្រើសរើសភូមិ</option>
                  </select>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">បិទ</button>
                  <button type="button" id="save" class="btn btn-primary">រក្សាទុក</button>
                </div>
              </div>
            </div>
          </div>
        </form>

        <!-- Table -->
        <div class="container mt-4">
          <table class="table table-striped table-bordered text-sm">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Province</th>
                <th>Capital</th>
                <th>Population</th>
                <th>Pronice</th>
                <th>District</th>
                <th>Communce</th>
                <th>Villages</th>
                <th>Edite</th>
              </tr>
            </thead>
            <tbody id="add-form"></tbody>
          </table>
        </div>
      </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="/bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery AJAX -->
    <script>
      $(document).ready(function () {
        $("#province").change(function () {
          var Pcode = $(this).val();
          $.post("fetch-data.php", { getPcode: Pcode }, function (data) {
            $("#district").html(data);
          });
        });

        $("#district").change(function () {
          var Dcode = $(this).val();
          $.post("fetch-data.php", { getDcode: Dcode }, function (data) {
            $("#commune").html(data);
          });
        });

        $("#commune").change(function () {
          var Vcode = $(this).val();
          $.post("fetch-data.php", { getVcode: Vcode }, function (data) {
            $("#village").html(data);
          });
        });

     // Save customer on form submission
          $("#save").click(function (e) {
              e.preventDefault();

              $.post("fetch-data.php", $("#customerForm").serialize() + "&action=saveCustomer", function () {
                  $("#customerForm")[0].reset();
                  $("#exampleModalCenter").modal("hide");
                  displayData();
              }).fail(function () {
                  alert("Save failed!");
              });
          });

          // Load customer list
          function displayData() {
              $.post("fetch-data.php", "getCustomer", function (data) {
              $("#add-form").html(data);
          });
          }
          displayData();

        //   $("#save").click(function (e) {
        //   e.preventDefault();
        //   $.post("fetch-data.php", $("#customerForm").serialize() + "&action=saveCustomer", function () {
        //     $("#customerForm")[0].reset();
        //     $("#exampleModalCenter").modal("hide");
        //     displayData();
        //   }).fail(function () {
        //     alert("Save failed!");
        //   });
        // });

        // function displayData() {
        //   $.post("fetch-data.php", "getCustomer", function (data) {
        //     $("#add-form").html(data);
        //   });
        // }
        // displayData();
      }); 
    </script>
  </body>
</html>
