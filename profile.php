<?php

session_start();


require_once 'classes/Member.php';
require_once 'classes/Community.php';
require_once 'user_guard.php';
require_once 'community_guard.php';

$m = new Member;
$member = $m->getMemberFullProfile($_SESSION['user_online']);

$member_name_broken = explode(' ', $member['member_fullname']);

$userId = $_SESSION['user_online'];

$comm = new Community;

$userCommunities = $comm->getUserCommunities($userId);



?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@100..900&display=swap"
      rel="stylesheet"
    />
    <title>Burb - Profile Page</title>
    <style>
      body {
        font-family: "Showcase Sans Mini", sans-serif;
        background-color: #020817;
        color: #f5f6fa;
        margin: 0;
        padding: 0;
      }

      .sidebar p,
      .sidebar span {
        font-size: 15px;
      }
      .sidebar p i {
        font-size: 15px;
      }
      .sidebar i {
        font-size: 15px;
      }
      a {
        text-decoration: none;
        color: #f8fafc;
      }
      .mynavb * {
        background-color: #020817;
        color: #f8fafc;
      }
      button:hover{
        color: #020817;
       
      }
      .smiley:hover {
        color: #ffe603ff;
      
      }

      

    .sidebar {
      flex: 1;
      max-width: 100%;
    }

    .main-content {
      flex: 3;
    }


@media (max-width: 992px) {
  .container {
    flex-direction: column;
    padding: 15px;
  }

  .sidebar {
    max-width: 100%;
    margin-bottom: 20px;
  }

  .main-content {
    width: 100%;
  }

  .profile-card {
    display: flex;
    flex-direction: column;
    align-items: center;
  }
}


@media (max-width: 600px) {
  body {
    font-size: 14px;
  }

  .container {
    padding: 10px;
  }

  .sidebar,
  .main-content {
    width: 100%;
    margin: 0;
  }

  .profile-card {
    text-align: center;
  }

  .profile-card img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
  }

  .nav-links {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  button,
  input {
    width: 100%;
    font-size: 14px;
  }
}


@media (max-width: 400px) {
  h1, h2, h3 {
    font-size: 1.2em;
  }

  .profile-card img {
    width: 60px;
    height: 60px;
  }

  .nav-links {
    gap: 5px;
  }
}


.probtn {
  border-radius: 50px;
  min-width: 120px;   
}


@media (max-width: 992px) {
  .probtn {
    font-size: 16px;       
    padding: 10px 20px;    
    min-width: 150px;      
    display: inline-block; 
  }
}


@media (max-width: 600px) {
  .probtn {
    font-size: 14px;
    padding: 8px 15px;
    width: 100%;          
    margin: 10px 0;        
    text-align: center;
  }
}


@media (max-width: 400px) {
  .probtn {
    font-size: 13px;
    padding: 6px 12px;
    width: 100%;
  }
}



.searchbox input {
  width: 100%;
  min-width: 200px;
}

@media (max-width: 992px) {
  .navbar-brand {
    font-size: 24px; 
  }

  .searchbox {
    width: 70% !important; 
    margin: 10px auto;
  }

  .navbar-nav {
    flex-direction: row;
    align-items: center;
  }

  .navbar-nav .nav-link {
    font-size: 16px;
  }

  .navbar-nav img {
    height: 5vh;
    width: 5vh;
  }
}

/* Mobile screens */
@media (max-width: 600px) {
  .navbar-brand {
    font-size: 20px;
    text-align: center;
    width: 100%;
  }

  .searchbox {
    width: 100% !important;
    margin: 10px 0;
  }

  .navbar-collapse {
    flex-direction: column;
    align-items: center;
  }

  .navbar-nav {
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
  }

  .navbar-nav .nav-link {
    font-size: 14px;
    text-align: center;
  }

  .navbar-nav img {
    height: 40px;
    width: 40px;
  }
}

/* Extra small screens */
@media (max-width: 400px) {
  .navbar-brand {
    font-size: 18px;
  }

  .searchbox {
    width: 100% !important;
  }

  .navbar-nav .nav-link {
    font-size: 13px;
  }

  .navbar-nav img {
    height: 35px;
    width: 35px;
  }
}

/* Base styles (desktop) */
.profile-pic {
  height: 20vh;
  width: 20vh;
  margin-top: -50px;
  border: 4px solid black;
}

.profile-info span {
  display: block;
}

/* Tablet screens */
@media (max-width: 992px) {
  .profile-pic {
    height: 15vh;
    width: 15vh;
    margin-top: -30px;
  }

  .profile-info span {
    font-size: 20px;
  }
}


