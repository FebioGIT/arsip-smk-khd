<header class="main-header">
    <div class="header-logo">
        <img src="../assets/images/logo_smk.jpg" alt="Logo SMK" class="logo-header">
        <h1>Sistem Arsip Surat</h1>
        <p>SMK Ki Hajar Dewantara</p>
    </div>
    <nav class="main-nav">
        <ul>
            <li><span>Halo, <?php echo htmlspecialchars($_SESSION["nama"]); ?> (<?php echo htmlspecialchars(ucfirst($_SESSION["role"])); ?>)</span></li>
            <li><a href="../logout.php" class="btn-logout">Logout</a></li>
        </ul>
    </nav>
</header>