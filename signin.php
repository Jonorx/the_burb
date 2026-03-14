<?php

require_once 'classes/Community.php';

session_start();

$comm = new Community;

$comms = $comm->fetch_communities();


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Burb - Sign In</title>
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
        color: #1641ac;
        text-decoration: none;
      }
      .signin-card {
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
    </style>
  </head>
  <body>
    <div class="container-fluid">
      <div class="row justify-content-center align-items-center min-vh-100 p-3">
        
        <!-- Left Column: Form -->
        <div class="col-12 col-md-8 col-lg-5 mb-4 mb-lg-0">
          <div class="signin-card p-4">
            <h2 class="text-center mb-4">Burb</h2>
            <h1 class="text-light text-center">Sign in to your account</h1>
            <p class="text-center mt-2 text-muted">
              Enter your credentials to continue
            </p>

            <?php require_once "partials/alert.php"; ?>

            <form action="process/process_signin.php" method="post">
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" required />
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required />
              </div>

              <div class="mb-3">
                <label for="community" class="form-label">Community</label>
                <select name="communities" id="communities" class="form-select">
                  <?php foreach ($comms as $c) : ?>
                    <option value="<?php echo $c['community_id'] ?>"><?php echo $c['community_name'] ?></option>
                  <?php endforeach ?>
                </select>
              </div>

              <button class="col-12 btn btn-light text-dark mb-3 rounded-pill" type="submit" name="btn">
                Sign in
              </button>

              <p class="text-center text-light">
                <a href="forgot.php" class="text-light">I forgot my password</a>
              </p>
              <p class="text-center text-light">
                Don't have an account? <a href="signup.php">Create one</a>
              </p>
            </form>
          </div>
        </div>

        <!-- Right Column: Image -->
        <div class="col-12 col-md-8 col-lg-5 text-center">
          <img src="assets/images/landscapes/evan-wise-WXjYsdM0_mU-unsplash.jpg"
               class="img-fluid rounded shadow d-none d-lg-block"
               alt="Sign in illustration" />
        </div>
      </div>
    </div>

    <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>
  </body>
</html>
