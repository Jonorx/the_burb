<?php 


$pageTitle = "Superadmin Event Management";

$pageKey = "event_management";

require_once "classes/SuperAdmin.php";

$m = new SuperAdmin;

$events = $m->getAllEvents();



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
          <h1 class="fw-bold text-light">🎉 Event Management</h1>
          <p class="text-secondary">Manage all events with full administrative control.</p>
          
        </div>

        <!-- Event Management Table -->
        <div class="card p-4">
          <h2><i class="fa-solid fa-calendar-check me-2"></i> Events</h2>
          <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Event</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Location</th>
                  <th>Community</th>
                  <th>Description</th>
                  <th>Status</th>
                  
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php $sn=1; ?>
                <?php foreach($events as $e) : ?>
                <tr>
                  <td><?php echo $sn++; ?></td>
                  <td> 
                    <?php if(!empty($e['event_image'])) : ?> 
                        <img src="../uploads/event/<?php echo $e['event_image'] ?>"  alt="event img" 
                          class="rounded-circle" 
                          style="width:40px; height:40px; cursor:pointer;">
                        <?php else: ?>
                      <img src="../uploads/event/no_event_image.webp"  alt="event img" 
                          class="rounded-circle" 
                          style="width:40px; height:40px; cursor:pointer;">
                      <?php endif; ?>
                      <?php echo $e['event_title']; ?></td>
                  <td><?php echo $e['event_date']; ?></td>
                  <td><?php echo $e['event_time']; ?></td>
                  <td><?php echo $e['event_location']; ?></td>
                  <td><?php echo $e['community_name']; ?></td>
                  <td><?php echo $e['event_description']; ?></td>
                     <?php if($e['event_status']=='active'): ?>
                <td><span class="badge bg-success"  data-id="event_status_<?php echo $e['event_id']; ?>">Active</span></td>
                <?php else: ?>
                <td><span class="badge bg-danger" data-id="event_status_<?php echo $e['event_id']; ?>">Inactive</span></td>
                <?php endif; ?>
                  
                  
                  
                  <td>
                    
                  
                    
                    <button class="btn btn-action btn-delete" data-id="<?php echo $e['event_id']; ?>" data-event="<?php echo $e['event_id']; ?>"><i class="fa-solid fa-trash"></i> Delete</button>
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

  <!-- Create Event Modal -->
  <div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true" data-bs-theme="dark">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-dark text-light">
        <div class="modal-header">
          <h5 class="modal-title" id="createEventModalLabel"><i class="fa-solid fa-plus me-2"></i>Create New Event</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form class="text-light p-3 rounded" id="createEventForm" enctype="multipart/form-data">
              <!-- Event Title -->
              <div class="mb-3">
                <label for="event_title" class="form-label">Event Title</label>
                <input type="text" class="form-control bg-secondary text-light border-0" id="event_title" name="event_title" placeholder="Enter event title">
              </div>

              <!-- Event Description -->
              <div class="mb-3">
                <label for="event_description" class="form-label">Event Description</label>
                <textarea class="form-control bg-secondary text-light border-0" id="event_description" name="event_description" rows="3" placeholder="Enter event description"></textarea>
              </div>

              <!-- Event Location -->
              <div class="mb-3">
                <label for="event_location" class="form-label">Event Location</label>
                <input type="text" class="form-control bg-secondary text-light border-0" id="event_location" name="event_location" placeholder="Enter event location">
              </div>

            <!-- Event Date -->
            <div class="mb-3">
              <label for="event_date" class="form-label">Event Date</label>
              <input type="date" class="form-control bg-secondary text-light border-0" id="event_date" name="event_date">
            </div>

            <!-- Event Time -->
            <div class="mb-3">
              <label for="event_time" class="form-label">Event Time</label>
              <input type="time" class="form-control bg-secondary text-light border-0" id="event_time" name="event_time">
            </div>
            
            <!-- Event Image -->
            <div class="mb-3">
              <label for="event_image" class="form-label">Event Image</label>
              <input type="file" class="form-control" id="event_image" name="event_image">
            </div>
                <button type="submit" class="btn btn-create">Create Event</button>
          </form>
        
      </div>
    </div>
  </div>


  
  <!-- Attendees Modal -->
<div class="modal fade" id="attendeesModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" data-bs-theme="dark">
    <div class="modal-content text-light">
      
      <!-- Header with count badge -->
      <div class="modal-header">
        <h5 class="modal-title">
          Event Attendees 
          <span id="attendeesCount" class="badge bg-info ms-2">0</span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      
      <!-- Body with attendees list -->
      <div class="modal-body">
        <ul id="attendeesList" class="list-group">
          <!-- Attendees will be injected here -->
        </ul>
      </div>
      
      <!-- my footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
       let eventId = $(this).data("event");
        if(confirm("Are you sure you want to delete this event?")){
            $.ajax({
                url: "process/process_delete_event.php",
                type: "POST",
                data: { id: eventId },
                dataType: "json",
                success: function(response){
                    if(response.status === "success"){
                        alert("Event deleted successfully!");
                        $("#editEventModal").modal("hide");
                        location.reload();
                    } else {
                        alert("Error: " + response.message);
                    }
                }
            });
        }
    });

});

</script>


  <?php require_once "partials/footer.php" ?>
  




