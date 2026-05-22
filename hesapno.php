<?php include('fonksiyonlar/header.tpl'); ?>

<div class="page-container col-md-12">
        <div class="row">
            <div class="col-md-9 no-padding">
                <div class="page-content DOWNLO">
                    <div class="col-md-10 col-md-offset-1">
                        <h2 class="page-title">
                            İletişim
                        </h2>

			                            <p class="text-danger text-center">
                    Aşağıdaki hesaba Havale/EFT yada Kartsız atm'den ödemeyi yaptıkdan sonra ödeme bildirim formunu
                    doldurabilir yada
                    <b> <a class="text-danger"
                           href="<?php echo $rowayar[0]['facebook']; ?>"
                           target="_blank"> facebook </a> </b> sayfamızdan özel mesaj gönderebilirsiniz.
                    <br/><br/> Ödeme bildirimi yapmak için <b><a href="/user" class="text-danger">bildiri</a></b>
                    sayfasından ödeme bildirimi kategorisini seçiniz.
                </p>
                <div class="row">
                    <div class="separator-alt"></div>
                </div>
			 <?php 

		if($rowayar[0]["hesapno"] == 1){
			$hesapno = $users->link->db_conn_pann->prepare("select * from HesapNo");
			$hesapno -> execute();
			foreach($hesapno as $row){
			
	$deger1 = $row['bankaAdi'];
	$deger2 = $row['subeNo'];
	$deger3 = $row['IBAN'];
	$deger4 = $row['hesapNo'];
	$deger5 = $row['hesapSahibi'];
	
	echo'   <div class="col-md-6">
                        <div class="ranking-cont">
                            <table class="table table-rankings">
                                <tr>
                                    <td><b>Banka Adı:</b> '.$deger1.'</td>
                                </tr>
                                <tr>
                                    <td><b>Şube No:</b> '.$deger2.'</td>
                                </tr>
                                <tr>
                                    <td><b>IBAN:</b> '.$deger3.'</td>
                                </tr>
                                <tr>
                                    <td><b>Hesap No:</b> '.$deger4.'</td>
                                </tr>
                                <tr>
                                    <td><b>Hesap sahibi:</b> '.$deger5.'</td>
                                </tr>
                            </table>
                        </div> </div>'; }
	
	}else{
	
	echo'  <div class="alert alert-danger">
                    <p class="text-center text-danger">
                       Hesap Numaraları Bölümü Şuan Kapalıdır.
                    </p>
                </div>
';
	
} 
 ?>  

                                                 
			</div></div></div>
           <?php include("fonksiyonlar/sag.tpl"); ?> 

    <?php include('fonksiyonlar/footer.php'); ?>

</body>
</html>
