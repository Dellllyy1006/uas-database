<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #0d6efd; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
  <div class="container">

    <a class="navbar-brand fw-bold text-white" href="index.php">
      <i class="bi bi-mortarboard-fill"></i> Uas database
    </a>

    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <!-- Menu Kampus -->
        <li class="nav-item">
          <a class="nav-link text-white px-3" 
             style="transition: 0.3s;" 
             onmouseover="this.style.backgroundColor='#0b5ed7'" 
             onmouseout="this.style.backgroundColor='transparent'"
             href="<?php echo $base_url?>">
            Data Kampus
          </a>
        </li>

        <!-- Menu Prodi -->
        <li class="nav-item">
          <a class="nav-link text-white px-3"
             style="transition: 0.3s;"
             onmouseover="this.style.backgroundColor='#0b5ed7'"
             onmouseout="this.style.backgroundColor='transparent'"
             href="<?php echo $base_url?>/prodi/index.php">
            Data Prodi
          </a>
        </li>

        <!-- Menu Profile -->
        <li class="nav-item">
          <a class="nav-link text-white px-3"
             style="transition: 0.3s;"
             onmouseover="this.style.backgroundColor='#0b5ed7'"
             onmouseout="this.style.backgroundColor='transparent'"
             href="<?php echo $base_url?>/profile/index.php">
            Profile Mahasiswa
          </a>
        </li>

      </ul>
    </div>

  </div>
</nav>
