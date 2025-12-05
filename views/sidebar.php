<aside class="main-sidebar">
    <nav>
        <ul>
            <?php
            // Mendapatkan path URL saat ini relatif dari root dokumen
            // Contoh: /arsip-smk-kihajar-dewantara/admin/dashboard.php
            $current_path = $_SERVER['REQUEST_URI'];
            $script_name = basename($_SERVER['PHP_SELF']);
            $script_dir = basename(dirname($_SERVER['PHP_SELF']));

            function is_active($target_path, $current_path) {
                // Untuk mencocokkan path lengkap atau sebagian
                return strpos($current_path, $target_path) !== false;
            }

            // Peran Admin atau TU
            if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'tu') : ?>
                <li><a href="../admin/dashboard.php" class="<?php echo (is_active('/admin/dashboard.php', $current_path) ? 'active' : ''); ?>">Dashboard</a></li>
                <li><a href="../admin/surat_masuk.php" class="<?php echo (is_active('/admin/surat_masuk.php', $current_path) ? 'active' : ''); ?>">Surat Masuk</a></li>
                <li><a href="../admin/surat_keluar.php" class="<?php echo (is_active('/admin/surat_keluar.php', $current_path) ? 'active' : ''); ?>">Surat Keluar</a></li>
                <li><a href="../admin/users.php" class="<?php echo (is_active('/admin/users.php', $current_path) ? 'active' : ''); ?>">Manajemen Pengguna</a></li>
                <li><a href="../admin/kategori.php" class="<?php echo (is_active('/admin/kategori.php', $current_path) ? 'active' : ''); ?>">Kategori Surat</a></li>
                <li><a href="../admin/log_aktivitas.php" class="<?php echo (is_active('/admin/log_aktivitas.php', $current_path) ? 'active' : ''); ?>">Log Aktivitas</a></li>
            <?php 
            // Peran Kepala Sekolah
            elseif ($_SESSION['role'] == 'kepala_sekolah') : ?>
                <li><a href="../kepsek/dashboard.php" class="<?php echo (is_active('/kepsek/dashboard.php', $current_path) ? 'active' : ''); ?>">Dashboard</a></li>
                <li><a href="../kepsek/disposisi.php" class="<?php echo (is_active('/kepsek/disposisi.php', $current_path) ? 'active' : ''); ?>">Kelola Disposisi</a></li>
                <li><a href="../kepsek/laporan.php" class="<?php echo (is_active('/kepsek/laporan.php', $current_path) ? 'active' : ''); ?>">Lihat Laporan</a></li>
                <li><a href="../kepsek/view_surat_masuk.php" class="<?php echo (is_active('/kepsek/view_surat_masuk.php', $current_path) ? 'active' : ''); ?>">Lihat Surat Masuk</a></li>
                <li><a href="../kepsek/view_surat_keluar.php" class="<?php echo (is_active('/kepsek/view_surat_keluar.php', $current_path) ? 'active' : ''); ?>">Lihat Surat Keluar</a></li>
            <?php 
            // Peran Guru
            elseif ($_SESSION['role'] == 'guru') : ?>
                <li><a href="../guru/dashboard.php" class="<?php echo (is_active('/guru/dashboard.php', $current_path) ? 'active' : ''); ?>">Dashboard</a></li>
                <li><a href="../guru/view_surat_edaran.php" class="<?php echo (is_active('/guru/view_surat_edaran.php', $current_path) ? 'active' : ''); ?>">Surat Edaran & Pengumuman</a></li>
                <li><a href="../guru/disposisi_saya.php" class="<?php echo (is_active('/guru/disposisi_saya.php', $current_path) ? 'active' : ''); ?>">Disposisi Untuk Saya</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>