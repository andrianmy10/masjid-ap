<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url("assets/images/".$identitas->website_icon); ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #008695;
            --secondary-color: #d4d4d4ff;
            --card-bg: #ffffff;
            --text-color: #333;
            --input-border: #ced4da;
        }
        body {
            font-family:'Inter',sans-serif;
            background-color:var(--secondary-color);
            display:flex;align-items:center;justify-content:center;
            min-height:100vh;padding:1rem;
        }
        .login-card{
            width:100%;max-width:400px;background:var(--card-bg);
            border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,.1);
            overflow:hidden;
        }
        .login-card .card-body{padding:2.5rem}
        .login-logo{
            width:100px;height:100px;margin-bottom:1.5rem;display:inline-block;
            background-color:var(--primary-color);
            mask-image:var(--logo-url);mask-size:contain;mask-repeat:no-repeat;mask-position:center;
            -webkit-mask-image:var(--logo-url);-webkit-mask-size:contain;-webkit-mask-repeat:no-repeat;-webkit-mask-position:center;
        }
        .form-label{font-weight:500;color:var(--text-color)}
        .form-control{border-radius:8px;padding:.75rem 1rem;border-color:var(--input-border)}
        .form-control:focus{
            border-color:var(--primary-color);
            box-shadow:0 0 0 .25rem rgba(0,134,149,.25)
        }
        .btn-login{
            background:var(--primary-color);border-color:var(--primary-color);
            color:#fff;padding:.75rem;border-radius:8px;font-weight:600;
            margin-top:1rem;transition:.2s;
        }
        .btn-login:hover{background:#006a7a;border-color:#006a7a}
    </style>
</head>