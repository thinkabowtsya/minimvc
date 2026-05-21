<form id="formUser">

    <input type="hidden" name="id" id="id" value="<?= $row['id'] ?? '' ?>">

    <div>
        <label>Nama</label><br>
        <input 
            type="text" 
            name="nama" 
            id="nama"
            value="<?= $row['nama'] ?? '' ?>" 
            required
        >
    </div>

    <div>
        <label>Email</label><br>
        <input 
            type="email" 
            name="email" 
            id="email"
            value="<?= $row['email'] ?? '' ?>" 
            required
        >
    </div>

    <div>
        <label>No HP</label><br>
        <input 
            type="text" 
            name="no_hp" 
            id="no_hp"
            value="<?= $row['no_hp'] ?? '' ?>"
        >
    </div>

    <button type="submit" id="btnSave">
        <?= isset($row) && $row ? 'Update' : 'Simpan' ?>
    </button>

    <button type="button" onclick="resetForm()">Batal</button>

</form>