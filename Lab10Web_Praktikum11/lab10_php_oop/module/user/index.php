<?php $users = $db->getAllUsers(); ?>
<h2>Daftar Pengguna</h2>
<p><a class="btn" href="<?php echo e(url('user/tambah')); ?>">+ Tambah Pengguna</a></p>
<table class="data">
    <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th><th>Alamat</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($users as $i => $u): ?>
        <tr>
            <td><?php echo $i + 1; ?></td>
            <td><?php echo e($u['nama']); ?></td>
            <td><?php echo e($u['email']); ?></td>
            <td><span class="badge badge-<?php echo $u['role'] === 'admin' ? 'publish' : 'draft'; ?>"><?php echo e($u['role']); ?></span></td>
            <td><?php echo e(ringkas($u['alamat'], 40)); ?></td>
            <td class="aksi">
                <a class="btn btn-kecil" href="<?php echo e(url('user/ubah', ['id' => $u['id']])); ?>">Ubah</a>
                <form method="post" action="<?php echo e(url('user/hapus')); ?>" onsubmit="return confirm('Hapus pengguna ini?');">
                    <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                    <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$users): ?><tr><td colspan="6">Belum ada pengguna.</td></tr><?php endif; ?>
    </tbody>
</table>
