<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Sales</title>
  <?php include 'links.php' ?>
</head>

<body class="crm_body_bg">

  <!-- side bar -->
  <?php include 'header.php' ?>
  <!-- navbar -->
  <?php include 'menu.php' ?>
  <!-- Alert -->
  <?php
  include 'function.php';
     if (!empty($_SESSION['errors'])): ?>
    <div class="alert alert-danger">
      <?php foreach ($_SESSION['errors'] as $e): ?>
        <div><?= $e; ?></div>
      <?php endforeach;
      ?>
    </div>
    <?php unset($_SESSION['errors']);  // Clear errors after displaying ?>
  <?php endif; ?>
    <?php if (isset($_SESSION['exe'])): ?>
         <div class="alert alert-success">
        <div><?= $_SESSION['exe'] ?></div>
    <?php unset($_SESSION['exe']);  // Clear errors after displaying ?>
    </div>
        <?php  endif; ?>
        
  <!-- form  -->
  <h3 class="m-3">Form row</h3>
  <div class="white_card_body">
    <div class="card-body">
      <form action="function.php" method="post">
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label" for="inputEmail4">Catogery Name</label>
            <input type="text" name="Catogery-Name" class="form-control" id="inputEmail4" placeholder="Name">
          </div>
          <div class=" col-md-6">
            <label class="form-label" for="inputPassword4">Meta Title</label>
            <input type="text" name="Meta-Title" class="form-control" id="inputPassword4" placeholder="Meta Title">
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label" for="inputEmail4">Meta Keyword</label>
            <input type="text" name="Meta-Keyword" class="form-control" id="inputEmail4" placeholder="Meta Keyword">
          </div>
          <div class=" col-md-6">
            <label class="form-label" for="inputPassword4">Meta Description</label>
            <input type="text" name="Meta-Description" class="form-control" id="inputPassword4" placeholder="Meta Description">
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="inputState">State</label>
          <select id="inputState" name="status" class="form-control">
            <option selected>Choose...</option>
            <option value="1">Active</option>
            <option value="0">De-Active</option>
          </select>
        </div>
        <button type="submit" name="cat-bt" class="btn btn-primary">Sign in</button>
      </form>
    </div>
  </div>

  <!-- footer + Links -->
  <?php include 'footer.php' ?>