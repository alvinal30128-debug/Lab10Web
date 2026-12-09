<?php
// Route khusus admin. Router sudah memeriksa role lewat Auth::requireRole("admin");
// dipanggil lagi di sini sebagai lapisan pertahanan kedua.
Auth::requireRole("admin");
$users = $db->fetchAll("SELECT id, nama, email, role FROM users ORDER BY id ASC");
?>
<h2>Kelola Pengguna (Admin)</h2>
<p>Halaman ini hanya dapat dibuka oleh role <b>admin</b>. Role diatur lewat database (bukan form registrasi publik).</p>
<table class="data">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?php echo (int)$u["id"]; ?></td>
            <td><?php echo e($u["nama"]); ?></td>
            <td><?php echo e($u["email"]); ?></td>
            <td><span class="badge badge-<?php echo $u["role"] === "admin" ? "publish" : "draft"; ?>"><?php echo e($u["role"]); ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p><a class="btn" href="<?php echo e(url('user/index')); ?>">Buka CRUD Pengguna</a></p>
