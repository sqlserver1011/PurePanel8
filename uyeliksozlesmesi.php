<?php 
include ('fonksiyonlar/header.tpl');
?>	
    <div id="topic">
      <div class="container">
        <div class="row">
		<div class="col-md-9 topic--body">
          <div class="topic--list">
            <div class="topic-list--header clearfix">
              <span class="topic-list-header--title wbtn" style="float:left;"><i class="fa fa-book"></i><a class="wbtn" >Üyelik Sözleşmesi</a></span>
            </div>
            <div class="topic-list--content">
              <ul>
                <li>
                  <div class="tcontent clearfix">
   <h4>1. Kural<h4><em style="color:olive">Her oyuncu kendi hesabından sorumludur. Çalınan ve kaybolan eşyalarınızdan <?php echo $rowayar[0]['oyunismi']; ?> sorumlu değildir.</em><br><h4>2. Kural<h4><em style="color:olive">TL yükleyerek aldiğiniz eşyalar <?php echo $rowayar[0]['oyunismi']; ?>'a destek içindir. Herhangi bir hak iddaa edilemez.</em><br><h4>3. Kural<h4><em style="color:olive"><?php echo $rowayar[0]['oyunismi']; ?> Yönetimi gerektiği takdirde bir oyuncuyu süresiz veya belirli bir süreliğine mazeret göstermeksizin oyundan uzaklaştırma hakkını saklı tutar.</em><br><h4>4. Kural<h4><em style="color:olive"><?php echo $rowayar[0]['oyunismi']; ?> Yönetimi gerektiği takdirde üyelik sözleşmesi kullanıcılara haber vermeksizin değiştirme hakkını saklı tutar.</em><br><h4>5. Kural<h4><em style="color:olive"><?php echo $rowayar[0]['oyunismi']; ?>'dan satın aldığım TL kredilerini kendi arzumla aldığımı ve para iadesini hiç bir şekilde yapmayacağımı veya şikayet etme hakkım olmadığını beyan ederim.</em><br>                </h4></h4></h4></h4></h4></h4></h4></h4></h4></h4></div>      
  
           
                </li>
              </ul>
            </div>
          </div>
        </div>
				  
   <?php include('fonksiyonlar/sag.tpl'); ?>				  
    <?php include('fonksiyonlar/footer.php'); ?>