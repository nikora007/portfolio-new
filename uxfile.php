<?php
$user = 'mayuko';
$pass = 'yoshida';

if(isset($_SERVER['PHP_AUTH_USER']) && ($_SERVER["PHP_AUTH_USER"]==$user && $_SERVER["PHP_AUTH_PW"]==$pass)){

} else {
	header("WWW-Authenticate: Basic realm=\"test1\"");
	header("HTTP/1.0 401 Unauthorized - test");
	echo "<p>キャンセルボタンが押されました</p>";
	exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <!-- Global site tag (gtag.js) - Google Analytics -->

  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-151321446-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-151321446-1');
  </script>

  <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TDQT7LV');</script>
<!-- End Google Tag Manager -->


<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title></title>
<meta charset="utf-8">
<meta name="description" content="">
<meta name="author" content="">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<!--[if lt IE 9]>
<script src="//cdn.jsdelivr.net/html5shiv/3.7.2/html5shiv.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
<link rel="shortcut icon" href="">
<link href="https://fonts.googleapis.com/css?family=Pinyon+Script" rel="stylesheet">
</head>
<body>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TDQT7LV"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
<!-- Place your content here -->
<!-- SCRIPTS -->
<!-- Example: <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script> -->
<div class="wrapper">
  <div class="menu">
    <a href="index.html"><h1 class="menu_title">Portfolio</h1></a>
    <div class="menu_box">
      <a class="menu_contents" href="index.html">Work</a>
      <a class="menu_contents" href="collection.html">Collection</a>
      <a class="menu_contents" href="skill.html">Skill</a>
    </div><!-- menu_box-->
  </div><!-- menu -->
  <div class="main">
    <div class="page_title">
      <h2>UX</h2>
      <hr>
    </div><!-- page_title -->
      <p class="ux_contents">
        <img src="img/ux1.png">
        <img src="img/ux2.png">
        <img src="img/ux3.png">
        <img src="img/ux4.png">
        <img src="img/ux5.png">
        <img src="img/ux6.png">
        <img src="img/ux7.png">
        <img src="img/ux8.png">
        <img src="img/ux9.png">
        <img src="img/ux10.png">
        <img src="img/ux11.png">
        <img src="img/ux12.png">
        <img src="img/ux13.png">
      </p>
  </div><!-- main -->
</div><!-- wrapper -->
</body>
</html>
