<?php if(isset($_SESSION['errormsg'])){ ?>
  <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
    <i class="fa-solid fa-triangle-exclamation me-2"></i>
    <div>
      <?php echo $_SESSION['errormsg']; unset($_SESSION['errormsg']); ?>
    </div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php } ?>

<?php if(isset($_SESSION['msg'])){ ?>
  <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
    <i class="fa-solid fa-circle-check me-2"></i>
    <div>
      <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
    </div>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php } ?>
