<table>
    <thead>
        <tr>
            <th width="50">No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($data)): ?>
            <?php $no = 1; ?>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['no_hp']) ?></td>
                    <td>
                        <button type="button" onclick="editData('<?= $row['id'] ?>')">
                            Edit
                        </button>

                        <button type="button" onclick="deleteData('<?= $row['id'] ?>')">
                            Hapus
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" align="center">Data belum tersedia</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>