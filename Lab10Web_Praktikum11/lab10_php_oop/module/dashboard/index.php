<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <b><?php echo e($user["nama"]); ?></b>.</p>
<table class="data" style="max-width:420px">
    <tr><th style="width:110px">Email</th><td><?php echo e($user["email"]); ?></td></tr>
    <tr><th>Role</th><td><span class="badge badge-<?php echo $user["role"] === "admin" ? "publish" : "draft"; ?>"><?php echo e($user["role"]); ?></span></td></tr>
    <tr><th>Total artikel</th><td><?php echo (int)$db->count("artikel"); ?></td></tr>
</table>
<p style="margin-top:16px">
    <a class="btn" href="<?php echo e(url('artikel/index')); ?>">Kelola Artikel</a>
    <a class="btn btn-bahaya" href="<?php echo e(url('auth/logout')); ?>">Logout</a>
</p>
