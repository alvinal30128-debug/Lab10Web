<?php $aktif = $routeKey ?? ''; ?>
<nav>
<?php if (Auth::check()): ?>
    <div class="info-user">Masuk sebagai<br><b><?php echo e(Auth::user()["nama"]); ?></b>
        <span class="badge badge-<?php echo Auth::hasRole('admin') ? 'publish' : 'draft'; ?>"><?php echo e(Auth::user()["role"]); ?></span></div>
    <a href="<?php echo e(url('dashboard/index')); ?>" class="<?php echo $aktif === 'dashboard/index' ? 'active' : ''; ?>">Dashboard</a>
    <h3>Artikel</h3>
    <a href="<?php echo e(url('artikel/index')); ?>" class="<?php echo $aktif === 'artikel/index' ? 'active' : ''; ?>">Daftar Artikel</a>
    <a href="<?php echo e(url('artikel/tambah')); ?>" class="<?php echo $aktif === 'artikel/tambah' ? 'active' : ''; ?>">Tambah Artikel</a>
    <?php if (Auth::hasRole('admin')): ?>
    <h3>Admin</h3>
    <a href="<?php echo e(url('admin/kelola')); ?>" class="<?php echo $aktif === 'admin/kelola' ? 'active' : ''; ?>">Kelola Pengguna</a>
    <a href="<?php echo e(url('user/index')); ?>" class="<?php echo $aktif === 'user/index' ? 'active' : ''; ?>">CRUD Pengguna</a>
    <a href="<?php echo e(url('user/tambah')); ?>" class="<?php echo $aktif === 'user/tambah' ? 'active' : ''; ?>">Tambah Pengguna</a>
    <?php endif; ?>
    <h3>Akun</h3>
    <a href="<?php echo e(url('auth/logout')); ?>">Logout</a>
<?php else: ?>
    <h3>Artikel</h3>
    <a href="<?php echo e(url('artikel/index')); ?>" class="<?php echo $aktif === 'artikel/index' ? 'active' : ''; ?>">Daftar Artikel</a>
    <h3>Akun</h3>
    <a href="<?php echo e(url('auth/login')); ?>" class="<?php echo $aktif === 'auth/login' ? 'active' : ''; ?>">Login</a>
    <a href="<?php echo e(url('auth/register')); ?>" class="<?php echo $aktif === 'auth/register' ? 'active' : ''; ?>">Registrasi</a>
<?php endif; ?>
</nav>
