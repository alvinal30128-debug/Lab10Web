<?php
$artikel = $db->all("artikel", "id DESC");
?>
<h2>Daftar Artikel</h2>
<?php if (Auth::check()): ?>
<p><a class="btn" href="<?php echo e(url('artikel/tambah')); ?>">+ Tambah Artikel</a></p>
<?php else: ?>
<p><small>Untuk menambah, mengubah, atau menghapus artikel, silakan <a href="<?php echo e(url('auth/login')); ?>">login</a>.</small></p>
<?php endif; ?>

<table class="data">
    <thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?></tr></thead>
    <tbody>
    <?php foreach ($artikel as $i => $a): ?>
        <tr>
            <td><?php echo $i + 1; ?></td>
            <td><?php echo e($a['judul']); ?><br><small><?php echo e(ringkas($a['isi'], 60)); ?></small></td>
            <td><?php echo e($a['kategori']); ?></td>
            <td><span class="badge badge-<?php echo e($a['status']); ?>"><?php echo e($a['status']); ?></span></td>
            <?php if (Auth::check()): ?>
            <td class="aksi">
                <a class="btn btn-kecil" href="<?php echo e(url('artikel/ubah', ['id' => $a['id']])); ?>">Ubah</a>
                <form method="post" action="<?php echo e(url('artikel/hapus')); ?>" onsubmit="return confirm('Hapus artikel ini?');">
                    <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
                    <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                </form>
            </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    <?php if (!$artikel): ?><tr><td colspan="<?php echo Auth::check() ? 5 : 4; ?>">Belum ada artikel.</td></tr><?php endif; ?>
    </tbody>
</table>
