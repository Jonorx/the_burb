<?php 

session_start();

$pageTitle = "Moderator Member Management";

$pageKey = "member_management";

require_once "moderator_guard.php";
require_once "community_guard.php";
require_once "classes/Moderator.php";


$m = new Moderator;

$members = $m->getMembersInCommunity($_SESSION['current_community']);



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
          <h1 class="fw-bold text-light">👥 Member Management</h1>
          <p class="text-secondary">Manage community members with full moderative control.</p>
        </div>

        <!-- User Management Table -->
        <div class="card p-4">
          <h2><i class="fa-solid fa-users me-2"></i> Members</h2>
          <input type="search" class="form-control mb-2" placeholder="Search members by name, email, or username" data-bs-theme="dark" id="search-users">
          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle" id="members-table-original">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Profile</th>
                  <th>Name</th>
                  <th>Email</th>
               
                  <th>Status</th>
                  <th>Joined</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $sn = 1; ?>
                <?php foreach($members as $m) : ?>
                  <tr>
                    <td><?php echo $sn++; ?></td>



                    <?php if(empty($m['member_avatar_url'])): ?>
                      <td><img src="../uploads/dp/burb1848388484.webp" class="rounded-circle" alt="User" style="width:40px; height:40px; cursor:pointer;" > <?php echo $m['member_username']; ?></td>
                      
                    <?php else: ?>
                      <td><img src="../uploads/dp/<?php echo $m['member_avatar_url']; ?>" class="rounded-circle" alt="User" style="width:40px; height:40px;">
                      <?php echo $m['member_username']; ?> </td>
                    <?php endif; ?>

                    <td><?php echo $m['member_fullname']; ?></td> 
                    <td><?php echo $m['member_email']; ?></td>
                    
                    
                    
                    <?php if($m['membership_status']=='active'): ?>
                    <td><span class="badge bg-success" data-id="member_status_<?php echo $m['member_id'] ?>">Active</span></td>
                    <?php else: ?>
                      <td><span class="badge bg-danger" data-id="member_status_<?php echo $m['member_id'] ?>">Inactive</span></td>
                    <?php endif; ?>
                    

                    <td><?php echo $m['membership_joined_at']; ?></td>
                    <td>
                      <button class="btn btn-action btn-view" data-id="<?php echo $m['member_id'] ?>"><i class="fa-solid fa-eye"></i> View</button>
                      
                      <button class="btn btn-action btn-activate" data-id="<?php echo $m['member_id'] ?>" data-status="<?php echo $m['membership_status'] ?>"><i class="fa-solid fa-person"></i> Activate</button>

                      <button class="btn btn-action btn-suspend" data-id="<?php echo $m['member_id'] ?>" data-status="<?php echo $m['membership_status'] ?>"><i class="fa-solid fa-ban"></i> Suspend</button>
                     
                    </td>
                  </tr>
                <?php endforeach ?>
              </tbody>
            </table>
            <table class="table table-dark table-hover align-middle d-none" id="members-table-ajax">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Profile</th>
                  <th>Name</th>
                  <th>Email</th>
                 
                  <th>Status</th>
                  <th>Joined</th>
                  <th>Actions</th>
                </tr>
              </thead>
                <tbody>
                  
                </tbody>
          
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>

   <!-- User Details Modal -->
<div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title">Member Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Name:</strong> <span id="modal-name"></span></p>
        <p><strong>Email:</strong> <span id="modal-email"></span></p>
        <p><strong>Status:</strong> <span id="modal-status"></span></p>
        <p><strong>Bio:</strong> <span id="modal-bio"></span></p>
        <p><strong>Date of Birth:</strong> <span id="modal-dob"></span></p>
       
      </div>
    </div>
  </div>
