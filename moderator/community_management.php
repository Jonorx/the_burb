<?php 

session_start();

$pageTitle = "Moderator Community Management";

$pageKey = "community_management";

require_once "moderator_guard.php";
require_once "community_guard.php";
require_once "classes/Moderator.php";

$m = new Moderator;

$currentComId = $_SESSION['current_community'];

$stats=$m->getCommunityStats($currentComId);





?>

<?php require_once "partials/header.php" ?>

<?php require_once "partials/sidebar.php" ?>

  <!-- Content Area -->
  

  <div class="content">
  <?php require_once "partials/navbar.php" ?>
  
  <!-- Main Dashboard Content -->
  <div class="main">
    <div class="container-fluid py-4">
      
      <div class="text-center mb-5">
        <h1 class="fw-bold text-light">🏘 Community Management</h1>
        <p class="text-secondary">Manage details pertaining to your community.</p>

        <button class="btn btn-view btn-lg me-5 view-community-info" data-bs-toggle="modal" data-bs-target="#communityInfoModal" data-community="<?php echo $currentComId ?>">
          <i class="fa-solid fa-eye me-2"></i>View Community Info
        </button>

        <button class="btn btn-edit btn-lg" data-bs-toggle="modal" data-bs-target="#editCommunityModal">
          <i class="fa-solid fa-pen me-2"></i>Edit Community Info
        </button>
      </div>
      
      <!-- COMMUNITY STATS -->
      <div class="stats">
        <div class="card comstats">
          <h2><?php echo $stats['posts'] ?></h2>
          <p>Total Posts</p>
        </div>
        <div class="card comstats">
          <h2><?php echo $stats['comments'] ?></h2>
          <p>Total Comments</p>
        </div>
        <div class="card comstats">
          <h2><?php echo $stats['members'] ?></h2>
          <p>Total Members</p>
        </div>
        <div class="card comstats">
          <h2><?php echo $stats['reports'] ?></h2>
          <p>Pending Reports</p>
        </div>
      </div>
      
    </div> <!-- end container-fluid -->
  </div> <!-- end main -->
</div> <!-- end content -->


<!-- Edit Community Modal -->
<div class="modal fade" id="editCommunityModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true" data-bs-theme="dark">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Community</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <form id="editCommunityForm" method="POST" enctype="multipart/form-data" 
            data-process="process/process_editCommunity.php">
            <div class="mb-3">
              <label for="name" class="form-label">Community Name</label>
              <input type="text" class="form-control" id="name" name="name" value="">
            </div>
            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
              <label for="profilePic" class="form-label">Profile Picture</label>
              <input class="form-control" type="file" id="profilePic" name="profilePic">
            </div>
          </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Save Changes</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="communityInfoModal" tabindex="-1" data-bs-theme="dark">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Community Info</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="communityInfoContent"></div>
    </div>
  </div>
</div>



<script src="assets/jquery.js"></script>
  
<script src="assets/bootstrap/js/bootstrap.bundle.js"></script>

  
<script>
  $(document).ready(function() {


$(document).on('click', '#editCommunityModal .btn-primary', function(e){
    e.preventDefault();

    let form = $('#editCommunityForm')[0];
    let formData = new FormData(form); 

    $.ajax({
        url: $('#editCommunityForm').data('process'), 
        type: 'POST',
        data: formData,
        dataType: 'json',   
        contentType: false, 
        processData: false, 
        success: function(response){ 
            if(response.success){
                alert(response.message || 'Community updated successfully!');
                $('#editCommunityModal').modal('hide');
                location.reload();
            } else {
                alert('Error: ' + (response.message || 'Unknown error'));
            }
        },
        error: function(xhr){
            console.error(xhr.responseText);
            alert('Something went wrong while saving changes.');
        }
    });
});


$(document).on("click", ".view-community-info", function () {
    let communityId = $(this).data("community");

    $.ajax({
        url: "process/process_get_community_info.php",
        method: "POST",
        data: { community_id: communityId },
        success: function (data) {
            $("#communityInfoContent").html(data);
            
        }
    });
});






});

</script>

<?php require_once "partials/footer.php" ?>
  




 
  

