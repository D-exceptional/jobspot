<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= $session->token() ?? null ?>">

<!-- Standard favicon --> 
<link rel="icon" type="image/png" sizes="32x32" href="../../assets/img/logo.png" > 
<!-- SVG favicon --> 
<link rel="icon" type="image/svg+xml" href="../../assets/img/icons-512.svg" > 
<!-- Apple devices --> 
<link rel="apple-touch-icon" sizes="180x180" href="../../assets/img/icons-192.png">

<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

<!-- Font Awesome -->
<link rel="stylesheet" href="../../assets/plugins/fontawesome-free/css/all.min.css">

<!-- iCheck -->
<link rel="stylesheet" href="../../assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">

<!-- Theme style -->
<link rel="stylesheet" href="../../assets/css/admin/adminlte.min.css">

<!-- Summernote -->
<link rel="stylesheet" href="../../assets/plugins/summernote/summernote-bs4.min.css">

<!-- Sweetalert 2.0.0 Stylesheet -->
<link href="../../assets/css/sweetalert-4.1.1.min.css" rel="stylesheet">

<!-- Custom CSS  -->
<link rel="stylesheet" href="<?php echo $cacheManager->parse('../../assets/css/admin/dashboard.css'); ?>">
<link rel="stylesheet" href="<?php echo $cacheManager->parse('../../assets/css/admin/overlay.css'); ?>">
<link rel="stylesheet" href="<?php echo $cacheManager->parse('../../assets/css/admin/modal.css'); ?>">