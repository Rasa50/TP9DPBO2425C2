<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Daftar Berita</h4>
        <a href="index.php?nav=berita&aksi=tambah" class="btn btn-primary">+ Tambah Berita</a>
    </div>
    
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Isi Singkat</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daftarBerita)): ?>
                    <?php foreach ($daftarBerita as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td><?= htmlspecialchars($row['judul']); ?></td>
                            
                            <td><?= htmlspecialchars(substr($row['isi'], 0, 50)) . '...'; ?></td>
                            
                            <td><?= htmlspecialchars($row['tanggal']); ?></td>
                            <td>
                                <a href="index.php?nav=berita&aksi=edit&id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="index.php?nav=berita&aksi=hapus&id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data berita.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="mt-3">
            Total Berita: <?= isset($daftarBerita) ? count($daftarBerita) : 0; ?>
        </div>
    </div>
</div>