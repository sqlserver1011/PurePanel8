<?php include('fonksiyonlar/header.tpl'); ?>
 <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
					   <div class="text-center">
                        <div class="content-title c-title">
                            <span class="title">  <a href="http://www.maxigame.com/odeme-secenekleri.html" target="_blank"><img
                    src="maxicard/img/maxigame700.gif"></a></span>
                        </div>
						
            <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
					   <div class="text-center">
                        <div class="content-title c-title">
                            <span class="title"><?=$dils['haber'];?></span>
                        </div>
<?php $dosyaAdi = "haberler.txt";
$cache = "cache/".$dosyaAdi;
$sure = $rowayar[0]['genelcache'];

	if (time() - $sure < filemtime($cache)){
		readfile($cache);
	}else {
		
		unlink($cache);
		ob_start(); ?>	
							<?PHP 
		$blogg = $users->link->db_conn_pann->prepare("
		SELECT  * FROM
		(SELECT ROW_NUMBER() OVER (ORDER BY tarih DESC) AS Row, * FROM Haberler) AS blog");
		
		$blogg -> execute();
		  foreach($blogg as $row){
			  
		  ?>
	                                                                            <div class="last-news-block mt-3">
                                <div class="last-news-info">
                                    <h2><?php echo $row['baslik']; ?></h2>
                                </div>
                                <div class="news-text">
 <?php echo html_entity_decode($row['icerikfull']) ?> 
                                </div>
                                <div class="news-b">
                                    <span class="last-news-date"><i
                                                class="fa fa-calendar margin-right-5"></i> <?php echo $row['tarih']; ?></span>
                                </div>
                            </div>
                                            </div>

	 <?php } ?>					
<?php
$ac = fopen($cache, "w+");
fwrite($ac, ob_get_contents());
fclose($ac);
ob_end_flush();
	}

?>	
                  </div>
            </div>
        </main>
<?php include('fonksiyonlar/sag.tpl'); ?>
<?php include('fonksiyonlar/footer.php'); ?>
