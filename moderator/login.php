<?php
session_start();

require_once "classes/Moderator.php";


$comm = new Moderator;

$comms = $comm->fetch_communities(); 

?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Moderator Login</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="assets/fontawesome/css/all.min.css" />

  <style>
    body {
      font-family: "Showcase Sans Mini", sans-serif;
      background: linear-gradient(135deg, #020817 0%, #0f172a 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    h1 {
      font-weight: 700;
      color: #f8fafc;
    }
    h2, label {
      color: #f8fafc;
    }
    a {
      color: #f8fafc;
    }
    input {
      background-color: #101929;
      border: 1px solid #334155;
      color: #f8fafc;
    }
    input:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 0.2rem rgba(99,102,241,0.25);
    }
    form {
      border: 1px solid #94a3b8;
      border-radius: 15px;
      background-color: #0f172a;
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
    }
    a[href="index.php"], a[href="index.php"]:active {
      color: #1641ac;
      text-decoration: none;
    }
    .btn-login {
      border-radius: 25px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-login:hover {
      background-color: #6366f1 !important;
      color: #fff !important;
    }
    .login-icon {
      font-size: 3rem;
      color: #6366f1;
    }
    .forgot-link {
      color: #9ca3af;
      font-size: 0.9rem;
      transition: color 0.3s;
    }
    .forgot-link:hover {
      color: #6366f1;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="text-center mb-4">
          <i class="fa-solid fa-user-shield login-icon mb-3"></i>
          <h1>Mod<span style="border-bottom:4px double white;">erator Logi</span>n</h1>
        </div>

        <?php require_once "partials/alert.php" ?>

        <form action="process/process_moderator_login.php" class="p-4 mt-4" method="post" id="moderator-login-form">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" style="background-color: #101929; color: #f8fafc;" />
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" style="background-color: #101929; color: #f8fafc;" />
          </div>
          <div class="mb-3">
            <label for="communities" class="form-label">Select community</label>
            <select class="form-select mb-3" name="communities" id="communities">
            <?php foreach ($comms as $c){ ?>
                <option value="<?php echo $c['community_id'] ?>"><?php echo $c['community_name'] ?></option>
              <?php } ?>
            </select>
          </div>

            
          
            <button class="col-12 btn btn-light text-dark btn-login" type="submit" name="btn">
              Log in
            </button>
          
          
          <div class="text-center mt-3">
            <a href="forgot_password.php" class="forgot-link"><i class="fa-solid fa-key me-2"></i>Forgot Password?</a>
          </div>
          
        </form>
      </div>
    </div>
  </div>

  <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>
</body>
</html>