</div>




  <script src="assets/jquery.js"></script>
  
  <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>

  <script>

    $(document).ready(function(){

       
      $('#search-users').on('keyup', function(){
        let keyword = $(this).val().trim();

        if(keyword === ''){
            $('#members-table-ajax').addClass('d-none');
            $('#members-table-original').removeClass('d-none');
            return;
        }

        $.ajax({
            url: 'process/process_searchMembers.php',
            method: 'POST',
            data: { keyword: keyword },
            dataType: 'json',
            success: function(members){
                let tbody = '';
                if(members.length === 0){
                    tbody = `
                        <tr>
                          <td colspan="9" class="text-center text-light">
                            No results found
                          </td>
                        </tr>
                    `;
                }else{
                    let sn = 1;
                    
                    members.forEach(function(member){

                       // Check if profile picture exists
                      let profilePic = member.member_avatar_url 
                        ? `<img src="../uploads/dp/${member.member_avatar_url}" class="rounded-circle" alt="User" style="width:40px; height:40px; cursor:pointer;">`
                        : `<img src="../uploads/dp/burb1848388484.webp" class="rounded-circle" alt="User" style="width:40px; height:40px"; cursor:pointer;>`;

                      let status_badge = member.membership_status == 'active' ? 'bg-success' : 'bg-danger';
                      
                      tbody += `
                          <tr>
                          <td>${sn++}</td>
                          <td>${profilePic} ${member.member_username}</td>
                          <td>${member.member_fullname}</td>
                          <td>${member.member_email}</td>
                          <td><span class="badge ${status_badge}" data-id="member_status_${member.member_id}">${member.membership_status}</span> </td>
                          
                          <td>${member.membership_joined_at}</td>
                          <td>
                            <button class="btn btn-action btn-view" data-id="${member.member_id}"><i class="fa-solid fa-eye"></i> View</button>
                      <button class="btn btn-action btn-activate" data-id="${member.member_id}" data-status="${member.membership_status}"><i class="fa-solid fa-person"> </i> Activate</button>
                      <button class="btn btn-action btn-suspend" data-id="${member.member_id}" data-status="${member.membership_status}" ><i class="fa-solid fa-ban"></i> Suspend</button>
                          </td>
                        </tr>
                      `; 
                    });
                }

              

              // Inject results
              $('#members-table-ajax tbody').html(tbody);

              // Show AJAX table, hide original
              $('#members-table-original').addClass('d-none');
              $('#members-table-ajax').removeClass('d-none');
              }, 

            error: function(xhr){
              console.log(xhr.responseText); 
            }
            });
        });

        
    $(document).on("click", ".btn-activate", function() {
        let memberId = $(this).data("id");
        let status = $(this).data("status");

        if (status === "active") {
            alert("Member is already active!");
            return;
        }

        $.ajax({
            url: "process/process_activate_member.php",
            type: "POST",
            data: { id: memberId },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    alert("Member activated successfully!");
                    location.reload();
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function(xhr, status, error) {
                alert("AJAX request failed: " + error);
            }
        });
    });



         // Handle view button click
    $(document).on('click', '.btn-view', function() {
      let memberId = $(this).data('id');
      loadMembers(memberId);

      function loadMembers(memberId) {
        
        $.ajax({
          url: 'process/process_getMember.php',
          method: 'POST',
          data: { id: memberId },
          dataType: 'json',
          success: function(member) {
            if(member) {
              $('#modal-name').text(member.member_fullname);
              $('#modal-email').text(member.member_email);
              $('#modal-status').text(member.member_status);
              $('#modal-bio').text(member.member_bio || 'N/A');
              $('#modal-dob').text(member.member_dob || 'N/A');
              

              // Show modal
              $('#memberModal').modal('show');
            }
          },
          error: function(xhr) {
            console.log(xhr.responseText);
          }
        });
      }

    });





$(document).on('click', '.btn-suspend', function() {
  let memberId = $(this).data('id');
  let status = $(this).data("status");

  if (status === "inactive") {
    alert("Member is already suspended!");
    return;
  }

  if(confirm("Are you sure you want to suspend this member?")) {
    $.ajax({
      url: 'process/process_suspendMember.php',
      method: 'POST',
      data: { id: memberId },
      dataType: 'json',
      success: function(response) {
        if(response.status === 'success') {
          alert('Member suspended successfully!');
          location.reload();
          
        } else {
          alert('Failed to suspend member.');
        }
      },
      error: function(xhr) {
        console.log(xhr.responseText);
      }
    });
  }
});











      }
     
    )


  </script>

 




  <?php require_once "partials/footer.php" ?>
  




  

  
