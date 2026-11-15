<!DOCTYPE html>
<html>
<head>
    <title>Upload Sukses</title>
</head>
<body>

    <h1><?php echo $message; ?></h1>
    <p>File ID Drive: <strong><?php echo $drive_id; ?></strong></p>
    <p>URL Thumbnail yang *HARUS* kamu simpan ke DB:</p>
    
    <pre style="background-color: #eee; padding: 10px; border: 1px solid #ccc; word-wrap: break-word;">
    <?php echo $thumbnail_url; ?>
    </pre>
    
    <h3>Preview Gambar</h3>
    <img src="<?php echo $thumbnail_url; ?>" alt="Thumbnail Gambar" style="max-width: 300px;">

    <p><?php echo anchor('file_upload', 'Kembali Upload'); ?></p>

</body>
</html>