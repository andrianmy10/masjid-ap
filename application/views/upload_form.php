<!DOCTYPE html>
<html>
<head>
    <title>Form Upload Gambar</title>
</head>
<body>

    <h2>Upload Gambar ke Google Drive</h2>

    <?php echo (isset($error)) ? '<p style="color:red;">' . $error . '</p>' : ''; ?>

    <?php // Ganti 'file_upload/do_upload' dengan route atau action yang kamu tentukan, misalnya 'coba/proses-upload' ?>
    <?php echo form_open_multipart('file_upload/do_upload');?>

        <input type="file" name="userfile" size="20" required/>
        <br /><br />
        <input type="submit" value="Upload Gambar" />

    </form>

</body>
</html>