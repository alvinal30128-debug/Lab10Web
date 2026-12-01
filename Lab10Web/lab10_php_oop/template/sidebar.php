<?php $aktif = $routeKey ?? ''; ?>
<nav>
    <h3>Artikel</h3>
    <a href="<?php echo e(url('artikel/index')); ?>" class="<?php echo $aktif === 'artikel/index' ? 'active' : ''; ?>">Daftar Artikel</a>
    <a href="<?php echo e(url('artikel/tambah')); ?>" class="<?php echo $aktif === 'artikel/tambah' ? 'active' : ''; ?>">Tambah Artikel</a>
    <h3>Pengguna</h3>
    <a href="<?php echo e(url('user/index')); ?>" class="<?php echo $aktif === 'user/index' ? 'active' : ''; ?>">Daftar Pengguna</a>
    <a href="<?php echo e(url('user/tambah')); ?>" class="<?php echo $aktif === 'user/tambah' ? 'active' : ''; ?>">Tambah Pengguna</a>
</nav>
