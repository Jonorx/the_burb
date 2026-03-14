<?php 

session_start();

require_once "moderator_guard.php";
require_once "community_guard.php";
require_once "classes/Moderator.php";

$pageTitle = "Moderator dashboard";

$pageKey = "Home";

$m = new Moderator;

$currentComId = $_SESSION['current_community'];

$community=$m->getCommunityInfo($currentComId);

?>

<?php require_once "partials/header.php" ?> 

<?php require_once "partials/sidebar.php" ?>

  <!-- Content Area -->
  <div class="content">
    <?php require_once "partials/navbar.php" ?>

    <!-- Main Dashboard Content -->
    <div class="main">
      <h2 class="text-light">Welcome to the Moderator Dashboard</h2>
      <p class="text-secondary">Select a section from the sidebar to manage your community.</p>

          <!-- Moderator Welcome Card -->
          <div class="community-card mt-5">
   <?php if(empty($community['community_profile_url'])): ?>
      <img src="../uploads/community/people-team-group-icon-leader-vector.jpg" class="community-image" alt="Community Logo">
   <?php else: ?>
      <img src="../uploads/community/<?php echo $community['community_profile_url']; ?>" class="community-image" alt="Community Logo">
   <?php endif; ?>
  
   <h3 class="community-title me-2"><?php echo $community['community_name']; ?></h3>
   <small>(<?php echo $community['member_count']; ?> members)</small>
   <p><?php echo isset($community['community_description']) ? $community['community_description'] : 'No description yet' ?></p>
</div>

      

    </div>



  </div>

  <?php require_once "partials/footer.php" ?>
  
