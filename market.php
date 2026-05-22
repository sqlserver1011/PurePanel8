<?php 
include('fonksiyonlar/header.tpl');
?>	
<style>
.market-box {
    text-align: center;
    padding: 20px 0 5px;
    margin: 5px 0 20px;
    background: rgba(255, 255, 255, .1);
    -webkit-box-shadow: 0 2px 3px rgba(0, 0, 0, 0.13) !important;
    box-shadow: 0 2px 3px rgba(0, 0, 0, 0.13) !important;
    position: relative;
}

.market-box:before {
    position: absolute;
    top: 0;
    left: 0;
    background-color: transparent;
    height: 5px;
    content: "";
    width: 100%;
    -webkit-box-shadow: 0 -2px 3px rgba(0, 0, 0, 0.13);
    box-shadow: 0 -2px 3px rgba(0, 0, 0, 0.13);
}

.item-image {
    margin: 0 auto;
    width: 48px;
    height: 48px;
}

.market-box .item-name {
    margin: 15px 0;
    font-weight: 500;
    font-size: 15px;
}

.market-box .item-price {
    margin: 10px 0;
    font-weight: 500;
    font-size: 14px;
}

.market-box .item-buy {
    margin-bottom: 10px;
}
</style>
 <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div class="content-title c-title">
                            <span class="title"><?=$dils['market'];?></span>
                        </div>

<?php  
	if(isset($_SESSION['guardf'])){
		echo '      <table class="download-table" border="0" style="font-size: 13px;width: 100% !important;">
                            <tbody>';
	$markets = $users->market_listele();
		if (sizeof($markets) == 0){  
				
				echo '<p class="text-center text-danger">'.$dils['veri'].'</p>'; 
				
		}
	foreach($markets as $row){
 //Goruntulencek Metnin Tam Hali
$detay = $row['item_adi'];
//Var olan metin içindeki karakter sayısı
$uzunluk = strlen($detay);
//Kaç Karakter Göstermek İstiyorsunuz
$limit = 15;
//Uzun olan yer "devamı..." ile değişecek.
if ($uzunluk > $limit) {
$detay = substr($detay,0,$limit) . "...";
}		
	  if($row['types'] == 2){ $tl1 = '<span style="color:#f4a460;">Silk Fiyatı:	'.$row['fiyat'].'	Silk</span>'; }else{ $tl1 = '<span style="color:#f4a460;">TL Fiyatı:	'.$row['fiyat'].'	<i class="fa fa-try"></i> </span> '; }
	  $item_id = $row['id'];
		echo '                     <tr>
		<td><div class="item-image"
                         style="background:url('.$row["resim"].') no-repeat; background-size: 40px 40px;"></div></td>
                                    <td style="color: #74c564;">'.$row['item_adi'].'</td>
                                    <td>'.$tl1.'</td>
                                    <td style="vertical-align:middle;text-align:right;"><a
                                                href="marketbuy.php?item='.$item_id.'" 
                                                class="blue-a green-a">'.$dils['marketbtn'].'</a></td>
                                </tr>
                 ';	} 
			echo' </tbody>  </table>';
		
	}else{
		//Giriş yapılmamışsa
		echo'<div class="alert alert-danger text-center">
'.$dils['markethata1'].'
</div></p>';

	}
	?>   </ul>
      </div>             
                </div>
            </div>
        </main>

     <?php include("fonksiyonlar/sag.tpl"); ?> 


    <?php include('fonksiyonlar/footer.php'); ?>
