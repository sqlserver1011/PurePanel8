<?php 
ob_start();
include('fonksiyonlar/header.tpl');
?>	
 <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div class="content-title c-title">
                            <span class="title"><?=$dils['market'];?></span>
                        </div>
<center><div style="width: 60%"><?=$dils['marketbuy'];?></div></center>
<div class="row" id="buyitinfo">

			 <?php 
		$getitem = (int)$_GET['item'];
	if(isset($_SESSION['guardf']) && gettype($getitem) !== "string"){
		$marketitem=$users->market_listele_id((int)$getitem); 

		
		if(sizeof($marketitem) == 0 ){
			header("Location: index.php");
		die();
		}
		?>

     
         <form id="buyit-form" class="form-horizontal" method="post">
		<input type="hidden" name="item" value="<?php echo $marketitem[0]['id']?>">
       <center>
                <label for="char" ><?=$dils['marketbuy2'];?> <span
                            class="text-danger small">*</span></label>
               
                                      <select id="char" name="char_list" class="form-control" style="width: 47%">
                        <option value="0">Karakter Seçin</option>
                                        <?php
		$karakterler_class = $users->get_jid();
		foreach($users->get_jid() as $karakterler){
			echo "<option value='".$karakterler['CharName16']."'>".$karakterler['CharName16']."</option>";
		}
		?> </select>  
               
             </center>
			<br>
            <center>
                <label for="pass" ><?=$dils['login2'];?>
                    <span
                            class="text-danger small">*</span></label>

               
                    <input type="password" class="form-control" name="marketpass" style="width: 40%"
                          >
                    
                </center>
            
			<input type="hidden" name="buy_item">
</form>
<br>

    <center> <div class="table-responsive" style="width: 50%">
            <table class="table table-rankings">
                <tr>
                    <td><?=$dils['marketbuy3'];?></td>
                    <td>
					<img src="<?php echo $marketitem[0]['resim']?>" width="32" height="32"/>
                    </td>
                </tr>
                <tr>
<?php if($marketitem[0]['types'] == 2){ $tl1 = ''.$marketitem[0]['fiyat'].'	Silk'; }else{ $tl1 = ''.$marketitem[0]['fiyat'].'	TL '; } ?>			
                    <td><?=$dils['marketbuy4'];?></td>
                    <td>
                        <?php echo $marketitem[0]['item_adi']?>                                              </td>
                </tr>
                <tr>
                    <td><?=$dils['marketbuy5'];?></td>
                    <td><?php echo " ".$tl1.""; ?></td>
                </tr>
            </table>
        </div></center>
  
<br>
 
        <center><button type="button" id="buyit" class="btn btn-small btn-warning ">
            <?=$dils['marketbtn'];?>
        </button></center>
   
</div>          </div>
                </div>
            </div>
        </main>
		<?php
		
	}else{
		
		Null;
	}	
	?>
	<?php  
	if(isset($_SESSION['guardf'])){
	
		
	}else{
		//Giriş yapılmamışsa
		echo'<div class="alert alert-danger text-center">
Markete girebilmek için kullanıcı girişi yapmalısınız.
</div></p>';

	}
	?>	


    <?php include("fonksiyonlar/sag.tpl"); ?> 						  

      <!--********************************************* Footer start *********************************************-->
  
    <!--********************************************* Footer end *********************************************--> 
    <div class="clear"></div>
    <?php include('fonksiyonlar/footer.php'); ?>