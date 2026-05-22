<?php include('reg_users.php'); ?>
<?php
if(strpos($_SERVER['REQUEST_URI'],'index') !== false){
$titlem = $dils['anasayfa'];
}elseif(strpos($_SERVER['REQUEST_URI'],'download') !== false){
$titlem = $dils['download'];
}elseif(strpos($_SERVER['REQUEST_URI'],'market') !== false){
$titlem = $dils['market'];
}elseif(strpos($_SERVER['REQUEST_URI'],'ranking') !== false){
$titlem = $dils['rank'];
}elseif(strpos($_SERVER['REQUEST_URI'],'userstats') !== false){
$titlem = $dils['userstats'];
}elseif(strpos($_SERVER['REQUEST_URI'],'search') !== false){
$titlem = $dils['search'];
}elseif(strpos($_SERVER['REQUEST_URI'],'iletisim') !== false){
$titlem = $dils['iletisim'];
}elseif(strpos($_SERVER['REQUEST_URI'],'register') !== false){
$titlem = $dils['register'];
}elseif(strpos($_SERVER['REQUEST_URI'],'lostpassword') !== false){
$titlem = $dils['unuttum'];
}elseif(strpos($_SERVER['REQUEST_URI'],'maxicard') !== false){
$titlem = "Maxigame TL Yükle";
}elseif(strpos($_SERVER['REQUEST_URI'],'charinfo') !== false){
$titlem = $dils['char1'];
}elseif(strpos($_SERVER['REQUEST_URI'],'guildinfo') !== false){
$titlem = $dils['guild1'];
}elseif(strpos($_SERVER['REQUEST_URI'],'unioninfo') !== false){
$titlem = $dils['union1'];
}elseif(strpos($_SERVER['REQUEST_URI'],'news') !== false){
$titlem = "Haberler";
}elseif(strpos($_SERVER['REQUEST_URI'],'faqs') !== false){
$titlem = "Haberler";
}elseif(strpos($_SERVER['REQUEST_URI'],'info') !== false){
$titlem = "Golden İnfo";
}elseif(strpos($_SERVER['REQUEST_URI'],'hesapno') !== false){
$titlem = "Hesap Numaralarımız";
}elseif(strpos($_SERVER['REQUEST_URI'],'/') !== false){
$titlem = $dils['anasayfa'];
}else {
$titlem = "Anasayfa";
}
?>
<?php define("guvenlik", true); ?>
<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<?php $site_ayar= $users->link->db_conn_pann->query("SELECT *,(SELECT TOP 1 nUserCount FROM SRO_VT_ACCOUNT.dbo._ShardCurrentUser ORDER BY dLogDate DESC) as Player,(SELECT charinfo from Panel..onbellek_ayarları) as charinfo,(SELECT guildinfo from Panel..onbellek_ayarları) as guildinfo,(SELECT unioninfo from Panel..onbellek_ayarları) as unioninfo,(SELECT hesapno from Panel..Bolum) as hesapno,(SELECT istatislik from Panel..Bolum) as userstats,(SELECT faqs from Panel..onbellek_ayarları) as genelcache from Siteayar where id=1");	$rowayar = $site_ayar ->fetchAll(); $fake=$rowayar[0]['fake'];						?>					
<title><?php echo $titlem;?> | <?php echo $rowayar[0]['oyunismi']; ?></title>	
    <meta charset="utf-8">
    <meta http-equiv="content-type" content="text/html;charset=UTF-8">
    <link rel="shortcut icon" href="media/images/favicon.ico"/>
<link href="media/css/font-awesome.min.css" rel="stylesheet">
<link href="media/css/reset.css" rel="stylesheet">
<link href="media/css/style.css" rel="stylesheet">
<link href="media/css/global.css" rel="stylesheet">
<link href="media/css/util.css" rel="stylesheet">
<link href="media/css/small-page.css" rel="stylesheet">
<link href="media/css/animate.min.css" rel="stylesheet">
<link href="media/css/jquery.fancybox.min.css" rel="stylesheet">
<link href="media/css/sweetalert.css" rel="stylesheet">
<script type="text/javascript" src="media/javascripts/jquery-2.1.4.min.js"></script>
<script type="text/javascript" src="media/javascripts/jquery-ui.js"></script>
<script type="text/javascript" src="media/javascripts/sweetalert.js"></script>
<script type="text/javascript" src="media/javascripts/slider.js"></script>
<script type="text/javascript" src="media/javascripts/modalx.js"></script>
<script type="text/javascript" src="media/javascripts/script.js"></script>
<style>
    a {
      color: #ffffff;
    }
