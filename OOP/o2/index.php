<?php
declare(strict_types = 1);
include 'includes/autholoader.inc.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
      <!-- Link to Bootstrap 5 CSS -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
      <div class="container mt-5">
            <div class="row justify-content-center">
                  <div class="col-md-6">
                        <div class="card">
                              <div class="card-header text-center">
                                    <h3>My Own Calculator</h3>
                              </div>
                              <div class="card-body">
                                    <form action="includes/calc.inc.php" method="post">
                                          <div class="mb-3">
                                                <label for="num1" class="form-label">First Number</label>
                                                <input type="number" class="form-control" id="num1" name="num1" placeholder="Enter first number" required>
                                          </div>
                                          <div class="mb-3">
                                                <label for="oper" class="form-label">Operation</label>
                                                <select class="form-select" id="oper" name="oper" required>
                                                      <option value="add">Addition</option>
                                                      <option value="sub">Subtraction</option>
                                                      <option value="div">Division</option>
                                                      <option value="mul">Multiplication</option>
                                                </select>
                                          </div>
                                          <div class="mb-3">
                                                <label for="num2" class="form-label">Second Number</label>
                                                <input type="number" class="form-control" id="num2" name="num2" placeholder="Enter second number" required>
                                          </div>
                                          <button type="submit" class="btn btn-primary w-100" name="submit">Calculate</button>
                                    </form>
                              </div>
                        </div>
                  </div>
            </div>
      </div>

      <!-- Bootstrap 5 JS and Popper.js -->
      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
