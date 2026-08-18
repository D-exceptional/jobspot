<!-- Description -->
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Socialite - Social sharing network HTML Template">

<!--- CSRF Token --->
<meta name="csrf-token" content="<?= $session->token() ?? null ?>">

<!-- Favicon -->
<!-- Standard favicon --> 
<link rel="icon" type="image/png" sizes="32x32" href="../assets/img/logo.png" > 
<!-- SVG favicon --> 
<link rel="icon" type="image/svg+xml" href="../assets/img/icons-512.svg" > 
<!-- Apple devices --> 
<link rel="apple-touch-icon" sizes="180x180" href="../assets/img/icons-192.png">

<!-- Tailwind CSS files -->
<link rel="stylesheet" href="../assets/css/dashboard/tailwind.css">

<!-- Customized Bootstrap Stylesheet -->
<link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/dashboard/style.css'); ?>">   
<link rel="stylesheet" href="<?php echo $cacheManager->parse('../assets/css/dashboard/tables.css'); ?>">   

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Font Awesome 4.7.0 -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Sweetalert 2.0.0 Stylesheet -->
<link href="../assets/css/sweetalert-4.1.1.min.css" rel="stylesheet">