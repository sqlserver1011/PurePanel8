<?php 
include ('fonksiyonlar/header.tpl');

	$id =(int)htmlspecialchars($_GET['id']);
	$blog =$users->blog_sorgu($id);
	if (sizeof($blog) == 0){
		
	?> <META HTTP-EQUIV="Refresh" CONTENT="0;URL=index.php"> <?php
	   die;
	   
	}

	
?>	
  <div class="page-container col-md-12">
        <div class="row">
            <div class="col-md-9 no-padding">
                                <div class="page-content">
                    <div class="col-md-10 col-md-offset-1">
                        <h2 class="post-title"><?php echo $blog[0]['baslik'] ?></h2>
                        <div class="post-meta">
                            <span class="label label-category"><span class="fa fa-tag fa-fw"></span> Duyuru</span>
                            <span class="label label-primary"><span class="fa fa-calendar fa-fw"></span> <?php echo $blog[0]['tarih'] ?></span>
                        </div>
                        <div class="post-body">
								<?php echo html_entity_decode($blog[0]['icerikfull']) ?></div>
                        <div class="separator"></div>
                    </div>
                </div>
            </div>    


<?php include("fonksiyonlar/sag.tpl"); ?> 

    <?php  include('fonksiyonlar/footer.php'); ?>
