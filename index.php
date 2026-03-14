<?php 

session_start();


require_once 'classes/Post.php';
require_once 'classes/Comment.php';
require_once 'classes/Member.php';
require_once 'classes/Event.php';
require_once 'classes/Reaction.php';
require_once 'classes/Community.php';
require_once 'classes/Membership.php';
require_once 'user_guard.php';
require_once 'community_guard.php';


$communityId = $_SESSION['current_community'];
$userId = $_SESSION['user_online'];

$c = new Community;


$com = $c->fetch_communities();

$mm = new Membership;



$p = new Post;
$posts = $p->view_posts($communityId);

$m = new Member;
$member = $m->getMemberFullProfile($userId);

$member_name_broken = explode(' ', $member['member_fullname']);

$e = new Event;
$events = $e->getAllEvents($communityId);

$com_members = $c->view_all_community_members($communityId);

$com_details = $c->getCommunityDetails($communityId);

$userComms = $m->getUserCommunities($userId);

$comment = new Comment;

$reaction = new Reaction;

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
    <title>Burb</title>
    <style>
      body {
        font-family: "Showcase Sans Mini", sans-serif;
        background-color: #020817;
        color: #f5f6fa;
      }

      .searchbox {
        position: relative;
        display: flex;
        align-items: center;
        padding: 10px 15px;
        border: 1px solid #020817;
        border-radius: 25px;
        color: #f8fafc;
        width: 30%;
        margin: 0 auto;
        background-color: #020817;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s;
      }

      .searchbox:hover {
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
        margin-left: 10px;
        color: #ffffffa3;
      }

      .sidebar p {
        font-size: 15px;
      }

      .sidebar span {
        font-size: 15px;
      }
      .sidebar p i {
        font-size: 20px;
      }
      .sidebar i {
        font-size: 20px;
      }
      a {
        text-decoration: none;
        color: #f8fafc;
      }
      .mynavb * {
        background-color: #020817;
        color: #f8fafc;
      }

      

      [placeholder]:empty:focus:before{
        content: "";
      }

      #postbtn:disabled {
        
        cursor: not-allowed;
      }

      .btn-active {
        border-color: #f5f6fa;
        background-color: #f5f6fa;
        color: black;
      }

      .add-comment-btn:disabled {
          opacity: 0.6;
          cursor: not-allowed;
        }

      

