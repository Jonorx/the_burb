<?php 

session_start();

$pageTitle = "Moderator Event Management";

$pageKey = "event_management";

require_once "moderator_guard.php";
require_once "community_guard.php";
require_once "classes/Moderator.php";

$m = new Moderator;

$events = $m->getEventsByCommunity($_SESSION['current_community']);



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
          <button class="btn btn-create btn-lg" data-bs-toggle="modal" data-bs-target="#createEventModal">
        <i class="fa-solid fa-plus me-2"></i>Create New Event
      </button>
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
                  <th>Location</th>
                  <th>Description</th>
                  <th>Date</th>
                  <th>Time</th>
                 
                  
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
                      <td><?php echo $e['event_location']; ?></td>
                  <td><?php echo $e['event_description']; ?></td>
                  <td><?php echo $e['event_date']; ?></td>
                  <td><?php echo $e['event_time']; ?></td>
                   
                  
                  
                  <?php if($e['event_status']=='active'): ?>
                <td><span class="badge bg-success"  data-id="event_status_<?php echo $e['event_id']; ?>">Active</span></td>
                <?php else: ?>
                <td><span class="badge bg-danger" data-id="event_status_<?php echo $e['event_id']; ?>">Inactive</span></td>
                <?php endif; ?>
                  <td>

                      <!-- <button class="btn btn-action btn-info btn-sm view-attendees-btn"
        data-event-id="<?php //echo $e['event_id']; ?>"><i class="fa-solid fa-eye"></i> 
    Attendees
</button> -->

                    
                      <button class="btn btn-action btn-status toggle-event-status-btn" data-id="<?php echo $e['event_id']; ?>" data-status="<?php echo $e['event_status'] === 'active' ? 'Deactivate' : 'Activate' ?>"><i class="fa-solid fa-toggle-on"></i> Status</button>
                    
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

  

<!-- Edit Event Modal --> 
 <div class="modal fade" id="editEventModal" tabindex="-1" aria-hidden="true" aria-labelledby="editEventModalLabel" data-bs-theme="dark">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editEventModalLabel">Edit Event</h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="editEventForm" enctype="multipart/form-data">
          <input type="hidden" id="edit_event_id" name="event_id">

          <div class="mb-3">
            <label>Title</label>
            <input type="text" name="event_title" class="form-control">
          </div>

          <div class="mb-3">
            <label>Description</label>
            <textarea name="event_description" class="form-control"></textarea>
          </div>

          <div class="mb-3">
            <label>Location</label>
            <input type="text" name="event_location" class="form-control">
          </div>

          <div class="mb-3">
            <label>Date</label>
            <input type="date" name="event_date" class="form-control">
          </div>

          <div class="mb-3">
            <label>Time</label>
            <input type="time" name="event_time" class="form-control">
          </div>

          <div class="mb-3">
            <label>Event Image</label>
            <input type="file" name="event_image" class="form-control">
          </div>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </form>
      </div>

    
    </div>
  </div>
</div>


  
  <!-- Attendees Modal -->
<div class="modal fade" id="attendeesModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Event Attendees</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Full Name</th>
              <th>Email</th>
              <th>Registered At</th>
            </tr>
          </thead>
          <tbody id="attendeesTableBody">
            <!-- Filled by AJAX -->
          </tbody>
        </table>

        <div id="noAttendeesMessage" class="text-center text-muted d-none">
          No attendees found for this event.
        </div>
      </div>

    </div>
  </div>
</div>




  
<script src="assets/jquery.js"></script>
<script src="assets/bootstrap/js/bootstrap.bundle.js"></script>


<script>
  $(document).ready(function(){
    
    //create event
    $(document).on("submit", "#createEventForm", function(e){
      e.preventDefault();

      let formData = new FormData(this); 

      $.ajax({
          url: "process/process_create_event.php",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          dataType: "json",
          success: function(response){
              console.log(response);
              if(response.status === "success"){
                  alert("Event created successfully!");
                  $("#createEventModal").modal("hide");
                  location.reload();
              } else {
                  alert("Error: " + response.message);
              }
          },
          error: function(xhr, status, error){
              console.log(xhr.responseText);
              alert("An error occurred while creating the event.");
          }
      });
    });

//    $(document).on("click", ".btn-edit", function () {
//     let eventId = $(this).data("event");
//     $("#edit_event_id").val(eventId);

//     $.ajax({
//         url: "process/process_get_event.php",
//         type: "POST",
//         data: { id: eventId },
//         dataType: "json",
//         success: function(data){
//         if (!data || data.error) {
//             console.log("Invalid response:", data);
//             return;
//         }
//         $("input[name='event_title']").val(data.title);
//         $("textarea[name='event_description']").val(data.description);
//         $("input[name='event_location']").val(data.location);
//         $("input[name='event_date']").val(data.date);
//         $("input[name='event_time']").val(data.time);
//         },
//         error: function(xhr){
//             console.log("AJAX ERROR:", xhr.responseText);
//         }

//     });
// });



// $(document).on("click", ".view-attendees-btn", function () {
//   console.log("Button clicked")
//     let eventId = $(this).data("event-id");

//     $.post("process/process_get_attendees.php", { event_id: eventId }, function (res) {

//          console.log("AJAX response:", res);

//         let tbody = $("#attendeesTableBody");
//         let noMsg = $("#noAttendeesMessage");

//         tbody.empty();

//         if (res.success && res.attendees.length > 0) {
//             noMsg.addClass("d-none");

//             res.attendees.forEach(a => {
//                 tbody.append(`
//                     <tr>
//                         <td>${a.member_fullname}</td>
//                         <td>${a.member_email}</td>
//                         <td>${a.registered_at}</td>
//                     </tr>
//                 `);
//             });

//         } else {
//             noMsg.removeClass("d-none");
//         }

//         console.log("Opening modal now...");
//        new bootstrap.Modal(document.getElementById("attendeesModal")).show();
//        // $("#attendeesModal").modal("show");



//     }, "json");
// });



 // toggle event status
 $(document).on('click', '.toggle-event-status-btn', function(){
    let eventId = $(this).data('id');
    let button = $(this);

    $.post('process/process_toggle_event_status.php', { event_id: eventId }, function(res){
        if(res.success){

            let status = res.new_status.toLowerCase();

            button.text(status === 'active' ? 'Deactivate' : 'Activate');

            button.removeClass('btn-danger btn-success')
                  .addClass(status === 'active' ? 'btn-danger' : 'btn-success');

            button.closest('tr').find('td:nth-child(7)').text(status);
            location.reload();

        } else {
            alert("Failed to toggle status.");
        }
    }, 'json');
});
      


//     $(document).on("submit", "#editEventForm", function(e){
//     e.preventDefault();

//     let formData = new FormData(this);

//     $.ajax({
//         url: "process/process_edit_event.php",
//         type: "POST",
//         data: formData,
//         processData: false,
//         contentType: false,
//         dataType: "json",
//         success: function(response){
//             console.log(response);

//             if(response.status === "success"){
//                 alert("Event updated successfully!");
//                 $("#editEventModal").modal("hide");
//                 location.reload();
//             } else {
//                 alert("Error: " + response.message);
//             }
//         },
//         error: function(xhr, status, error){
//             console.log(xhr.responseText);
//             alert("An error occurred while updating the event.");
//         }
//     });
// });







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
  




