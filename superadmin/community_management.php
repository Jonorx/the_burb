<?php 

$pageTitle = "Superadmin Community Management";

$pageKey = "community_management";

require_once "classes/SuperAdmin.php";

$s = new SuperAdmin;

$communities=$s->getAllCommunitiesInfo();





?>

<?php require_once "partials/header.php" ?>

<?php require_once "partials/sidebar.php" ?>

  <!-- Content Area -->
  <div class="content">
    <?php require_once "partials/navbar.php" ?>

    <!-- Main Dashboard Content -->
    <div class="main">
        <div class="container-fluid py-4">
            <div class="container-fluid py-4">
    <div class="text-center mb-5">
      <h1 class="fw-bold text-light">🏘 Community Management</h1>
      <p class="text-secondary">Create, manage, and oversee all communities on the platform.</p>
      <button class="btn btn-create btn-lg" data-bs-toggle="modal" data-bs-target="#createCommunityModal">
        <i class="fa-solid fa-plus me-2"></i>Create New Community
      </button>
    </div>

    <!-- Communities Table -->
    <div class="card p-4">
      <h2><i class="fa-solid fa-users me-2"></i> Communities</h2>
      
      <div class="table-responsive" id="community-table">
        <table class="table table-dark table-hover align-middle" id="communityTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Community Name</th>
              <th>Description</th>
              <th>Moderator</th>
              <th>Total members</th>
             
              <th>Created At</th>
              <th>Actions</th>              
            </tr>
          </thead>
          <tbody>
            <?php $sn = 1; ?>
             <?php foreach($communities as $community) :  ?>
            <tr>
              <td><?php echo $sn++; ?></td>

               <?php if(empty($community['community_profile_url'])): ?>
                      <td><img src="../uploads/dp/burb1848388484.webp" class="rounded-circle" alt="community" style="width:40px; height:40px; cursor:pointer;" > <?php echo $community['community_name']; ?></td>
                    <?php else: ?>
                      <td><img src="../uploads/community/<?php echo $community['community_profile_url']; ?>" class="rounded-circle" alt="community" style="width:40px; height:40px;"> 
                      <?php echo $community['community_name']; ?> </td>
                    <?php endif; ?>
              <td><?php echo !empty($community['community_description']) ? $community['community_description'] : 'No community description' ?></td>
              <td><?php echo !empty($community['moderator_fullname']) ? $community['moderator_fullname'] : 'No community mod' ?></td>
              
              <td><?php echo $community['total_members']; ?></td>
              <td><?php echo $community['community_creation_at']; ?></td>
              <td>
                <button 
    class="btn btn-action btn-edit btn-sm editCommunityBtn"
    data-community-id="<?= $community['community_id'] ?>"
    data-community-name="<?= htmlspecialchars($community['community_name']) ?>"
    data-community-description="<?= htmlspecialchars($community['community_description']) ?>"
> <i class="fa-solid fa-pencil"></i>
    Edit
</button>

                <button class="btn btn-action btn-members" data-id="<?php echo $community['community_id']; ?>"><i class="fa-solid fa-eye"></i> View Members</button>
                
                
                <button class="btn btn-action btn-delete btn-delete-community" data-id="<?php echo $community['community_id']; ?>"><i class="fa-solid fa-trash"></i> Delete</button>
              </td>
            </tr>
            <?php endforeach ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Create Community Modal -->
  <div class="modal fade" id="createCommunityModal" tabindex="-1" aria-labelledby="createCommunityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-dark text-light">
        <div class="modal-header">
          <h5 class="modal-title" id="createCommunityModalLabel"><i class="fa-solid fa-plus me-2"></i>Create New Community</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="createCommunityForm">
  <div class="mb-3">
    <label for="community_name">Community Name</label>
    <input type="text" id="community_name" name="community_name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="community_description">Description</label>
    <textarea id="community_description" name="community_description" class="form-control" required></textarea>
  </div>
  <button type="submit" class="btn btn-success">Create Community</button>
