<?php 
include('fonksiyonlar/header.tpl');
	$down =$users->down_listele();

?>	
  <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div class="content-title c-title">
                            <span class="title"><?=$dils['download'];?></span>
                        </div>
             <table class="download-table" border="0" style="font-size: 13px;width: 100% !important;">
                            <tbody>
							         
               <?php 
		if (sizeof($down) == 0){  
				
					echo '<p class="text-center text-danger">'.$dils['veri'].'</p>'; 
				
		}
		foreach($down as $row){
		//print_r($down);
		?>	
                                                            <tr>
                                    <td style="color: #74c564;"><?php echo $row['ad'] ?></td>
                                    <td><i class="fa fa-calendar"></i> <?php echo $row['boyut'] ?></td>
                                    <td style="vertical-align:middle;text-align:right;"><a
                                                href="<?php echo $row['link'] ?>" target="_blank"
                                                class="blue-a green-a"><?=$dils['download'];?></a></td>
                                </tr>
                                                     	<?php } ?>
                                                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
     
              <?php include("fonksiyonlar/sag.tpl"); ?> 

    <?php include('fonksiyonlar/footer.php'); ?>
