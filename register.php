<?php 
header("Content-Type: text/html; charset=UTF-8");
include ('fonksiyonlar/header.tpl');

$ref =(int)strip_tags($_GET['ref']);
function rastgeleparola() {
  $sozluk = "ABCHEFGHJKMNabchefghjkmnpq0123456PQRTSUVWXYZrstuvwxyz789";
  srand((double)microtime()*1000000);
      $i = 0;
      while ($i <= 7) {
            $num = rand() % 33;
            $tmp = substr($sozluk, $num, 1);
            $pass = $pass . $tmp;
            $i++;
      }
      return $pass;
}
$parola_yap = rastgeleparola();
?>	
<?php
function sifreureteci(){
 $karakterler = "abcdefghjkmnprstuxvyz23456789ABCDEFGHJKMNPRSTUXVYZ";
 $sifre = '';
 for($i=0;$i<6;$i++)                    //Oluşturulacak şifrenin karakter sayısı 8'dir.
 {
  $sifre .= $karakterler{rand() % 50};    //$karakterler dizisinden ilk 72 karakter kullanılacak, yani hepsi.
 }
 return $sifre;                            //Oluşturulan şifre gönderiliyor.
}
$_SESSION['guvenlikKodu']=sifreureteci();

?>
<?php if(!isset($_SESSION['guardf'])){
		
		
	?>
  <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="login-page">
                        <div class="form" style="margin-top: 20px">
                            <h1><?=$dils['register'];?></h1>
							<div id="registerstart"></div>
                            <form method="POST" class="login-form" id="register-form">
                                <input type="hidden" name="register" />
								 <input type="text" name="username" id="kadi" placeholder="<?=$dils['login1'];?>"/>
								 <input type="password" name="pass" id="sifre" placeholder="<?=$dils['login2'];?>"/>
								 <input type="password" name="repass" id="sifre2" placeholder="<?=$dils['ri1'];?>"/>
								  <input type="text" name="email" id="mail" placeholder="<?=$dils['ri2'];?>"/>
								   <input type="text" name="gs" id="gizli" placeholder="<?=$dils['ri3'];?>"/>
                								<style>
font {
  -webkit-user-select: none;
  -khtml-user-select: none;
  -moz-user-select: none;
  -o-user-select: none;
  user-select: none;
}
</style>
  		  <script>
		  function reloadCaptcha() {
        $.get('guvenlik-kodu.php', function(data) {
            $("#captchaimg").html(data);
         
        });
		  }
                </script>	   
                                <input type="text" name="guvenlikKodu" id="captcha" placeholder="<?=$dils['ri4'];?>" maxlength="6" style="width: 60%" />
                               <span id="captchaimg" ><font size="6" color="gold"><?= $_SESSION['guvenlikKodu'];?></font></span>
                                <i onclick="reloadCaptcha()" title="Refresh"
                                   class="fa fa-refresh refreshIconCaptcha"></i>

                                <div class="terms mb-2">
                                  <span>Kayıt olarak <a href="uyeliksozlesmesi.php" target="_blank"><b>sözleşmeyi</b></a> kabul ederim.</span>
                                </div>
                                <div class="mt-1">
                                    <button id="registerbuton" type="submit" class="mb-3"><?=$dils['register'];?> <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
<script>
    $('#kadi').change(function () {
		removeAlertBox("#register-form");
		$("#registerbuton").attr("disabled", true);
        var kadi = $('#kadi').val();
		
        if(kadi.length<6){
                appendAlertBox("#register-form","error","<?=$dils['rhata1'];?>");
			}else{
			$("#registerbuton").attr("disabled", false);
			}
    });
	
    $('#sifre').change(function () {
		removeAlertBox("#register-form");
       $("#registerbuton").attr("disabled", true);
        var pass = $('#sifre').val();
        var pass2 = $('#sifre2').val();
 
       if(pass.length<8){
             appendAlertBox("#register-form","error","<?=$dils['rhata2'];?>");

            }else if(pass.search(/[A-Z]/) < 0){
              appendAlertBox("#register-form","error","<?=$dils['rhata3'];?>");	
			  
            }else if(pass != pass2){
              appendAlertBox("#register-form","error","<?=$dils['rhata4'];?>");				  
			}else{
			$("#registerbuton").attr("disabled", false);
			}

    });
	    $('#sifre2').change(function () {
			removeAlertBox("#register-form");
		$("#registerbuton").attr("disabled", true);
        var pass = $('#sifre2').val();
        var pass2 = $('#sifre').val();
 
       if(pass != pass2){
             appendAlertBox("#register-form","error","<?=$dils['rhata4'];?>");			  
			}else{
			$("#registerbuton").attr("disabled", false);
			}
    });
		
	    $('#mail').change(function () {
			removeAlertBox("#register-form");
		$("#registerbuton").attr("disabled", true);	
		var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
		var mail = document.getElementById("mail").value;
       if(reg.test(mail) == false) {
             appendAlertBox("#register-form","error","<?=$dils['rhata5'];?>");
			  
			}else{
			$("#registerbuton").attr("disabled", false);
			}
    });	
	
    $('#gizli').change(function () { 
	removeAlertBox("#register-form");
		$("#registerbuton").attr("disabled", true);	
        var gs = $('#gizli').val();
 
       if(gs.length<8){
             appendAlertBox("#register-form","error","<?=$dils['rhata6'];?>");

            }else if(gs.search(/[A-Z]/) < 0){
              appendAlertBox("#register-form","error","<?=$dils['rhata7'];?>");	
			  
			}else{
			$("#registerbuton").attr("disabled", false);
			}

    });	
	
	  $('#captcha').change(function () { 
	  removeAlertBox("#register-form");
		$("#registerbuton").attr("disabled", true);
        var captcha = $('#captcha').val();
	
       if(captcha.length<6){
             appendAlertBox("#register-form","error","<?=$dils['rhata8'];?>");
			  
			}else{
			$("#registerbuton").attr("disabled", false);
			}

    });	
</script>   

              <?php include("fonksiyonlar/sag.tpl"); ?> 
    <!--********************************************* Footer start *********************************************-->
   <?php include('fonksiyonlar/footer.php'); ?>


<?php }else {
		

	header('Location:index.php'); } ?>
