
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="/bootstrap-5.1.3-dist/css/bootstrap.min.css" />
    <script src="jquery-3.7.1.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
  <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="text-center mb-4">Contact Form</h2>
            <form  action="mail.php" method="POST">
                <!-- Full Name -->
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input   id="mail-name" type="text" class="form-control" name="name" placeholder="Enter full name">
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input   id="mail-email" type="email" class="form-control" name="email" placeholder="Enter email">
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select  id="mail-gender" class="form-select" name="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>

                <!-- Message -->
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea id="mail-message" class="form-control" name="message" rows="4" placeholder="Enter your message"></textarea>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button id="mail-submit" type="submit" name="submit" class="btn btn-primary w-100">Send E-Mail</button>
                </div>
                <p class="form-message"></p>
            </form>
        </div>
    </div>
    <!-- Change to .js or add type="module" if using .mjs -->
    <script src="bootstrap-5.1.3-dist/js/bootstrap.bundle.min.js"></script>
    <script src="index.js"></script>
  </body>
</html>
