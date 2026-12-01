<?php
$artikel = $db->all("artikel", "id DESC");
?>
<h2>Daftar Artikel</h2>
<p><a class="btn" href="<?php echo e(url('artikel/tambah')); ?>">+ Tambah Artikel</a></p>

<table class="data">
    <thead><tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($artikel as $i => $a): ?>
        <tr>
            <td><?php echo $i + 1; ?></td>
            <td><?php echo e($a['judul']); ?><br><small><?php echo e(ringkas($a['isi'], 60)); ?></small></td>
            <td><?php echo e($a['kategori']); ?></td>
            <td><span class="badge badge-<?php echo e($a['status']); ?>"><?php echo e($a['status']); ?></span></td>
            <td class="aksi">
                <a class="btn btn-kecil" href="<?php echo e(url('artikel/ubah', ['id' => $a['id']])); ?>">Ubah</a>
                <form method="post" action="<?php echo e(url('artikel/hapus')); ?>" onsubmit="return confirm('Hapus artikel ini?');">
                    <input type="hidden" name="csrf" value="<?php echo e(csrfToken()); ?>">
                    <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
                    <button type="submit" class="btn btn-kecil btn-bahaya">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$artikel): ?><tr><td colspan="5">Belum ada artikel.</td></tr><?php endif; ?>
    </tbody>
</table>