@media (max-width: 600px) {
  .profile-pic {
    height: 100px;
    width: 100px;
    margin-top: -20px;
    margin-left: auto;
    margin-right: auto;
    display: block;
  }

  .profile-info {
    text-align: center;
    margin-top: 10px;
  }

  .profile-info span {
    font-size: 16px;
  }
}

@media (max-width: 400px) {
  .profile-pic {
    height: 80px;
    width: 80px;
    margin-top: -10px;
  }

  .profile-info span {
    font-size: 14px;
  }
}


.responsive-bg {
  width: 100%;
  height: auto;          
  max-height: 40vh;      
  object-fit: cover;     
}

.profile-pic {
  width: 120px;          
  height: 120px;         
  object-fit: cover;     
  border: 4px solid black;
  margin-top: -50px;
}

@media (max-width: 768px) {
  .profile-pic {
    width: 80px;         
    height: 80px;
    margin-top: -30px;
  }
}

@media (max-width: 480px) {
  .profile-pic {
    width: 60px;        
    height: 60px;
    margin-top: -20px;
  }
}

.member-name {
  font-weight: bold;
  font-size: 2rem;         
  display: block;          
}

.member-role {
  color: rgba(241, 236, 236, 0.882);
  font-size: 1rem;          
  display: block;
}

