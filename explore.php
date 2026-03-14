<?php

session_start();

require_once 'classes/Post.php';
require_once 'classes/Member.php';
require_once 'classes/Event.php';
require_once 'classes/Community.php';
require_once 'classes/Membership.php';
// require_once 'user_guard.php';
// require_once 'community_guard.php';

$c = new Community;
$com = $c->getAllCommunities();




?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community Explorer</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #121212;
      color: #e0e0e0;
      margin: 0;
      padding: 0;
    }

    header {
      text-align: center;
      padding: 2rem 1rem;
      background: linear-gradient(90deg, #1f1f1f, #2c2c2c);
      border-bottom: 1px solid #333;
    }

    header h1 {
      color: #ffffffff;
      margin-bottom: 0.5rem;
    }

    header p {
      color: #aaa;
    }

    .search-bar {
      max-width: 600px;
      margin: 1.5rem auto;
      display: flex;
      justify-content: center;
    }

    .search-bar input {
      width: 100%;
      padding: 0.8rem;
      border-radius: 25px;
      border: none;
      outline: none;
      font-size: 1rem;
      background: #1f1f1f;
      color: #e0e0e0;
      box-shadow: 0 0 8px rgba(9, 250, 29, 0.9);
    }

    .community-list {
      max-width: 900px;
      margin: 2rem auto;
      padding: 0 1rem;
    }

    .community-item {
      padding: 1.2rem;
      margin-bottom: 1rem;
      border-bottom: 1px solid #333;
      transition: background 0.3s ease;
      cursor: pointer;
    }

    .community-item:hover {
      background: rgba(0, 255, 76, 0.08);
    }

    .community-name {
      font-size: 1.3rem;
      color: #f8f8f8ff;
      margin-bottom: 0.3rem;
    }

    .community-description {
      font-size: 0.95rem;
      color: #bbb;
      margin-bottom: 0.5rem;
    }

    .community-meta {
      font-size: 0.85rem;
      color: #888;
    }

    .join-btn {
      display: inline-block;
      margin-top: 0.8rem;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      background: #51ff1dff;
      color: #121212;
      font-weight: bold;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .join-btn:hover {
      background: #51ff1dff;
    }

    .leave-btn {
        display: inline-block;
        margin-top: 0.8rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        background: #ff4d4d; 
        color: #ffffff;        
        font-weight: bold;
        text-decoration: none;
        transition: background 0.3s ease;
    }

    .leave-btn:hover {
        background: #cc0000;   
    }

    .read-btn {
        display: inline-block;
        margin-top: 0.8rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        background: #51ff1dff; 
        color: #ffffff;        
        font-weight: bold;
        text-decoration: none;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .read-btn:hover {
        background: #16e40fff;  
        transform: scale(1.05); 
    }

    h1 {
        color: #16e40fff;
        text-shadow: 0 0 10px #51ff1dff;
    }
    button {
        margin-top: 20px;
        padding: 12px 24px;
        border: 2px solid #51ff1dff;
        border-radius: 30px;
        background: transparent;
        color: #121212;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    button:hover {
        background: #51ff1dff;
        box-shadow: 0 0 20px #51ff1dff;
    }
    button a:hover {
        color: #121212;
    }
    button > a {
        color: #e0e0e0;
    }

    .no-results {
    margin: 2rem auto;
    padding: 1.5rem;
    max-width: 600px;
    text-align: center;
    border: 2px dashed #ffffffff;
    border-radius: 12px;
    font-family: "Segoe UI", sans-serif;
    color: #333;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    animation: fadeIn 0.6s ease-in-out;
  }

  .no-results h2 {
    margin-bottom: 0.5rem;
    color: #ffffffff;
  }

  .no-results p {
    font-size: 1rem;
    color: #bebabaff;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
    


    @media (max-width: 600px) {
      .community-name {
        font-size: 1.1rem;
      }
      .search-bar {
      flex-direction: column;
      align-items: stretch;
    }

    .search-input {
      border-radius: 30px;
      margin: 0.3rem 0;
    }
    }

   

  .search-bar {
    margin-top: 1.5rem;
    display: flex;
    justify-content: center;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
  }



 

  
  </style>
</head>
<body>
  <header>
    <h1>🔭 Burb Community Explorer</h1>
    <p>Discover and join communities you connect to</p>

    
    <div class="search-bar">
        <input type="text" placeholder="🔍 Search communities..." class="search-input" id="search" 
    autocomplete="off">
        
    </div>
    
</header>

  <div id="searchResults" class="mt-3"></div>

  <?php foreach($com as $c) : ?>
  <div class="community-item">
    <div class="community-name"><?php echo htmlspecialchars($c['community_name']); ?></div>
    <div class="community-description">
      <?php echo !empty($c['community_description']) ? htmlspecialchars($c['community_description']) : 'No community description'; ?>
    </div>
    <div class="community-meta">
      Moderator: <?php echo !empty($c['moderator_fullname']) ? htmlspecialchars($c['moderator_fullname']) : 'No community mod'; ?> 
      | Members: <?php echo (int)$c['member_count']; ?>
    </div>

    
        <a href="#" class="leave-btn btn btn-danger ms-2" data-community="<?php echo $c['community_id']; ?>">Leave</a>
    
       
        <a href="#" class="join-btn btn btn-primary" data-community="<?php echo $c['community_id']; ?>">Join</a>
    
  </div>
<?php endforeach; ?>

  



<!-- Feedback message -->

<div id="membership-message" class="mt-3"></div>

<div class="redirect-container text-center">
  
  <button><a href="index.php" style="text-decoration: none">🏠 Back to Homepage</a></button>
  
</div>






<script src="assets/jquery.js"></script>

<script src="assets/bootstrap/js/bootstrap.bundle.js"></script>  

<script>
    $(document).ready(function() {

        // join functionality
       // join functionality
$(document).on("click", ".join-btn", function(e) {
    e.preventDefault();
    let communityId = $(this).data("community");

    $.ajax({
        url: "process/process_join_community.php",
        type: "POST",
        data: { community_id: communityId },
        dataType: "json",
        success: function(response) {
            alert(response.message);   
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});

// leave functionality
$(document).on("click", ".leave-btn", function(e) {
    e.preventDefault();
    let communityId = $(this).data("community");

    $.ajax({
        url: "process/process_leave_community.php",
        type: "POST",
        data: { community_id: communityId },
        dataType: "json",
        success: function(response) {
            alert(response.message);  
        },
        error: function(xhr) {
            console.log(xhr.responseText);
        }
    });
});


    $("#search").on("keyup", function () {
        let query = $(this).val();

        $.ajax({
            url: "process/process_searchCommunity.php",
            method: "POST",
            data: { search: query },
            success: function (data) {
                $("#searchResults").html(data);
            }
        });
    });



     
    });
</script>

</body>
</html>
