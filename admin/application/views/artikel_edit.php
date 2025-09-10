<div class="container mt-4">
    <h5>Edit artikel</h5>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
			<label>Judul artikel</label>
			<input type="text" name="judul_artikel" class="form-control" value="<?php echo set_value("judul_artikel", $artikel['judul_artikel']) ?>">
			<span class="small text-danger"><?php echo form_error("judul_artikel") ?></span>
		</div>
        <div class="mb-3">
            <label>Isi artikel</label>
            <textarea id="editorku" name="isi_artikel" class="form-control">
                <?php echo set_value("isi_artikel"), $artikel["isi_artikel"] ?>
            </textarea>
            <span class="text-danger">
                <?php echo form_error("isi_artikel") ?>
            </span>
        </div>
        <div class="mb-3">
            <label>Foto Lama</label>
            <img class="rounded-3 img-fluid w-25" style="object-fit: cover;" src="<?php echo $this->config->item("url_artikel") . $artikel['foto_artikel'] ?>">
        </div>
        <div class="mb-3">
            <label>Ubah Foto artikel</label>
            <input type="file" name="foto_artikel" class="form-control">
        </div>
        <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-floppy2"></i> Simpan</button>
    </form>
</div>