</form>

        </div>
       
      </div>
    </div>
  </div>

  <div class="modal fade" id="membersModal" tabindex="-1" aria-hidden="true" data-bs-theme="dark">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title">Community Members</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-striped text-light" id="membersTable">
          <thead>
            <tr>
              <th>ID</th>
              <th>Full Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Joined At</th>
            </tr>
          </thead>
          <tbody>
            <!-- Populated dynamically from my ajax -->
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editCommunityModal" tabindex="-1" data-bs-theme="dark">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Edit Community</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="editCommunityForm">

          <input type="hidden" id="edit_community_id">

          <div class="mb-3">
            <label class="form-label">Community Name</label>
            <input type="text" id="edit_community_name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea id="edit_community_description" class="form-control" rows="3"></textarea>
          </div>

          <div id="editCommunityFeedback" class="my-2"></div>

          <button type="submit" class="btn btn-primary w-100">Save Changes</button>

        </form>
      </div>

    </div>
  </div>
</div>




<script src="assets/jquery.js"></script>
  
<script src="assets/bootstrap/js/bootstrap.bundle.js"></script>

  
<script>
  $(document).ready(function() {

    // Open modal and fill fields
$(document).on("click", ".editCommunityBtn", function () {
    $("#edit_community_id").val($(this).data("community-id"));
    $("#edit_community_name").val($(this).data("community-name"));
    $("#edit_community_description").val($(this).data("community-description"));

    $("#editCommunityModal").modal("show");
});

// Submit AJAX
$("#editCommunityForm").submit(function (e) {
    e.preventDefault();

    let id = $("#edit_community_id").val();
    let name = $("#edit_community_name").val();
    let desc = $("#edit_community_description").val();

    $.post("process/process_edit_community.php", {
        id: id,
        name: name,
        description: desc
    }, function (response) {
        $("#editCommunityFeedback").html(response);

        if (response.includes("success")) {
            setTimeout(() => location.reload(), 1200);
        }
    });
});



  $(document).on('click', '.btn-members', function() {
  let communityId = $(this).data('id');

  $.ajax({
    url: 'process/process_get_members.php',
    method: 'POST',
    data: { community_id: communityId },
    dataType: 'json',
    success: function(response) {
      if (response.status === 'success') {
        let rows = "";
        let sn = 1;

        response.data.forEach(function(member) {
          rows += `
            <tr>
              <td>${sn++}</td>
              <td>${member.member_fullname}</td>
              <td>${member.member_email}</td>
              <td>${member.membership_role}</td>
              <td>${member.membership_joined_at}</td>
            </tr>
          `;
        });
        $("#membersTable tbody").html(rows);
        $("#membersModal").modal('show');
      } else {
        alert(response.message || "No members found.");
      }
    },
    error: function(xhr) {
      console.log(xhr.responseText);
    }
  });
});

// Create community
$('#createCommunityForm').on('submit', function(e){
    e.preventDefault();
    const name = $('#community_name').val();
    const description = $('#community_description').val();

    $.ajax({
        url: 'process/process_create_community.php',
        type: 'POST',
        data: { name: name, description: description },
        dataType: 'json',
        success: function(res){
            alert(res.message);
            if(res.success) location.reload();
        },
        error: function(xhr){
            console.error("AJAX Error:", xhr.responseText);
            alert("Error creating community.");
        }
    });
});

// Delete community
$(document).on('click', '.btn-delete-community', function(){
    const communityId = $(this).data('id');

    if(confirm("Are you sure you want to delete this community?")){
        $.ajax({
            url: 'process/process_delete_community.php',
            type: 'POST',
            data: { community_id: communityId },
            dataType: 'json',
            success: function(res){
                alert(res.message);
                if(res.success) location.reload();
            },
            error: function(xhr){
                console.error("AJAX Error:", xhr.responseText);
                alert("Error deleting community.");
            }
        });
    }
});







});

</script>

<?php require_once "partials/footer.php" ?>
  




 
  

