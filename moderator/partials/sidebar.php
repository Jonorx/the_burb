<!-- Sidebar -->
  <div class="sidebar">
    <h4 class="px-3">Burb</h4>
    <nav class="nav flex-column">
      <a class="nav-link <?php echo $pageKey=="Home" ? "active" : "" ?>" href="index.php"><i class="fa-solid fa-home"></i> Home </a>
      <a class="nav-link <?php echo $pageKey=="content_management" ? "active" : "" ?>" href="content_management.php"><i class="fa-solid fa-file-lines"></i> Content Management</a>
      <a class="nav-link <?php echo $pageKey=="member_management" ? "active" : "" ?>" href="member_management.php"><i class="fa-solid fa-users"></i> Member Management</a>
      <a class="nav-link <?php echo $pageKey=="community_management" ? "active" : "" ?>" href="community_management.php"><i class="fa-solid fa-igloo"></i> Community Management</a>
      <a class="nav-link <?php echo $pageKey=="event_management" ? "active" : "" ?>" href="event_management.php"><i class="fa-solid fa-calendar-check"></i> Event Management</a>
      <a class="nav-link <?php echo $pageKey=="reports_management" ? "active" : "" ?>" href="reports_management.php"><i class="fa-solid fa-chart-pie"></i> Reports Management</a>
      
      <a class="nav-link" href="process/process_logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
    </nav>
  </div>