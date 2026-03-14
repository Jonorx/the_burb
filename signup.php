<?php

session_start();

require_once 'classes/Community.php';



$comm = new Community;

$comms = $comm->fetch_communities();


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Burb - Sign Up</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css" />
    <style>
      body {
        font-family: "Showcase Sans Mini", sans-serif;
        background-color: #020817;
        color: #f8fafc;
      }
      h2 {
        color: #b6b6b6ff;
      }
      a {
        color: #f8fafc;
      }
      a[href="index.php"], a[href="index.php"]:active {
        color: #020817;
        text-decoration: none;
      }
      .signup-card {
        background-color: #111827;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.4);
      }
      .form-control, .form-select {
        background-color: #020817;
        color: #f8fafc;
        border: 1px solid #374151;
      }
      .form-control:focus, .form-select:focus {
        background-color: #111827;
        color: #f8fafc;
        border-color: #025ef3;
        box-shadow: none;
      }
       
  #dobInput {
    background-color: #020817;   
    color: #f1f1f1;              
  }


  #dobInput::-webkit-calendar-picker-indicator {
    filter: invert(1);           
    cursor: pointer;
  }

  #dobInput::-moz-focus-inner {
    border: 0;
  }
 
  #communities {
    background-color: #020817;   
    color: #f1f1f1;              
  }


  #communities::-webkit-calendar-picker-indicator {
    filter: invert(1);           
    cursor: pointer;
  }

  #communities::-moz-focus-inner {
    border: 0;
  }
    </style>
  </head>
  <body>
    <div class="container-fluid">
      <div class="row justify-content-center align-items-center min-vh-100 p-3">
        
        <!-- Left Column: Form -->
        <div class="col-12 col-md-8 col-lg-5 mb-4 mb-lg-0">
          <div class="signup-card p-4">
            <h2 class="text-center mb-4">Burb</h2>
            <h1 class="text-light text-center">Create an account</h1>
            <p class="text-center mt-2">
              To continue, fill out your personal info
            </p>

            <?php require_once "partials/alert.php"; ?>

            <form action="process/process_signup.php" method="post">
              <div class="mb-3">
                <label for="fullname" class="form-label">Full Name *</label>
                <input type="text" name="fullname" id="fullname" class="form-control" required />
              </div>

              <div class="mb-3">
                <label for="username" class="form-label">Username *</label>
                <input type="text" name="username" id="username" class="form-control" required />
                <p id="feedbackusername" class="my-2"></p>
              </div>

              <div class="mb-3">
                <label for="communities" class="form-label">Select community *</label>
                <select name="communities" id="communities" class="form-select text-light">
                  <?php foreach ($comms as $c){ ?>
                    <option value="<?php echo $c['community_id'] ?>"><?php echo $c['community_name'] ?></option>
                  <?php } ?>
                </select>
              </div>

              <div class="mb-3">
                <label for="dobInput" class="form-label">Date of birth *</label>
                <input type="date" name="dob" id="dobInput" class="form-control text-light" />
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email *</label>
                <input type="email" name="email" id="email" class="form-control" required />
                <p id="feedbackemail" class="my-2"></p>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password *</label>
                <input type="password" name="password" id="password" class="form-control" required />
              </div>

              <div class="mb-3">
                <label for="cpassword" class="form-label">Confirm Password *</label>
                <input type="password" name="password_confirmation" id="cpassword" class="form-control" required />
              </div>

              <div class="mb-3">
                <label class="form-label">Gender</label><br>
                <div class="form-check form-check-inline">
                  <input type="radio" name="gender" id="male" value="m" class="form-check-input">
                  <label for="male" class="form-check-label">Male</label>
                </div>
                <div class="form-check form-check-inline">
                  <input type="radio" name="gender" id="female" value="f" class="form-check-input">
                  <label for="female" class="form-check-label">Female</label>
                </div>
              </div>

              <div class="mb-3">
                <p id="tnc" class="small text-light">
                  By signing up, you agree to our 
                  <a href="legal/docs.php">Terms</a>, 
                  <a href="legal/docs.php">Privacy Policy</a> and 
                  <a href="legal/docs.php">Cookies Policy</a>.
                </p>
              </div>

              <button class="col-12 btn btn-light text-dark mb-3 rounded-pill" type="submit" name="btn">
                Create account
              </button>

              <p class="text-center text-light">
                Already have an account? <a href="signin.php">Sign in</a>
              </p>
            </form>
          </div>
        </div>

        <!-- Right Column: Image -->
        <div class="col-12 col-md-8 col-lg-5 text-center">
          <img src="assets/images/landscapes/evan-wise-WXjYsdM0_mU-unsplash.jpg"
               class="img-fluid rounded shadow d-none d-lg-block"
               alt="Signup illustration" />
        </div>
      </div>
    </div>
     
    <script src="assets/jquery.js"></script>
    <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>
    
    <script>
      $(document).ready(function(){
        $('#email').change(function(){
          let email = $(this).val();
          $.get("check_email.php",{email: email}, function(data){
            $('#feedbackemail').html(data)
          })
        }) 
        $('#username').change(function(){
          let username = $(this).val();
          $.get("check_username_availability.php",{username: username}, function(data){
            $('#feedbackusername').html(data)
          })
        }) 

       
      $(document).on("click", "#checkBtn", function(e) {
          e.preventDefault();
          let dob = $("#dobInput").val();

          $.ajax({
              url: "process/check_under_aged.php",
              type: "POST",
              data: { dob: dob },
              dataType: "json",
              success: function(response) {
                  if (response.status === "success") {
                      $("#feedbackage").html(
                          `<p class="${response.age < 18 ? 'text-danger' : 'text-success'}">${response.message}</p>`
                      );
                  } else {
                      $("#feedbackage").html(`<p class="text-warning">${response.message}</p>`);
                  }
              },
              error: function(xhr) {
                  console.error("AJAX Error:", xhr.responseText);
              }
          });
        });




      })
    </script>
  </body>
</html>
