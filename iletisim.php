<?php 
include ('fonksiyonlar/header.tpl');

?>

  <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div class="content-title c-title">
                            <span class="title"><?=$dils['iletisim'];?></span>
                        </div>
                        <p class="text-center text-danger">
                            <?=$dils['iletisim2']; ?>
                        </p>
            <div style="text-align: center; line-height: 30px">
                <div style="font-size: 16px">Facebook: <a class="text-warning" href="<?php echo $rowayar[0]['facebook']; ?>" target="_blank"><?php echo $rowayar[0]['facebook']; ?></a></div><div style="font-size: 16px">Youtube: <a class="text-warning" href="<?php echo $rowayar[0]['youtube']; ?>" target="_blank"><?php echo $rowayar[0]['youtube']; ?></a></div>                <div style="font-size: 16px">Bildiri Sistemi:
                    <a class="text-warning" href="kpanel.php"> Bildiri Yolla</a>
                </div>
            </div>
       
                    </div>
                </div>
            </div>
        </main>

		<?php include("fonksiyonlar/sag.tpl"); ?> 
	
    <!--********************************************* Footer end *********************************************--> 

    <?php include('fonksiyonlar/footer.php'); ?>