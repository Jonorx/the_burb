<?php

require_once "classes/Moderator.php";

$m = new Moderator;

$details = $m->getCurrentModerator($_SESSION['moderator_online']);



?>
<?php require_once "partials/alert.php"; ?>
<!-- Header -->
    <div class="header"> 
      <div class="profile">
        
        <?php if(empty($details['moderator_avatar_url'])) : ?>
          <img src="uploads/burb1848388484.webp" 
     alt="Profile Pic" 
     class="rounded-circle" 
     style="width:40px; height:40px; cursor:pointer;" 
     data-bs-toggle="modal" data-bs-target="#profilePicModal">
        <?php else: ?>
          <img src="uploads/<?php echo $details['moderator_avatar_url'] ?>"
     alt="Profile Pic" 
     class="rounded-circle" 
     style="width:40px; height:40px; cursor:pointer;" 
     data-bs-toggle="modal" data-bs-target="#profilePicModal">
          
        <?php endif; ?>
        
        <span><?php echo $details['moderator_fullname'] ?></span>
      </div>
    </div>

<!-- Profile Pic Modal -->
<div class="modal fade" id="profilePicModal" tabindex="-1" aria-hidden="true" data-bs-theme="dark">
  <div class="modal-dialog">
    <div class="modal-content" style="background-color:#101929; color:#f8fafc;">
      <div class="modal-header">
        <h5 class="modal-title">Change Profile Picture</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="process/process_update_profilepic.php" method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="profile_pic" class="form-label">Upload New Picture</label>
            <input type="file" name="profile_pic" id="profile_pic" class="form-control" accept="image/*" required>
            <img id="preview" src="#" alt="Preview" class="mt-3" style="max-width:100%; display:none;">
          </div>
          <button type="submit" class="btn btn-light text-dark">Update Picture</button>
        </form>
      </div>
    </div>
  </div>
</div>



<script>
  document.getElementById('profile_pic').addEventListener('change', function(e){
      const file = e.target.files[0];
      if(file){
          const reader = new FileReader();
          reader.onload = function(ev){
              const preview = document.getElementById('preview');
              preview.src = ev.target.result;
              preview.style.display = 'block';
          }
          reader.readAsDataURL(file);
      }
  });
</script>
