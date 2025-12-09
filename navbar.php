<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark px-4" style="background: linear-gradient(to right, #0f2027, #203a43, #2c5364);">
  <a class="navbar-brand fw-bold" href="dashboard.php">IMS</a>

  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon" style="border-radius: 5px; background-color: rgba(255,255,255,0.3); padding: 2px;"></span>
  </button>

  <div class="collapse navbar-collapse" id="navMenu">
    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      <li class="nav-item">
        <a class="nav-link <?php if($current_page=='dashboard.php') echo 'active'; ?>" href="dashboard.php">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?php if($current_page=='records.php') echo 'active'; ?>" href="records.php">Records</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?php if($current_page=='add-item.php') echo 'active'; ?>" href="add-item.php">Add New</a>
      </li>
    </ul>
    <a href="login.php" class="btn btn-outline-light rounded-pill">Logout</a>
  </div>
</nav>

<style>
  .navbar-nav .nav-link {
    transition: all 0.3s ease;
    border-radius: 8px;
    padding: 5px 10px;
    position: relative;
  }

  .navbar-nav .nav-link:hover {
    background-color: rgba(255,255,255,0.2);
    color: #ffffff;
  }

  .navbar-nav .nav-link.active::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    width: 100%;
    background-color: #ffffff; 
    border-radius: 2px;
  }

  .btn-outline-light {
    border: 1px solid #ffffff;
    transition: all 0.3s ease;
  }

  .btn-outline-light:hover {
    background-color: #ffffff;
    color: #203a43;
    border-color: #ffffff;
  }
</style>
