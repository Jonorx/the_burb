<?php

session_start();

require_once 'classes/Member.php';


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Burb - Reset password</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css" />
    <style>
      body {
        font-family: "Gelion", sans-serif;
        background: linear-gradient(180deg,#020817 0%, #071033 100%);
        color: #f8fafc;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
      }
      .card {
        background: rgba(16,25,41,0.85);
        border: 1px solid rgba(255,255,255,0.04);
      }
      .form-control {
        background-color: #0b1624;
        color: #e6eef8;
        border: 1px solid rgba(255,255,255,0.06);
      }
      .form-control:focus { box-shadow: none; border-color: #2b7cff; }
      .small-muted { color: #9fb3d6; }
      .pw-note { font-size: 0.9rem; color: #9fb3d6; }
      .text-danger { font-weight: 600; }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card shadow-sm p-4">
            <h3 class="mb-2 text-center text-light">Forgot Password</h3>
          

            <form id="resetForm" method="post" action="process/process_forgot.php" novalidate>
              <?php require_once "partials/alert.php" ?>
              <div class="mb-3">
                <label for="username" class="form-label text-light">Username</label>
                <input
                  id="username"
                  name="username"
                  type="text"
                  class="form-control"
                  placeholder="Enter your username"
                  required
                />
                <p id="feedbackusername" class="my-2"></p>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label text-light">New Password</label>
                <div class="input-group">
                  <input
                    id="password"
                    name="password"
                    type="password"
                    class="form-control"
                    placeholder="New password"
                    minlength="8"
                    required
                  />
                  <button class="btn btn-outline-secondary" type="button" id="togglePw1" title="Show / hide password">
                    <i class="fas fa-eye"></i>
                  </button>
                </div>
                
              </div>

              <div class="mb-3">
                <label for="confirm_password" class="form-label text-light">Confirm Password</label>
                <div class="input-group">
                  <input
                    id="confirm_password"
                    name="confirm_password"
                    type="password"
                    class="form-control"
                    placeholder="Repeat new password"
                    minlength="8"
                    required
                  />
                  <button class="btn btn-outline-secondary" type="button" id="togglePw2" title="Show / hide password">
                    <i class="fas fa-eye"></i>
                  </button>
                </div>
                <div id="pwMismatch" class="form-text text-danger d-none">Passwords do not match.</div>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg" name="btn">Reset password</button>
              </div>

              <div class="text-center mt-3">
                <a href="signin.php" class="small-muted">Back to sign in</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

     <script src="assets/jquery.js"></script>
     <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>

    <script>
      $(document).ready(
         $('#username').change(function(){
          let username = $(this).val();
          let data2give = "username=" + username;

          $.get("check_username_existence.php",data2give, function(data){$('#feedbackusername').html(data)})

          })
        
      )

      
  // Reusable toggle function
  function togglePassword(inputId, iconBtn) {
    const input = document.getElementById(inputId);
    const icon = iconBtn.querySelector("i");

    if (input.type === "password") {
      input.type = "text";
      icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
      input.type = "password";
      icon.classList.replace("fa-eye-slash", "fa-eye");
    }
  }

  // Toggle buttons
  document.getElementById("togglePw1").addEventListener("click", function () {
    togglePassword("password", this);
  });

  document.getElementById("togglePw2").addEventListener("click", function () {
    togglePassword("confirm_password", this);
  });

  // Password match validation
  const pw = document.getElementById("password");
  const cpw = document.getElementById("confirm_password");
  const mismatchMsg = document.getElementById("pwMismatch");

  function checkMatch() {
    if (pw.value !== "" && cpw.value !== "") {
      if (pw.value !== cpw.value) {
        mismatchMsg.classList.remove("d-none");
      } else {
        mismatchMsg.classList.add("d-none");
      }
    } else {
      mismatchMsg.classList.add("d-none");
    }
  }

  pw.addEventListener("input", checkMatch);
  cpw.addEventListener("input", checkMatch);


     
    </script>
  </body>
</html>
