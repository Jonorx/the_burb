<?php 

$pageTitle = "Superadmin User Management";

$pageKey = "user_management";

require_once "classes/SuperAdmin.php";


$s = new SuperAdmin;

$members = $s->getAllMembers();

$comms = $s->fetch_communities();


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
          <h1 class="fw-bold text-light">👥 User Management</h1>
          <p class="text-secondary">Manage platform users with full administrative control.</p>
        </div>

        <!-- User Management Table -->
        <div class="card p-4">
          <h2><i class="fa-solid fa-users me-2"></i> Users</h2>
          <input type="search" class="form-control mb-2" placeholder="Search users by name, email, or role" data-bs-theme="dark" id="search-users">
          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle" id="members-table-original">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Profile</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Status</th>
                  <th>Community_roles</th>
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

                      <?php if($m['member_status']=='active'): ?>
                    <td><span class="badge bg-success" data-id="member_status_<?php echo $m['member_id'] ?>">Active</span></td>
                    <?php else: ?>
                      <td><span class="badge bg-danger" data-id="member_status_<?php echo $m['member_id'] ?>">Inactive</span></td>
                    <?php endif; ?>

                    <td><?php echo $m['community_roles']; ?></td>

                    <td><?php echo $m['member_created_at']; ?></td>
                    <td>
                      <button class="btn btn-action btn-view" data-id="<?php echo $m['member_id'] ?>"><i class="fa-solid fa-eye"></i> View</button>
                      <button class="btn btn-action btn-edit" data-id="<?php echo $m['member_id'] ?>"><i class="fa-solid fa-pen"></i> Edit</button>
                      <button 
    class="btn btn-action btn-secondary btn-setmod text-light" 
    data-id="<?php echo $m['member_id'] ?>"
><i class="fa-solid fa-gear"></i>
    Set as Moderator
</button>

<?php $communities = $s -> getModeratorCommunities($m['member_id']) ?>


    
    <?php foreach ($communities as $community_id) : ?>
    <button 
        class="btn btn-action btn-danger btn-removemod" 
        data-id="<?php echo $m['member_id'] ?>"
        
        data-community="<?php echo $community_id ?>"
    > <i class="fa-solid fa-trash"></i>
        Remove Moderator
    </button>
  
<?php endforeach; ?>

                      <button 
                    class="btn btn-action btn-activate btn-sm activateMemberBtn"
                    data-id="<?php echo $m['member_id'] ?>"
                    data-status="<?php echo $m['member_status'] ?>"
                > <i class="fa-solid fa-person"></i>
                    Activate
                </button>

                      <button class="btn btn-action btn-suspend" data-id="<?php echo $m['member_id'] ?>" data-status="<?php echo $m['member_status'] ?>"><i class="fa-solid fa-ban"></i> Suspend</button>
                      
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
                  <th>Community_roles</th>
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
        <p><strong>Joined Burb on:</strong> <span id="modal-joined"></span></p>
      </div>
    </div>
  </div>
</div>

<!-- Edit Member Modal -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-hidden="true" data-bs-theme="dark">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title">Edit Member</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="editMemberForm">
          <input type="hidden" id="edit-id" name="id">
          <div class="mb-3">
            <label>Name</label>
            <input type="text" id="edit-fullname" name="fullname" class="form-control">
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" id="edit-email" name="email" class="form-control">
          </div>
          
          <div class="mb-3">
            <label>Status</label>
            <select id="edit-status" name="status" class="form-select">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Bio</label>
            <textarea id="edit-bio" name="bio" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label>Date of Birth</label>
            <input type="date" id="edit-dob" name="dob" class="form-control">
          </div>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</div>


</div>

