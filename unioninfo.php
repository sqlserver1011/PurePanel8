<?php $id = (int)htmlspecialchars($_GET['q']);
include('fonksiyonlar/header.tpl');
?>
 <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div id="result">
                                                                <div class="content-title c-title">
                                        <span class="title">
                                            Union Info
                                            <br>
	   <?php 
$dosyaAdi = "union".$id.".txt";
$cache = "cache/".$dosyaAdi;
$sure = $rowayar[0]['unioninfo'];

	if (time() - $sure < filemtime($cache)){
		readfile($cache);
	}else {
		
		unlink($cache);
		ob_start();
  ?>
 			<?php
							
$name = htmlspecialchars($_GET['name']);
$puan = htmlspecialchars($_GET['puan']);						
						$detay = $users->link->db_conn_shard->query("SELECT a.ID,a.Name,a.Lvl,a.GatheredSP,a.FoundationDate,a.Alliance,a.Gold,b.CharID,b.CharName,b.RefObjID,b.MemberClass from _Guild a, _GuildMember b WHERE b.MemberClass=0 and b.GuildID=a.ID and a.ID = '$id'");
						$row = $detay->fetchAll();
						$no ='/[çÇıİğĞüÜöÖŞş\'^£$%&*()}{@#~?><>,;|=+¬-]/';
			
				if(empty($id)){
					header('Location:index.php');
				}else if(sizeof($row) == 0){
					header('Location:index.php');
				}else{
						$union = $row[0]['Alliance'];
	
			?>

                                            <p style="font-size: 14px; text-transform: none">Master Guild <a
                                                         href="guildinfo.php?q=<?php echo $id; ?>"><?php echo $row[0]['Name']; ?></a>, <?= $dils['union2']; ?> <?php echo $puan; ?>                                            </p>
                                        </span>
                                    </div>

                                    <div class="guild-members">
                                        <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Guild ismi</th>
                                            <th>Guild Başkanı</th>
                                            <th>Guild Leveli</th>
                                            <th>Üyeler</th>
                                            <th>Toplam Item Puanı</th>
                                        </tr>
                                        </thead>
                                            <tbody>
                                                            <?php $ii = 0; $i = 0; $aliance =  $users->link->db_conn_shard->query("SELECT ID,Name,Lvl,(Panel.dbo._GetGuildItemPoints(ID)) as Puan,(SELECT  Count(*) as toplam FROM _GuildMember WHERE GuildID = ID) as toplam,( SELECT CharName FROM _GuildMember WHERE GuildID = ID and MemberClass=0) as Master,( SELECT CharID FROM _GuildMember WHERE GuildID = ID and MemberClass=0) as MasterID FROM _Guild WHERE Alliance > 0 AND Alliance = '$union'  ");
foreach($aliance as $row){ ?>                                            
											<tr>
                                                    <td>
                                                        <span class="badge-rank rank-<?php echo ++$i; ?>"><?php echo ++$ii; ?></span>
                                                    </td>
                                                    <td>
                                                        <a href="guildinfo.php?q=<?php echo $row['ID']; ?>"><?php echo $row['Name']; ?></a>
                                                    </td>
                                                    <td>
                                                        <a href="charinfo.php?q=<?php echo $row['MasterID']; ?>"><?php echo $row['Master']; ?></a>
                                                    </td>
                                                    <td><?php echo $row['Lvl']; ?></td>
                                                    <td><?php echo $row['toplam']; ?></td>
                                                    <td><?php echo $row['Puan']; ?></td>
                                                </tr>
                                    
												<?php } ?>
                                                                                        </tbody>
                                        </table>

                                    </div>
                                                            </div>
                    </div>
                </div>
            </div>
        </main>


	<?php } ?>

                     <?php 
			$ac = fopen($cache, "w+");
			fwrite($ac, ob_get_contents());
			fclose($ac);
		
		ob_end_flush();
		
		
	}

?>	
              <?php include("fonksiyonlar/sag.tpl"); ?> 

    <?php include('fonksiyonlar/footer.php'); ?>