@media (max-width: 768px) {
  .member-name {
    font-size: 1.5rem;
  }
  .member-role {
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  .member-name {
    font-size: 1.2rem;
  }
  .member-role {
    font-size: 0.8rem;
  }
}

.avatar-img {
  width: 40px;        
  height: 40px;
  object-fit: cover;  
  border: 2px solid #000;
}

@media (max-width: 768px) {
  .avatar-img {
    width: 32px;
    height: 32px;
  }
}

@media (max-width: 480px) {
  .avatar-img {
    width: 28px;
    height: 28px;
  }
}

.sidebar .infosec {
  background: #1c1c1c;          
  border: 1px solid #333;      
}

.section-title {
  font-family: 'Poppins', sans-serif;
  font-weight: 600;
  letter-spacing: 1px;
  border-bottom: 1px solid #444;
  padding-bottom: 0.5rem;
}

.custom-btn {
  border-radius: 50px;
  font-weight: 500;
  transition: all 0.3s ease;
}

.custom-btn:hover {       
  color: #000;                  
  transform: translateY(-2px);  
}




    </style>
  </head>
  <body>
    <div class="container-fluid">
      <div class="row justify-content-around">
       <div class="col-12 mynavb mb-3">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      
      
      <a class="navbar-brand fs-3" href="index.php">Burb</a>

      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      
      <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex align-items-center">
          
          
          <li class="nav-item ms-3 me-2">
            <a class="nav-link fs-5">
              <?php echo $member['member_fullname'] ?>
            </a>
          </li>

          
          <li class="nav-item">
            <?php if(empty($member['member_avatar_url'])){ ?>
              <img src="assets/images/portraits/blank-profile-picture-973460_960_720.webp" 
                   alt="dp" 
                   class="rounded-circle avatar-img">
            <?php }else{ ?>
              <img src="uploads/dp/<?php echo $member['member_avatar_url'] ?>" 
                   alt="dp" 
                   class="rounded-circle avatar-img">
            <?php } ?>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</div>


        <div class="col-md-12 p-3">
          <div class="col mx-3">
           
            <div class="row">
              <?php if(empty($member['member_profilebg_url'])){ ?>
    <img src="assets/images/landscapes/louise-pilgaard-s45T-qd6n10-unsplash.jpg" 
         alt="dp"  
         class="img-fluid rounded responsive-bg">
<?php }else{ ?>
    <img src="uploads/bg/<?php echo $member['member_profilebg_url'] ?>" 
         alt="bgimg" 
         class="img-fluid rounded responsive-bg">
<?php } ?>

            </div>
            <div class="row">
              
              <div class="row align-items-center mt-3">
  <div class="col-auto pe-0">
          <?php if(empty($member['member_avatar_url'])){ ?>
    <img src="assets/images/portraits/blank-profile-picture-973460_960_720.webp" 
         alt="dp" 
         class="profile-pic img-fluid rounded-circle">
<?php }else{ ?>
    <img src="uploads/dp/<?php echo $member['member_avatar_url'] ?>" 
         alt="dp" 
         class="profile-pic img-fluid rounded-circle">
<?php } ?>
      </div>

  <div class="col-auto ps-2">
    <div class="d-flex flex-column">
      <span class="member-name"><?php echo $member['member_fullname'] ?></span>
      <span class="member-role"><?php echo $member['membership_role'] ?></span>
    </div>
  </div>
</div>

            </div>
              
              <div class="col-12 mb-5">
                
                <button
                  class="btn btn-dark btn-outline-light me-3 btn-lg col-1 probtn"
                  style="border-radius: 50px" data-bs-toggle="modal" data-bs-target="#aboutMeModal"
                >
                  About Me
              </button>
                
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-md-8 col-lg-6 mx-auto mb-5 sidebar">
  <div class="infosec card bg-dark text-light shadow-lg rounded-4 p-4">

    <?php require_once "partials/alert.php" ?>

    <h4 class="mb-4 section-title">Basic Info</h4>

    <a class="btn btn-outline-light w-100 mb-3 custom-btn" 
       data-bs-toggle="modal" 
       data-bs-target="#myCommunitiesModal">
      <i class="fa-solid fa-users me-2"></i> My Communities
    </a>

    <a class="btn btn-outline-light w-100 mb-3 custom-btn" 
       data-bs-toggle="modal" 
       data-bs-target="#aboutMeModal">
      <i class="fa-solid fa-pencil me-2"></i> Edit Details
    </a>

    <a class="btn btn-outline-light w-100 custom-btn" 
       data-bs-toggle="modal" 
       data-bs-target="#changePasswordModal">
      <i class="fa-solid fa-lock me-2"></i> Change Password
    </a>

  </div>
</div>



        
        
        
      </div>
    </div>


   
  


<!-- Modal -->
<div class="modal fade" id="myCommunitiesModal" tabindex="-1" aria-labelledby="myCommunitiesLabel" aria-hidden="true" data-bs-theme="dark">
  <div class="modal-dialog modal-lg"> 
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="myCommunitiesLabel">My Communities</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <?php if (!empty($userCommunities)) { ?>
          <ul class="list-group">
            <?php foreach ($userCommunities as $community) { ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <h5 class="mb-1">
                    <?php echo htmlspecialchars($community['community_name']); ?>
                  </h5>
                  <small class="text-muted d-block">
                    <?php echo isset($community['community_description']) ? htmlspecialchars($community['community_description']) : "No description" ?>
                  </small>
                  <small class="fw-bold d-block">
                    Status: 
                    <?php if ($community['membership_status'] === 'active') { ?>
                      <span class="text-success">Active</span>
                    <?php } else { ?>
                      <span class="text-danger">Suspended</span>
                    <?php } ?>
                  </small>
                  <small class="fw-bold">
                    Role: 
                    <?php if ($community['membership_role'] === 'moderator') { ?>
                      <span class="text-warning">Moderator</span>
                    <?php } else { ?>
                      <span class="text-info">Member</span>
                    <?php } ?>
                  </small>
                </div>
                <div class="text-end">
                  <span class="badge bg-primary rounded-pill">
                    <?php echo (int)$community['member_count']; ?> <?php echo ($community['member_count'] > 1) ? "members" : "member" ?>
                  </span>
                  <form action="process/process_setCommunity.php" method="POST" class="d-inline">
                    <input type="hidden" name="community_id" value="<?php echo $community['community_id']; ?>">
                    <button type="submit" class="btn btn-sm btn-outline-light ms-2"
                            <?php if ($community['membership_status'] !== 'active') echo 'disabled'; ?>>
                      Enter
                    </button>
                  </form>

                </div>
              </li>
            <?php } ?>
          </ul>
        <?php } else { ?>
          <p class="text-light">You are not part of any communities yet.</p>
        <?php } ?>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<!-- About Me Modal -->
<div class="modal fade" id="aboutMeModal" tabindex="-1" aria-labelledby="aboutMeModalLabel" aria-hidden="true" data-bs-theme="dark">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-4">
      
      <!-- Header -->
      <div class="modal-header bg-dark text-white border-0">
        <h2 class="modal-title w-100 text-center fw-bold" id="aboutMeModalLabel">
          <span style="border-bottom:4px double #0d6efd">About Me</span>
        </h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body px-4 py-5">
        <form action="process/process_update_profile.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
          
          <!-- Fullname -->
          <div class="form-floating mb-4">
            <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Fullname" value="<?php echo $member['member_fullname'] ?>" required>
            <label for="fullname">Fullname</label>
          </div>
          
          <!-- Bio -->
          <div class="form-floating mb-4">
            <textarea class="form-control" id="bio" name="bio" placeholder="Write something about yourself" style="height: 120px"><?php echo $member['member_bio'] ?></textarea>
            <label for="bio">Bio</label>
          </div>
          
          <!-- Gender -->
          <div class="form-floating mb-4">
            <select name="gender" id="gender" class="form-select">
              <option value="male" <?php if($member['member_gender']=="male") echo "selected"; ?>>Male</option>
              <option value="female" <?php if($member['member_gender']=="female") echo "selected"; ?>>Female</option>
            </select>
            <label for="gender">Gender</label>
          </div>
          
          <!-- Date of Birth -->
          <div class="form-floating mb-4">
            <input type="date" class="form-control" id="dob" name="dob" value="<?php echo $member['member_dob'] ?>">
            <label for="dob">Date of Birth</label>
          </div>
          
          <!-- Profile Picture -->
          <div class="mb-4">
            <label for="cover" class="form-label fw-semibold">Profile Picture</label>
            <input type="file" class="form-control" id="cover" name="cover">
          </div>
          
          <!-- Background Picture -->
          <div class="mb-4">
            <label for="bgcover" class="form-label fw-semibold">Background Profile Picture</label>
            <input type="file" class="form-control" id="bgcover" name="bgcover">
          </div>
          
          <!-- Submit -->
          <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" name="updprofilebtn">
            Update Profile
          </button>
        </form>
      </div>
      
      <!-- Footer -->
      <div class="modal-footer border-0 justify-content-center">
        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">
          Back to Profile 🏃‍♀️
        </button>
      </div>
    </div>
  </div>
</div>


<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true" data-bs-theme="dark">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-4">

      <!-- Header -->
      <div class="modal-header border-0 pb-0">
        <h2 class="modal-title w-100 text-center fw-bold">
          Change <span class="text-primary">Password</span>
        </h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body px-4">

        <?php require_once "partials/alert.php" ?>

        <form action="process/process_changepassword.php" method="post" id="changePasswordForm">

          <!-- Current Password -->
          <div class="mb-4">
            <label class="form-label fw-semibold">Current Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="current_password" name="current_password" required>
              <button class="btn btn-outline-secondary toggle-btn" type="button" data-target="current_password">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <small id="pwIncorrect" class="text-danger d-none">Current password is incorrect.</small>

          </div>

          <!-- New Password -->
          <div class="mb-4">
            <label class="form-label fw-semibold">New Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="new_password" name="new_password" required>
              <button class="btn btn-outline-secondary toggle-btn" type="button" data-target="new_password">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label class="form-label fw-semibold">Confirm New Password</label>
            <div class="input-group">
              <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
              <button class="btn btn-outline-secondary toggle-btn" type="button" data-target="confirm_password">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <small id="pwMismatch" class="text-danger d-none">Passwords do not match.</small>
          </div>

          <!-- Submit -->
          <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mt-3" name="btn">
            Update Password
          </button>

        </form>

      </div>

      <!-- Footer -->
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-outline-light w-100" data-bs-dismiss="modal">
          Back to Profile
        </button>
      </div>

    </div>
  </div>
</div>




    <script src="assets/jquery.js"></script>             
    <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>

      <script>
        $(document).ready(function(){

         

           $('#current_password').on('input', function () {
    let password = $(this).val();

    $.get("check_password_correctness.php", { password: password }, function (data) {
    $('#pwIncorrect').removeClass('d-none').html(data);

    if (data.includes("Correct")) {
        $('#current_password').removeClass('is-invalid').addClass('is-valid');
    } else {
        $('#current_password').removeClass('is-valid').addClass('is-invalid');
    }
});

});


                  
          
        }) 

  
  // Toggle password visibility
  document.querySelectorAll(".toggle-btn").forEach(btn => {
    btn.addEventListener("click", function () {
      const input = document.getElementById(this.dataset.target);
      const icon = this.querySelector("i");

      if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
      } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
      }
    });
  });

  // Password match validation
  const newPw = document.getElementById("new_password");
  const confirmPw = document.getElementById("confirm_password");
  const mismatch = document.getElementById("pwMismatch");

  function checkMatch() {
    if (newPw.value && confirmPw.value && newPw.value !== confirmPw.value) {
      mismatch.classList.remove("d-none");
    } else {
      mismatch.classList.add("d-none");
    }
  }

  newPw.addEventListener("input", checkMatch);
  confirmPw.addEventListener("input", checkMatch);






        
      </script>

  </body>
</html>