<div class="modal fade" id="setModModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5 class="modal-title">Assign Moderator</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="setModForm">
          <input type="hidden" id="mod-member-id" name="member_id">

          <div class="mb-3">
            <label>Select Community</label>
            <select id="mod-community" name="community_id" class="form-select">
              <?php foreach($comms as $c): ?>
                <option value="<?php echo $c['community_id'] ?>">
                  <?php echo $c['community_name'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <button class="btn btn-primary w-100">Assign Moderator</button>
        </form>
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

                      let status_badge = member.member_status == 'active' ? 'bg-success' : 'bg-danger';
                      
                      tbody += `
                          <tr>
                          <td>${sn++}</td>
                          <td>${profilePic} ${member.member_username}</td>
                          <td>${member.member_fullname}</td>
                          <td>${member.member_email}</td>
                          <td><span class="badge ${status_badge}" data-id="member_status_${member.member_id}">${member.member_status}</span> </td>
                          <td>${member.community_roles}</td>
                          
                          <td>${member.member_created_at}</td>
                          <td>
                            <button class="btn btn-action btn-view" data-id="${member.member_id}"><i class="fa-solid fa-eye"></i> View</button>
                            <button class="btn btn-action btn-edit" data-id="${member.member_id}"><i class="fa-solid fa-pen"></i> Edit</button>
                            <button 
                    class="btn btn-action btn-activate btn-sm activateMemberBtn"
                    data-id="${member.member_id}"
                    data-status="${member.member_status}"
                > <i class="fa-solid fa-person"></i>
                    Activate
                </button>
                            <button class="btn btn-action btn-suspend" data-id="${member.member_id}" data-status="${member.member_status}"><i class="fa-solid fa-ban"></i> Suspend</button>
                            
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
              $('#modal-joined').text(member.member_created_at);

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

    // Open modal with existing data
$(document).on('click', '.btn-edit', function() {
  let memberId = $(this).data('id');

  $.ajax({
    url: 'process/process_getMember.php',
    method: 'POST',
    data: { id: memberId },
    dataType: 'json',
    success: function(member) {
      $('#edit-id').val(member.member_id);
      $('#edit-fullname').val(member.member_fullname);
      $('#edit-email').val(member.member_email);
     
      $('#edit-status').val(member.member_status);
      $('#edit-bio').val(member.member_bio);
      $('#edit-dob').val(member.member_dob);

      $('#editMemberModal').modal('show');
    }
  });
});

    $('#editMemberForm').on('submit', function(e) {
  e.preventDefault();

  $.ajax({
    url: 'process/process_updateMember.php',
    method: 'POST',
    data: $(this).serialize(),
    dataType: 'json',
    success: function(response) {
      console.log(response); 
      if(response.status === 'success') {
        alert('Member updated successfully!');
        $('#editMemberModal').modal('hide');
        location.reload();
      } else {
        alert('Update failed.');
      }
    },
    error: function(xhr) {
      console.log("AJAX error:", xhr.responseText);
    }
  });
});

$(document).on("click", ".btn-removemod", function () {
    if (!confirm("Are you sure you want to remove this moderator?")) return;

    let member_id = $(this).data("id");
    let community_id = $(this).data("community");

    $.ajax({
        url: "process/process_removeModerator.php",
        method: "POST",
        data: { memberId : member_id, communityId : community_id },
        dataType: "json",
        success: function (res) {
            alert(res.message);
            if (res.status === "success") {
                location.reload();
            }
        }
    });
});


$(document).on("click", ".activateMemberBtn", function () {
    let member_id = $(this).data("id");
    let member_status = $(this).data("status");

    if (member_status === "active") {
      alert("Member already active");
      return; 
    }

    $.post("process/process_activate_member.php", {
        member_id: member_id
    }, function (response) {
        alert(response); 
        location.reload();
    });
});



$(document).on('click', '.btn-suspend', function() {
  let memberId = $(this).data('id');
  let memberStatus = $(this).data('status');

  if (memberStatus === "inactive") {
      alert("Member already suspended");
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

// Open modal
$(document).on("click", ".btn-setmod", function () {
    $("#mod-member-id").val($(this).data("id"));
    $("#setModModal").modal("show");
});

// Submit moderator assignment
$("#setModForm").submit(function (e) {
    e.preventDefault();

    $.ajax({
        url: "process/process_setModerator.php",
        method: "POST",
        data: $(this).serialize(),
        dataType: "json",
        success: function (res) {
            alert(res.message);
            if (res.status === "success") {
                location.reload();
            }
        }
    });
});


// $(document).on('click', '.btn-delete', function() {
//   let memberId = $(this).data('id');

//   if(confirm("Are you sure you want to delete this member? This action cannot be undone.")) {
//     $.ajax({
//       url: 'process/process_deleteMember.php',
//       method: 'POST',
//       data: { id: memberId },
//       dataType: 'json',
//       success: function(response) {
//         if(response.status === 'success') {
//           alert('Member deleted successfully!');
//           location.reload();
//         } else {
//           alert('Failed to delete member.');
//         }
//       },
//       error: function(xhr) {
//         console.log(xhr.responseText);
//       }
//     });
//   }
// });








      }
     
    )


  </script>

 




  <?php require_once "partials/footer.php" ?>
  




  

  