.btn-gradient {
  background: linear-gradient(45deg, #00c6ff, #0072ff);
  color: #fff;
  border: none;
  transition: all 0.3s ease;
}

.btn-gradient:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

  .no-posts {
    margin: 2rem auto;
    padding: 1.5rem;
    max-width: 600px;
    text-align: center;
    border: 2px dashed #eeeeeeff;
    border-radius: 12px;
    font-family: "Segoe UI", sans-serif;
    color: #b6b4b4ff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    animation: fadeIn 0.6s ease-in-out;
  }

  .no-posts h2 {
    margin-bottom: 0.5rem;
    color: #e4e4e4ff;
    font-size: 1.4rem;
  }

  .no-posts p {
    font-size: 1rem;
    color: #979797ff;
    margin-bottom: 1rem;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .comment.card {
  border-radius: 12px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.comment.card:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}

 .no-comments {
    margin: 2rem auto;
    padding: 1.5rem;
    max-width: 600px;
    text-align: center;
    background: #1e1e1e;
    border: 1px solid #333;
    border-radius: 12px;
    font-family: "Segoe UI", sans-serif;
    color: #ddd;
    box-shadow: 0 4px 12px rgba(0,0,0,0.6);
    animation: fadeIn 0.6s ease-in-out;
  }

  .no-comments h3 {
    margin-bottom: 0.5rem;
    color: #ffffffff;
    font-size: 1.4rem;
  }

  .no-comments p {
    font-size: 1rem;
    color: #aaa;
    margin-bottom: 1rem;
  }
  

  .modal {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-content {
    
    padding: 20px;
    width: 350px;
    border-radius: 8px;
}

.bio-profile-pic {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-img {
  width: 36px;
  height: 36px;
  object-fit: cover;
  border: 2px solid #000;
}

/* Tablet screens */
@media (max-width: 768px) {
  .avatar-img {
    width: 32px;
    height: 32px;
  }
  .nav-link.fs-6 {
    font-size: 0.95rem;
  }
}

/* Mobile screens */
@media (max-width: 480px) {
  .avatar-img {
    width: 28px;
    height: 28px;
  }
  .nav-link.fs-6 {
    font-size: 0.85rem;
  }
}



        

    </style>
  </head>
  <body>
    <div class="container-fluid">
      <div class="row justify-content-center">
        <div class="col-12 mynavb">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
      <!-- Toggler -->
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarTogglerDemo01"
        aria-controls="navbarTogglerDemo01"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Collapsible Content -->
      <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
        <!-- Brand -->
        <a class="navbar-brand text-light" href="index.php">
          <span class="fs-2">Burb</span>
        </a>

        <!-- Searchbox -->
<form class="d-flex justify-content-center align-items-center mx-auto my-3 w-100 w-md-75 w-lg-50 p-2 rounded-pill shadow-sm bg-dark me-5" role="search">
  <i class="fa-solid fa-magnifying-glass ms-3 me-2 bg-dark"></i>
  <input
    type="search"
    id="search_posts"
    class="form-control bg-dark text-light border-0 shadow-none"
    placeholder="Search community..."
    aria-label="Search"
  />
</form>


 
<div class="row g-3 p-3">
  
  <!-- Right Nav -->
<ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex align-items-center">
  <!-- Member name -->
  <li class="nav-item">
    <a class="nav-link fs-6 fw-semibold p-0" href="profile.php">
      <?php echo $member['member_fullname'] ?>
    </a>
  </li>

  <!-- Avatar -->
  <li class="nav-item">
    <a href="profile.php">
      <?php if(empty($member['member_avatar_url'])){ ?>
        <img src="assets/images/portraits/blank-profile-picture-973460_960_720.webp"
             alt="dp"
             class="rounded-circle avatar-img">
      <?php } else { ?>
        <img src="uploads/dp/<?php echo $member['member_avatar_url'] ?>"
             alt="dp"
             class="rounded-circle avatar-img">
      <?php } ?>
    </a>
  </li>
</ul>



        

      </div>
    </div>
  </nav>
</div>

 <!-- Search Results -->
<div class="row" id="search_results">
 
</div>


<div class="col-12 p-3 text-light">

  <!-- Upcoming Events (horizontal strip) -->
<div class="mt-4 <?php if(empty($events)) echo "d-none"; ?>" >
  <h6 class="my-3" style="font-weight: bold;">Upcoming events</h6>
  <div class="d-flex flex-row flex-wrap">
    <?php foreach($events as $event): ?>
      <div class="d-flex align-items-center me-3 mb-3">
        <img
          src="uploads/event/<?php echo isset($event['event_image']) ? $event['event_image']: 'no_event_image.webp' ?>"
          alt="dp"
          class="img-fluid rounded-circle me-2"
          style="height:40px; width:40px;"
        />
        <span class="me-4"><?php echo $event['event_title'] ?></span>
      </div>
    <?php endforeach ?>
  </div>
</div>


  <hr />

  
  <div class="mt-4">
    <h6 class="my-3" style="font-weight: bold;">Community members</h6>
    <div class="d-flex flex-row flex-wrap overflow-auto">
      
      <?php foreach ($com_members as $co) : ?> 
        <div class="d-flex align-items-center me-3 mb-3">
         
          
          <?php if(empty($co['member_avatar_url'])) : ?>
            <img
              src="assets/images/portraits/blank-profile-picture-973460_960_720.webp"
              alt="dp"
              class="profile-pic img-fluid rounded-circle me-2"
              data-member="<?php echo $co['member_id']; ?>"
              style="height:40px; width:40px; cursor:pointer;"
            />
          <?php else : ?>
            <img
              src="uploads/dp/<?php echo $co['member_avatar_url'] ?>"
              alt="dp"
              class="profile-pic img-fluid rounded-circle me-2"
              data-member="<?php echo $co['member_id']; ?>"
              style="height:40px; width:40px; cursor:pointer;"
            /> 
          <?php endif ?>
          <span class="me-4"><?php echo $co['member_fullname']; 
          if($co['membership_role']=='moderator') {
            echo "<b> (MOD) </b>"; 
          }
          elseif($co['member_id'] == $_SESSION['user_online']){
            echo "<b> (YOU) </b>";
          } 
          
          ?></span> 
          
        </div>
      <?php endforeach ?>
    </div>
  </div>

</div>
<hr />
<div class="col-12 sidebar d-flex flex-row flex-wrap align-items-center p-3 text-light mb-5" data-bs-theme="dark">
  
  <!-- Top Section -->
  

  <div class="d-flex align-items-center me-4">
    <?php if(empty($member['member_avatar_url'])){ ?>
      <img src="assets/images/portraits/blank-profile-picture-973460_960_720.webp"
           alt="dp"
           class="img-fluid rounded-circle me-2"
           style="height:40px; width:40px; cursor:pointer;">
    <?php } else { ?>
      <img src="uploads/dp/<?php echo $member['member_avatar_url'] ?>"
           alt="dp"
           class="img-fluid rounded-circle me-2"
           style="height:40px; width:40px; cursor:pointer;">
    <?php } ?>
    <a href="profile.php" class="text-light">Profile</a>
  </div>

  <!-- Favorites -->
  <div class="d-flex align-items-center me-4">
    <i class="fa-solid fa-users me-2"></i>
    <a href="explore.php" class="text-light">Explore</a>
  </div>
  <div class="d-flex align-items-center me-4">
    <i class="fa-solid fa-ticket me-2"></i>
    <a href="events.php" class="text-light">Events</a>
  </div>
 
  <div class="d-flex align-items-center me-4">
    <?php if(empty($com_details['community_profile_url'])){ ?>
      <img src="uploads/community/people-team-group-icon-leader-vector.jpg"
           alt="defaultcommunitypic"
           class="profile-pic img-fluid rounded-circle me-2"
           style="height:40px; width:40px;">
    <?php } else { ?>
      <img src="uploads/community/<?php echo $com_details['community_profile_url'] ?>"
           alt="comprofilepic"
           class="profile-pic img-fluid rounded-circle me-2"
           style="height:40px; width:40px;">
    <?php } ?>
    
    <h4 class="text-light">  <?php echo $com_details['community_name'] ?> Community</h4> 
    
  </div>

  
      


  <!-- Bottom Section -->
  <div class="d-flex align-items-center ms-auto">
    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i>
    <a href="signin.php" class="text-light">Log out</a>
  </div>
</div>

    


        <div class="col-12 col-md-5 mt-5">
 


  <!-- Post section starts -->
  <div class="row align-items-start mb-3">
    <div class="col-2">
      <?php if(empty($member['member_avatar_url'])){ ?>
        <img src="assets/images/portraits/blank-profile-picture-973460_960_720.webp"
             alt="dp"
             class="img-fluid rounded-circle mb-2"
             style="height:60px; width:60px">
      <?php } else { ?>
        <img src="uploads/dp/<?php echo $member['member_avatar_url'] ?>"
             alt="dp"
             class="img-fluid rounded-circle mb-2"
             style="height:60px; width:60px">
      <?php } ?>
    </div>
    <div class="col-10">
      <textarea
        placeholder="What's on your mind?"
        id="content_area"
        class="form-control w-100 p-2 mb-2"
        style="border-radius:25px;"
        name="post_content"
      ></textarea>
    </div>
  </div>

 <div class="col offset-md-5">
        <div class="row mb-3 ">
  <div class="col d-flex justify-content-end">
    <button
      class="btn btn-dark btn-outline-light"
      style="border-radius:50px; min-width:120px;"
      name="postbtn"
      id="postbtn"
    >
      Post
    </button>
  </div>
</div>
 </div>


  <div id="timeline_area"></div>
  <!-- Post section ends -->
<?php 

if(empty($posts)) {
  echo "<div class='no-members-section text-center py-5' data-bs-theme='dark'>
  <div class='container' data-bs-theme='dark'>
    <div class='card shadow-lg border-0 rounded-4 p-5'>
      <div class='card-body'>
        <i class='fa-solid fa-users-slash fa-3x text-muted mb-4'></i>
        <h2 class='fw-bold mb-3'>No Community Posts Yet </h2>
        <p class='text-secondary mb-4'>
          Looks a little quiet here... but dont worry!  
          You can discover amazing people and groups in our Explore section.
        </p>
        <a href='explore.php' class='btn btn-gradient px-4 py-2 rounded-pill'>
          <i class='fa-solid fa-compass me-2'></i> Hop onto Explore
        </a>
      </div>
    </div>
  </div>
</div>
";
} 

?>
  <!-- Community posts section begins -->
  <?php foreach($posts as $po){ ?>
    <div id="post_<?php echo $po['post_id'] ?>" class="card text-light mb-4 shadow-sm rounded-3 " data-bs-theme="dark">
  <div class="card-body">
    
    <!-- Post header -->
    <div class="d-flex align-items-center mb-3">
      <?php if(empty($po['member_avatar_url'])){ ?>
        <img src="assets/images/portraits/blank-profile-picture-973460_960_720.webp"
             alt="dp"
             class="rounded-circle me-3 profile-pic"
             data-member="<?php echo $po['member_id']; ?>"
             style="height:50px; width:50px; cursor:pointer">
      <?php } else { ?>
        <img src="uploads/dp/<?php echo $po['member_avatar_url'] ?>"
             alt="dp"
             class="rounded-circle me-3 profile-pic"
             data-member="<?php echo $po['member_id']; ?>"
             style="height:50px; width:50px; cursor:pointer">
      <?php } ?>
      <p class="fw-bold mb-0"><?php echo $po['member_fullname']; echo ($mm->isModerator($po['member_id'], $communityId)) ? " <i class='text-warning'><strong>(MODERATOR)</strong></i>" : "" ?> </p>
    </div>

    <!-- Post content -->
    <p class="mb-3" id="<?php echo $po['post_id'] ?>">
      <?php echo $po['post_content'] ?>
    </p>



    <!-- Post reactions -->
    <div class="row g-2">
      <!-- Likes / Dislikes -->
      <div class="col-12 col-md-6 d-flex flex-wrap post" id="post-<?php echo $po['post_id']  ?>">
        <button class="reaction-btn btn btn-outline-light me-2 mb-2 <?php echo $reaction->getUserReaction($po['post_id'], $userId) == 'like' ? 'active' : '' ?>" data-post-id="<?php echo $po['post_id'] ?>" data-type="like">
    👍 <span id="like-label-<?php echo $po['post_id'] ?>"><?php echo $reaction->getLikesCount($po['post_id']) > 1 ? 'Likes' : 'Like' ?></span> <span id="like-count-<?php echo $po['post_id'] ?>"><?php echo $po['like_count'] ?></span>
        </button>
        <button class="reaction-btn btn btn-outline-light me-2 mb-2 <?php echo $reaction->getUserReaction($po['post_id'], $userId) == 'dislike' ? 'active' : '' ?>" data-post-id="<?php echo $po['post_id'] ?>" data-type="dislike">
          👎 <span id="dislike-label-<?php echo $po['post_id'] ?>"><?php echo $reaction->getDislikesCount($po['post_id']) > 1 ? 'Dislikes' : 'Dislike' ?></span> <span id="dislike-count-<?php echo $po['post_id'] ?>"><?php echo $po['dislike_count'] ?></span>
        </button>
      </div>

      <!-- Actions -->
      <div class="col-12 col-md-6 d-flex flex-wrap justify-content-md-end">
        <?php if($po['post_member_id'] === $_SESSION['user_online']){ ?>
          <a class="btn btn-outline-light deletebtn me-2 mb-2" data-post="<?php echo $po['post_id'] ?>">
            🗑️ Delete
          </a>
        <?php } else { ?>
          <a class="btn btn-outline-light reportbtn me-2 mb-2" data-post="<?php echo $po['post_id'] ?>">
            🚩 Report
          </a>
        <?php } ?>

        <a class="btn btn-outline-light comment-toggle-btn mb-2" data-post="<?php echo $po['post_id'] ?>">
          💬 Comment
        </a>
      </div>
    </div>

  </div>
</div>

          <!-- Hidden comment section -->
          <div id="comment-section-<?php echo $po['post_id'] ?>" class="comment-section d-none mt-3">
            <textarea id="comment_input_<?php echo $po['post_id'] ?>"
                      class="form-control comment-input mb-2"
                      placeholder="Write a comment..."></textarea>
            <button class="btn btn-sm add-comment-btn me-2 text-dark" style="background-color: #51ff1dff;"
                    data-post="<?php echo $po['post_id'] ?>" disabled>
              Add comment
            </button>
            <button class="btn btn-sm view-comments-btn see-comments-btn toggle-comments-btn text-dark" style="background-color: #51ff1dff;"
                    data-post="<?php echo $po['post_id'] ?>" data-expanded="false">
               <span class="comment-label">View comments</span> (<span class="comment-count"><?php echo trim($comment->countComments($po['post_id']));
 ?></span>)
            </button>

            <!-- Display comments -->
            <div id="comments_<?php echo $po['post_id'] ?>" class="mt-3 comments collapse"></div>

            <button class="btn btn-sm btn-secondary load-more-btn d-none mt-2"
                    data-post="<?php echo $po['post_id'] ?>" data-offset="10">
              Load more
            </button>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>
</div>


<div id="userBioModal" class="modal" style="display:none;" data-bs-theme="dark">
    <div class="modal-content">
        <span id="closeBioModal" class="btn btn-md btn-dismiss close">&times;</span>
        <div id="userBioContent"></div>
    </div>
</div>

           
  
      

    
    

    <script src="assets/jquery.js"></script>
    <script>

      

    $(document).ready(function(){
        //$("#searched_posts").hide();

         // Initially disable the button
        $('#postbtn').prop('disabled', true);

        // Watch the textarea for changes
        $('#content_area').on('input', function(){
            if($(this).val().trim().length > 0){
                $('#postbtn').prop('disabled', false);
            } else {
                $('#postbtn').prop('disabled', true);
            }
        });
        

      


      
    $(".reaction-btn").on("click", function(e) {
        e.preventDefault();

        let postId = $(this).data("post-id");
        let type   = $(this).data("type");

        $.ajax({
            url: "process/process_reaction.php",
            type: "POST",
            data: { post_id: postId, type: type },
            dataType: "json",
            success: function(res) {
                if (res.success) {
                    let status = res.status;

                    // Update counts
                    $("#like-count-" + postId).text(status.like_count);
                    $("#dislike-count-" + postId).text(status.dislike_count);

                    // Update labels (pluralize if > 1)
        $("#like-label-" + postId).text(status.like_count > 1 ? "Likes" : "Like");
        $("#dislike-label-" + postId).text(status.dislike_count > 1 ? "Dislikes" : "Dislike");

                    // Update button states
                    $(".reaction-btn[data-post-id='" + postId + "']").removeClass("active");
                    if (status.user_reaction) {
                        $(".reaction-btn[data-post-id='" + postId + "'][data-type='" + status.user_reaction + "']").addClass("active");
                    }
                } else {
                    alert("Error: " + res.error);
                }
            }
        });
    });




        

        $(document).on('input', '.comment-input', function(){
          const postId = $(this).attr('id').split('_')[2];
          const text   = $(this).val().trim();
          const button = $('.add-comment-btn[data-post="' + postId + '"]');

          if(text.length > 0){
              button.prop('disabled', false);
          } else {
              button.prop('disabled', true);
          }
      });



        // add post functionality
        $('#postbtn').click(function(){
            var content = $('#content_area').val();
            $.ajax({
              url:"process/process_post_action.php",
              method:"POST",
              data:{content:content, action:'create'},
              dataType:"json",
              beforeSend:function(){
                $("#postbtn").attr('disabled', true)
                            .html('<i class="fa-solid fa-spinner text-dark"></i> Post');
              },
              success:function(data){
                location.reload();
                $("#postbtn").attr('disabled', false).html('Post');
                $('#content_area').val('');
                $('#timeline_area').append('<div id="last_post_details"><div align="center" style="font-size:36px;color:red"><i class="fa-solid fa-spinner text-light"></i></div></div>'); 
                setTimeout(function(){ $('#last_post_details').html(make_post( data.post_id, data.post_content, data.user_image_url, data.user_name ))}, 3000);
                $('#last_post_details').hide(); 
                
              },
              error:function(xhr, status, error){
                console.error("AJAX failed:", status, error);
                console.error("Response:", xhr.responseText);
                $("#postbtn").attr('disabled', false).html('Post');
              },
              
            });
        })

        // delete post functionality
        $(document).on('click', '.deletebtn', function(){
          var postId = $(this).data('post');

          if(confirm("Are you sure you want to delete this post?")) {
              $.ajax({
                  url: "process/process_deletepost_action.php",
                  method: "POST",
                  data: { post_id: postId, action: 'delete' },
                  dataType: "json",
                  success: function(response){
                      if(response.success){
                          // Remove the entire post container
                          $("#post_" + response.post_id).remove();
                      } else {
                          alert("Failed to delete post.");
                      }
                  },
                  error: function(xhr, status, error){
                      console.error("Delete AJAX Error:", status, error);
                      console.error("Response:", xhr.responseText);
                      alert("An error occurred while deleting.");
                  }
              });
          }
        });

        $(document).on('click', 'a[href="#post-"]', function(e) {
    e.preventDefault();
    let target = $(this).attr('href');
    $('html, body').animate({
        scrollTop: $(target).offset().top - 100 
    }, 600);
});



        // search functionality
       
        $("#search_posts").on("keyup", function() {
    let keyword = $(this).val().trim();
    let container = $("#search_results");

    // If empty, clear and stop
    if (keyword.length === 0) {
        container.empty();   // remove all search results
        return;
    }

    $.ajax({
        url: "process/process_search.php",
        type: "POST",
        data: { keyword: keyword },
        dataType: "json",
        success: function(response) {
            container.empty();

            if (response.error) {
                console.error("SQL Error:", response.message);
                container.html("<p class='text-danger'>An error occurred. Check console for details.</p>");
                return;
            }

            if (response.length > 0) {
                $.each(response, function(index, post) {
                    container.append(`
                      <div class="col-12 col-md-4" data-bs-theme="dark">
                        <div class="card p-3 mb-3">
                          
                          <p>${post.post_content}</p>
                          <small class="text-muted">By ${post.member_fullname}</small>
                            <a href="#post_${post.post_id}" class="btn btn-sm mt-2 text-dark col-4" style="background-color: #51ff1dff; font-weight:bold">
                             Go to post 🎯
                            </a>
                        </div>
                      </div>
                    `);
                });
            } else {
                container.append(`<div class="no-posts" data-bs-theme="dark">
  <h2>📭 No Posts Found</h2>
  <p>We couldn’t find anything matching your search.<br>
     Try different keywords or explore trending posts!</p>
 
</div>

`);
            }
        },
        error: function(xhr) {
            console.error("AJAX Error:", xhr.responseText);
        }
    });
});


        // report post functionality
        $(document).on('click', '.reportbtn', function(e){
    e.preventDefault();
    let reason = prompt("What's wrong with this content");
    const postId = $(this).data('post');

    // Kill the process if user cancels or leaves blank
    if (!reason || reason.trim() === "") {
        alert("Report cancelled: you must provide a reason.");
        return; // stop execution here
    }

    $.ajax({
        url: 'process/process_reportpost.php', 
        method: 'POST',
        data: { post_id: postId, reason: reason},
        dataType: 'json',
        success: function(res){
            if(res.success){
                alert('Post reported successfully');
            } else {
                alert(res.error || 'Post already reported!');
            }
        },
        error: function(xhr){
            console.error("Error reporting post:", xhr.responseText);
            alert('Something went wrong while reporting.');
        }
    });
});

$(document).on("click", ".profile-pic", function () {
    let userId = $(this).data("member");

    $.ajax({
        url: "process/process_get_user_bio.php",
        method: "POST",
        data: { user_id: userId },
        success: function (data) {
            $("#userBioContent").html(data);
            $("#userBioModal").show(); 
        }
    });
});

$(document).on("click", "#closeBioModal", function () {
    $("#userBioModal").hide();
});




        $(document).on('click', '.comment-toggle-btn', function(){
            const postId = $(this).data('post');
            const section = $('#comment-section-' + postId);

            // Toggle visibility
            section.toggleClass('d-none');

            // Optionally change button text
            if(section.hasClass('d-none')){
                $(this).html('💬 Comment');
            } else {
                $(this).html('<i class="fa fa-eye-slash"></i> Hide');
            }
        });

        

      

     

        // comment functionality
        // Add a comment
        $(document).on('click', '.add-comment-btn', function(){
            const postId = $(this).data('post');
            const content = $('#comment_input_' + postId).val().trim();

            if(content.length === 0) return;

            $.ajax({
                url: "process/process_addcomment_action.php",
                method: "POST",
                data: { action: 'add', post_id: postId, comment_content: content },
                dataType: "json",
                success: function(res){
                    if(res.success){
                        renderComments(postId, res.comments);
                        $('#comment_input_' + postId).val('');
                    } else {
                        alert("Failed to add comment.");
                    }
                }
            });
        });

        // Fetch comments for a post
        function fetchComments(postId){
            $.ajax({
                url: "process/process_viewcomments.php",
                method: "POST",
                data: { action: 'get', post_id: postId },
                dataType: "json",
                success: function(res){
                    if(res.success){
                       console.log("Rendering comments for post:", postId, comments);
                        renderComments(postId, res.comments);
                    }
                }
            });
        }

        

        
      // Delete comment
      $(document).on('click', '.delete-comment-btn', function(){
          const commentId = $(this).data('comment');
          const postId = $(this).data('post');

          $.post('process/process_deletecomment.php', { comment_id: commentId }, function(res){
              if(res.success){
                  $('#comment_' + commentId).remove();
              } else {
                  alert(res.error);
              }
          }, 'json');
      });

      // Report comment
      $(document).on('click', '.report-comment-btn', function(){
          const commentId = $(this).data('comment');
          let reason = prompt("What's wrong with this content");
          
           // Kill the process if user cancels or leaves blank
    if (!reason || reason.trim() === "") {
        alert("Report cancelled: you must provide a reason.");
        return; // stop execution here
    }


          $.post('process/process_reportcomment.php', { comment_id: commentId, reason: reason}, function(res){
              if(res.success){
                  alert('Comment reported');
              } else {
                  alert(res.error || "Comment already reported!");
              }
          }, 'json');
      });




      // Handle "View all comments" button
      $(document).on('click', '.view-comments-btn', function(){
          const postId = $(this).data('post');

          $.ajax({
              url: "process/process_viewcomments.php",
              method: "POST",
              data: { action: 'view_all', post_id: postId },
              dataType: "json",
              beforeSend: function(){
                  $('#comments_' + postId).html('<div class="spinner-border spinner-border-sm"></div>');
              },
              success: function(res){
                  if(res.has_more){
                      $('.load-more-btn[data-post="'+postId+'"]').removeClass('d-none');
                  } else {
                      $('.load-more-btn[data-post="'+postId+'"]').addClass('d-none');
                  }

                  if(res.success){
                      console.log(res.comments);
                      renderComments(postId, res.comments);
                  } else {
                      $('#comments_' + postId).html('<p class="text-danger">No comments found.</p>');
                  }
              },
              error: function(xhr){
                  $('#comments_' + postId).html('<p class="text-danger">Error loading comments.</p>');
                  console.error("AJAX error:", xhr.responseText);
              }
          });
      });

    $(document).on("click", ".see-comments-btn", function (e) {
    let btn = $(e.currentTarget); 
    let post_id = btn.data("post");

    $.ajax({
        url: "process/process_get_comment_count.php",
        type: "POST",
        data: { post_id: post_id },
        success: function (response) {
            btn.find(".comment-count").text(response.trim());
        }
    });
});



      // Toggle collapse/expand
      $(document).on('click', '.toggle-comments-btn', function(){
    const btn = $(this);
    const postId = btn.data('post');
    const expanded = btn.data('expanded');

    if(!expanded){
        // Expand and load first batch
        fetchPaginatedComments(postId, 10, 0);
        $('#comments_' + postId).collapse('show');

        btn.find('.comment-label').text('Hide comments');
        btn.data('expanded', true);

    } else {
        // Collapse
        $('#comments_' + postId).collapse('hide');

        btn.find('.comment-label').text('View comments');
        btn.data('expanded', false);
    }
});

      // Load more button
      $(document).on('click', '.load-more-btn', async function(){
          const postId = $(this).data('post');
          const viewBtn = $('.view-comments-btn[data-post="' + postId + '"]');
          const offset = parseInt(viewBtn.data('offset') || 0, 10);

          try {
              const res = await fetchComments(postId, offset);
              renderComments(postId, res.comments || []);
              toggleLoadMore(postId, !!res.has_more);

              // Update next offset
              const next = res.next_offset ?? (offset + (res.page_size || (res.comments?.length || 10)));
              viewBtn.data('offset', next);
          } catch (e) {
              alert('Unable to load more comments');
          }
      });
     

      //Fetch paginated comments
      function fetchPaginatedComments(postId, limit, offset){
          $.ajax({
              url: "process/process_viewcomments.php",
              method: "POST",
              data: { action: 'get_paginated', post_id: postId, limit: limit, offset: offset },
              dataType: "json",
              success: function(res){
                  if(res.success){
                      renderComments(postId, res.comments, offset > 0);
                      // Show "Load more" if we got a full batch
                      if(res.comments.length === limit){
                          $('.load-more-btn[data-post="'+postId+'"]').removeClass('d-none').data('offset', offset + limit);
                      } else {
                          $('.load-more-btn[data-post="'+postId+'"]').addClass('d-none');
                      }
                  }
              }
          });
      }

    

      function make_post(post_id, post_content, user_image, user_name){
        let html = `
          <div id="post_${post_id}">
            <div class="row mt-5 mb-3" >
            <div class="col-2">
              <img src="uploads/dp/${user_image}" alt=""
                  class="img-fluid rounded-circle"
                  style="height: 6vh; width: 6vh"/>
            </div>
            <div class="col-6 pt-3" style="position: relative; right: 60px">
              <p style="font-weight: bold; font-size: 14px" class="pt-2 mb-0">
                ${user_name}
              </p>
            </div>
          </div>

          <div class="row posts">
            <p style="font-size: medium" id="${post_id}">
              ${post_content}
            </p>
          </div>

          <div class="row mt-5">
            <div class="col-6" style="font-size: small">
              <a class="btn btn-outline-light likebtn" data-post="${post_id}">
                <i class="fa-solid fa-thumbs-up"></i> Like
              </a>
              <a class="btn btn-outline-light dislikebtn" data-post="${post_id}">
                <i class="fa-solid fa-thumbs-down"></i> Dislike
              </a>
            </div>
            <div class="col-6" style="font-size: small">
              <a class="btn btn-outline-light deletebtn" data-post="${post_id}">
                <i class="fa-solid fa-trash"></i> Delete
              </a>
              <a class="btn btn-outline-light">
                <i class="fa-solid fa-comments"></i> Comment
              </a>
              <div class="mb-3">
                <textarea class="form-control commentText" data-post="${post_id}" placeholder="Write a comment..."></textarea>
              </div>
              <button class="btn btn-primary btn-sm submitComment" data-post="${post_id}">Comment</button>
              <div class="commentsSection mt-3" id="commentsSection_${post_id}"></div>
            </div>
          </div>
          </div>
        
        `;
        return html;
      }
        
      // Render comments in DOM
        function renderComments(postId, comments, append=false){
          const container = $('#comments_' + postId);
          if(!append) container.empty();

          if(comments.length === 0){
              container.html(`<div class="no-comments">
  <h3>😑 No Comments Yet</h3>
  <p>Be the first to share your thoughts and start the conversation!</p>
  
</div>`);
              return;
          }

          

              comments.forEach(c => {
                let deleteBtn = '';
                let reportBtn = '';

                deleteBtn = `
  <button class="btn btn-sm btn-outline-danger delete-comment-btn"
          data-comment="${c.comment_id}" data-post="${c.postId}">
    🗑 Delete
  </button>`;

reportBtn = `
  <button class="btn btn-sm btn-outline-warning report-comment-btn"
          data-comment="${c.comment_id}" data-post="${c.postId}">
    ⚠ Report
  </button>`;

container.append(`
  <div class="comment card shadow-sm mb-3" id="comment_${c.comment_id}" data-bs-theme="dark">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="mb-0 text-light fw-bold">${c.member_fullname}</h6>
        <small class="text-muted"><i>${c.comment_created_at}</i></small>
      </div>
      <p class="mb-2">${c.comment_content}</p>
      <div class="d-flex gap-2">
        ${deleteBtn} ${reportBtn}
      </div>
    </div>
  </div>
`);

                
                
    
          });
        }
    
    })</script>
    <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>
  </body>
</html>
