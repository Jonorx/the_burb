<?php 

session_start();

$pageTitle = "Moderator Reports Management";

$pageKey = "reports_management";


require_once "moderator_guard.php";
require_once "community_guard.php";
require_once "classes/Moderator.php";

$m = new Moderator;


$reports = $m->getAllReportsInCommunity($_SESSION['current_community']);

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
      <h1 class="fw-bold text-light">📊 Report Management</h1>
      <p class="text-secondary">Review and manage all reports in your community.</p>
    </div>

    <!-- User Reports -->
    <div class="card p-4">
      <h2><i class="fa-solid fa-user-shield me-2"></i> Member Reports</h2>
      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Subject</th>
              <th>Type</th>
              <th>Reported by</th>
              <th>Reason</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $sn = 1; ?>
                <?php foreach($reports as $r) : ?>
                    <tr>
                      <td><?php echo $sn++ ?></td>
                      <td><?php echo ($r['report_target_type']=='post') ? $r['post_content'] : $r['comment_content']; ?> </td>
                      
                      <td><?php echo $r['report_target_type'] ?></td>
                      <td><?php echo $r['member_fullname'] ?></td>
                      <td><?php echo $r['report_reason'] ?></td>
                      
                       <?php if($r['report_status']=='pending'): ?>
                            <td><span class="badge status-badge 
                  <?php echo $r['report_status'] === 'resolved' ? 'bg-success' : 'bg-danger'; ?>"
                  id="status-<?php echo $r['report_id']; ?>">
                  <?php echo ucfirst($r['report_status']); ?>
                </span></td>
                 <?php else: ?>
                              <td><span class="badge status-badge 
                  <?php echo $r['report_status'] === 'resolved' ? 'bg-success' : 'bg-danger'; ?>"
                  id="status-<?php echo $r['report_id']; ?>">
                  <?php echo ucfirst($r['report_status']); ?>
                </span></td>
              <?php endif; ?>
                      
                      
                      <td><?php echo $r['report_created_at'] ?></td>
                      <td>
                        <button class="btn btn-action btn-status" data-report="<?php echo $r['report_id']  ?>"><i class="fa-solid fa-toggle-on"></i> Change Status</button>
                     
                        <button class="btn btn-action btn-delete" data-report="<?php echo $r['report_id']  ?>"><i class="fa-solid fa-trash"></i> Delete</button>
                      </td>
                    </tr>
                <?php endforeach ?>
            
            
          </tbody>
        </table>
      </div>
    </div>

    
  </div>
    </div>

  </div>

  
  <script src="assets/jquery.js"></script>
  
  <script src="assets/bootstrap/js/bootstrap.bundle.js"></script>

  <script>

    $(document).ready(function(){

       // Delete event
    $(".btn-delete").on("click", function(){
       let eventId = $(this).data("report");
        if(confirm("Are you sure you want to delete this report?")){
            $.ajax({
                url: "process/process_delete_report.php",
                type: "POST",
                data: { id: eventId },
                dataType: "json",
                success: function(response){
                    if(response.status === "success"){
                        alert("Report deleted successfully!");
                        location.reload();
                    } else {
                        alert("Error: " + response.message);
                    }
                }
            });
        }
    });

    $(document).on('click', '.btn-status', function(){
    const reportId = $(this).data('report');

    $.ajax({
        url: 'process/process_toggle_report_status.php',
        method: 'POST',
        data: { report_id: reportId },
        dataType: 'json',
        success: function(res){
            if(res.success){
                
                const badge = $('#status-' + reportId);
                badge.text(res.new_status.charAt(0).toUpperCase() + res.new_status.slice(1));
                badge.removeClass('bg-success bg-danger')
                     .addClass(res.new_status === 'resolved' ? 'bg-success' : 'bg-danger');
                     //location.reload();
            } else {
                alert(res.error || 'Unable to toggle status');
            }
        },
        error: function(xhr){
            console.error("AJAX Error:", xhr.responseText);
            alert('Something went wrong.');
        }
    });
});

    
   



    })


  </script>

  <?php require_once "partials/footer.php" ?>
  




