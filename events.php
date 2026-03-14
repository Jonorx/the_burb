<?php 
session_start();



require_once 'classes/Post.php';
require_once 'classes/Member.php';
require_once 'classes/Event.php';
require_once 'classes/Community.php';
require_once 'user_guard.php';
require_once 'community_guard.php';

$m = new Member;
$member = $m->getMemberFullProfile($_SESSION['user_online']);

$member_name_broken = explode(' ', $member['member_fullname']);

$e = new Event;
$events = $e->getAllEvents($_SESSION['current_community']);



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Burb - Community Events</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      font-family: "Geist Mono", sans-serif;
      background-color: #020817;
      color: #f5f6fa;
    }

    .navbar {
      background-color: #020817;
      border-bottom: 1px solid #1f2937;
    }

    .navbar-brand {
      font-size: 28px;
      font-weight: bold;
      color: #ffffff !important;
    }

    .searchbox {
      position: relative;
      display: flex;
      align-items: center;
      padding: 8px 15px;
      border-radius: 25px;
      background-color: #111827;
      color: #f8fafc;
      width: 40%;
      margin: 0 auto;
    }

    .searchbox input {
      width: 100%;
      border: none;
      outline: none;
      background-color: transparent;
      font-size: 16px;
      color: #f8fafc;
    }

    .searchbox i {
      font-size: 18px;
      cursor: pointer;
      margin-right: 10px;
      color: #9ca3af;
    }

    h2 {
      font-family: "Segoe UI", sans-serif;
      font-weight: 600;
      color: #ffffffff;
      margin: 2rem 0;
    }

    .card {
      background-color: #111827;
      border: none;
      border-radius: 20px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.6);
    }

    .card img {
      border-radius: 20px 20px 0 0;
      height: 200px;
      object-fit: cover;
    }

    .card-title {
      color: #f5f6fa;
      font-weight: 600;
    }

    .card-text {
      color: #d1d5db;
    }

    .btn-custom {
      border-radius: 25px;
      font-weight: 500;
      padding: 8px 20px;
    }

    .btn-register {
      background-color: #51ff1dff;
      color: #000;
    }

    .btn-register:hover {
      background-color: #ffffffff;
      color: #000000ff;
    }

    .btn-details {
      background-color: #ffffffff;
      color: #000000ff;
    }

    .btn-details:hover {
      background-color: #51ff1dff;
      color: #070000ff;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand fs-2" href="index.php">Burb</a>
      
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex align-items-center flex-wrap">
  <li class="nav-item me-2">
    <a class="nav-link text-light p-0" href="#">
      <?php echo $member['member_fullname'] ?>
    </a>
  </li>
  <li class="nav-item">
    <?php if(empty($member['member_avatar_url'])){ ?>
      <img 
        src="assets/images/portraits/blank-profile-picture-973460_960_720.webp" 
        alt="profile" 
        class="img-fluid rounded-circle" 
        style="height:40px; width:40px; object-fit:cover;">
    <?php } else { ?> 
      <img 
        src="uploads/dp/<?php echo $member['member_avatar_url'] ?>" 
        alt="profile" 
        class="img-fluid rounded-circle" 
        style="height:40px; width:40px; object-fit:cover;">
    <?php } ?>
  </li>
</ul>

    </div>
  </nav>

  <!-- Page Title -->
  <div class="text-center mb-4">
    <h2>Community Events</h2>
  </div>

  <!-- Events Grid -->
  <div class="container">
    <div class="row g-4 justify-content-center">
      <?php if (empty($events)) : ?>

        <div class="container my-5 ">
          <div class="row justify-content-center">
            <div class="col-12 col-md-8">
              <div class="card text-center shadow-lg border-0 rounded-3 p-4 bg-dark text-light">
                <div class="card-body">
                  <i class="fa-solid fa-calendar-xmark fa-3x text-secondary mb-3"></i>
                  <h4 class="card-title mb-3">There are no upcoming events at the moment</h4>
                  <p class="card-text text-muted mb-4">
                    Check back later for updates or explore other sections of Burb.
                  </p>
                  <a href="index.php" class="btn btn-outline-light rounded-pill px-4">
                    ⬅ Back to Homepage
                  </a>
                </div>
              </div>
            </div>
          </div>
      </div>


        <?php endif ?>
    <?php foreach($events as $event) : ?>

      <!-- Event Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card">
          <img src="uploads/event/<?php echo $event['event_image'] ? $event['event_image']: 'no_event_image.webp' ?>" class="card-img-top" alt="<?php echo $event['event_description'] ?>">
          <div class="card-body">
            <h5 class="card-title"><?php echo $event['event_title'] ?></h5>
            <p class="card-text"><?php echo $event['event_location'] ?><br>📅 <?php echo $event['event_date'] ?></p>
            <div class="d-flex justify-content-between">
              <button class="btn btn-custom btn-register register-btn" style="font-weight: bold;" data-event="<?php echo $event['event_id'] ?>">Register</button>
              <button class="btn btn-custom btn-details view-details-btn" style="font-weight: bold;" data-event="<?php echo $event['event_id'] ?>">View Details</button>
            </div>
          </div>
        </div>
      </div>

      <?php endforeach ?>

      
    </div>
  </div>


  <div class="modal fade" id="eventModal" tabindex="-1" data-bs-theme="dark">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Event Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="event-details">
        <!-- Event details loaded here via AJAX -->
      </div>
      <div class="modal-footer">
        <button class="btn btn-success register-btn">Register</button>
      </div>
    </div>
  </div>
</div>



<script src="assets/jquery.js"></script>

<script src="assets/bootstrap/js/bootstrap.bundle.js"></script>  

  <script>
    $(document).ready(function(){
      // Load event details into modal
$(document).on('click', '.view-details-btn', function(){
    const eventId = $(this).data('event');

    $.ajax({
        url: 'process/process_eventdetails.php',
        method: 'POST',
        data: { event_id: eventId },
        dataType: 'json',
        success: function(res){
    if(res.success){
        $('#event-details').html(`
            <p><strong>${res.event.event_title}</strong></p>
            <p>${res.event.event_description}</p>
            <p>📍 ${res.event.event_location}</p>
            <p>📅 ${res.event.event_date}</p>
        `);

        const registerBtn = $('.register-btn');
        registerBtn.attr('data-event', eventId);

        if(res.alreadyRegistered){
            registerBtn.prop('disabled', true).text('Already Registered');
        } else {
            registerBtn.prop('disabled', false).text('Register');
        }

        $('#eventModal').modal('show');
    } else {
        alert(res.error || 'Unable to load event details');
    }
}

    });
});


// Register for event
$(document).on('click', '.register-btn', function(){
    const eventId = $(this).data('event');

    $.ajax({
        url: 'process/process_registerevent.php',
        method: 'POST',
        data: { event_id: eventId },
        dataType: 'json',
        success: function(res){
            if(res.success){
                alert('You are registered for this event!');
                $('#eventModal').modal('hide');
            } else {
                alert(res.error);
            }
        }
    });
});

    })

  </script>
    
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