</style>
</head>
<body>
<?php if(isset($_SESSION['guardf'])){ 
	if($_SESSION['gizlicevap'] == "reset"){
?>

<script type="text/javascript">
	$(document).ready(function(){
        //sayfa açıldığında otomatik açılması için
		$("#modalNesne").modal('show');
	});
</script>
</head>
<body>
<!-- modal nesnesi başlangıç -->
<div id="modalNesne" class="modal fade">
    <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Lütfen Gizli Yanıt Belirleyiniz</h4>
            </div>
            <div class="modal-body">
               
               <form method="post" id="useepin-form">
			   <input type="hidden" name="replaygs">
			   <input type="hidden" name="username" value="<?php echo $_SESSION['username']; ?>">
                    <div class="form-group">
                        <input type="text" name="gs" class="form-control" placeholder="Gizli Yanıtınız">
                    </div>
                    <div class="form-group">
                        <input type="text" name="regs" class="form-control" placeholder="Gizli Yanıtınız Tekrar">
                    </div>
                    <button type="submit" class="btn btn-primary">Gönder</button>
                </form>
            
            </div>
        </div>
    </div>
</div>
<!-- // modal nesnesi bitiş --><?php } }?>
<div class="wrapper">
    <header class="header">
    <div class="menu-top">
        <ul class="menu-top-left">
            <li>
                <a href="index.php"><?= $dils['anasayfa']; ?></a>
            </li>
            <li>
                <a href="download.php"><?= $dils['download']; ?></a>
            </li>
            <li>
                <a href="register.php"><?= $dils['register']; ?></a>
            </li>
            <li class="">
                <a href="market.php"><?= $dils['market']; ?></a>
            </li>
        </ul>
        <ul class="menu-top-right">
            <li>
                <a href="ranking.php"><?= $dils['rank']; ?></a>
            </li>
            <li>
                <a href="userstats.php"><?= $dils['userstats']; ?></a>
            </li>
            <li>
                <a href="search.php"><?= $dils['search']; ?></a>
            </li>
            <li>
                <a href="iletisim.php" target="_blank"
                   style="color: #efbe24;"><?= $dils['iletisim']; ?></a>
            </li>
        </ul>
        <div class="server-load">
            <div>ONLINE<br> USER</div>
            <span><?= $rowayar[0]['Player'] + $fake; ?></span>
        </div>
			  <br> <br> <br> <br> <br><br>
	<img src="<?= $rowayar[0]['oyunlogo']; ?>" height="320" width="400">

    </div>
	
</header>
    <div class="container">
        <main class="content">
            <div class="top-content-block">
    <div class="download-bonus-block">
        <div class="download">
            <a href="download.php"><span>Download Now</span></a>
        </div>
        <div class="bonus-block">
            <a href="register.php" class="bonus">&nbsp;</a>
            <a href="<?php echo $rowayar[0]['facebook']; ?>" target="_blank" class="facebook">&nbsp;</a>
            <a href="#" target="_blank" class="support">&nbsp;</a>
            <a href="<?php echo $rowayar[0]['google']; ?>" class="shop">&nbsp;</a>
        </div>
    </div>
    <div class="slider">
        <div class="next"></div>
        <div class="prev"></div>
        <div class="slides">
            <div class="slide active">
                <img src="media/banners/slider-img-2.jpg" alt="">
                <h2></h2>
                <p></p>
            </div>
            <div class="slide">
                <h2></h2>
                <p></p>
                <img src="media/banners/slider-img-1.jpg" alt="">
            </div>
        </div>
        <div class="navigation"></div>
    </div>
</div> 
