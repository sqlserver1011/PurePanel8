<?php $id = (int)htmlspecialchars($_GET['q']);
include('fonksiyonlar/header.tpl');
?>
            <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div id="result">
                                                                <div class="content-title c-title">
                                        <span class="title">
                                            <?= $dils['guild1']; ?>                                         <br>
											
	   <?php 
$dosyaAdi = "guild".$id.".txt";
$cache = "cache/".$dosyaAdi;
$sure = $rowayar[0]['guildinfo'];

	if (time() - $sure < filemtime($cache)){
		readfile($cache);
	}else {
		
		unlink($cache);
		ob_start();
  ?>
 			<?php
									
						$detay = $users->link->db_conn_shard->query("SELECT a.ID,(SELECT sum(remaingold)FROM _GuildMember AS Musteri 
INNER JOIN _Char AS SatisSiparisBaslik
ON Musteri.CharID = SatisSiparisBaslik.CharID
where Musteri.GuildID = $id) as toplamgold,a.Name,a.Lvl,a.GatheredSP,a.FoundationDate,a.Alliance,a.Gold,b.CharID,b.CharName,b.RefObjID,b.MemberClass,(Panel.dbo._GetGuildItemPoints(a.ID)) AS Puan from _Guild a, _GuildMember b WHERE b.MemberClass=0 and b.GuildID=a.ID and a.ID = '$id'");
						$row = $detay->fetchAll();
						$no ='/[çÇıİğĞüÜöÖŞş\'^£$%&*()}{@#~?><>,;|=+¬-]/';
			
				if(empty($id)){
					header('Location:index.php');
				}else if(sizeof($row) == 0){
					header('Location:index.php');
				}else{
						$union = $row[0]['Alliance'];
						$guild_id = $row[0]['ID'];
						$guild_member= $users->link->db_conn_shard->query("SELECT  Count(*) as toplam, avg(CharLevel) as avarage FROM _GuildMember WHERE GuildID = '$guild_id' ");
						$rowmember = $guild_member ->fetchAll();
						$metin = $row[0]['Name'];
			?>											
                                            <p style="font-size: 14px; text-transform: none">Lv <?php echo $row[0]['Lvl']; ?>, Master <a
                                                        style="text-decoration: none;"
                                                        href="charinfo.php?q=<?php echo $row[0]['CharID']; ?>"><?php echo $row[0]['CharName']; ?></a>, Members <?php echo $rowmember[0]['toplam']; ?>                                           </p>
                                        </span>
                                    </div>

                                    <div class="guild-members" style="float: left; width: 650px;">
                                                     <table class="table">
													<thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>İsmi</th>
                                                        <th>Yetkisi</th>
                                                        <th>Leveli</th>
                                                        <th>Item Puanı</th>
                                                        <th>Katılma Tarihi</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
											<?php
										$metin = $row[0]['Name'];
										$aliance =  $users->link->db_conn_shard->query(" SELECT Name,Lvl FROM _Guild WHERE Alliance > 0 AND Alliance = '$union'  ");
						$birlik = $aliance->fetchAll();

											$guild_user = $users->link->db_conn_shard->query("SELECT c.CharName,(select sum(remaingold) from _Char where CharID = c.CharID) as goldmk,c.CharID,c.CharLevel,c.SiegeAuthority,c.JoinDate,c.GP_Donation,c.Nickname,c.MemberClass,((
				select
					SUM(
						refObjItem.ItemClass + (
							(
								case
									when binding.nOptValue is null then 1
									else binding.nOptValue + 1
								end
							) + (
								case
									when binding.nOptLvl is null then 1
									else binding.nOptLvl + 1
								end
							)
						) * (item.OptLevel + 1) + refObjChar.Rarity + refObjItem.SetID + item.MagParamNum
					)
				FROM
					SRO_VT_SHARD.._Inventory inventory
					INNER JOIN SRO_VT_SHARD.._Items item ON inventory.ItemID = item.ID64
					LEFT OUTER JOIN SRO_VT_SHARD.._BindingOptionWithItem binding ON item.ID64 = binding.nItemDBID
					INNER JOIN SRO_VT_SHARD.._RefObjCommon refObjChar ON refObjChar.ID = item.RefItemID
					INNER JOIN SRO_VT_SHARD.._RefObjItem refObjItem ON refObjChar.Link = refObjItem.ID
				where
					inventory.CharID = C.CharID
					and item.RefItemID != 0
					and inventory.ItemID != 0
					and refObjChar.ReqLevel1 != 0
					and inventory.Slot between 0
					and 12
			)) AS puan FROM _GuildMember as c WHERE GuildID = '$guild_id' ORDER BY MemberClass asc,CharLevel DESC");
											$oyuncu = $guild_user->fetchAll();
											$i = 0;
											$ii = 0;
						foreach ($oyuncu as $row){
							
							$rutbe = $row['SiegeAuthority'];
							if ($rutbe == 1){
								
								$rutbeyaz ="Commander at fortress war";								
							}else if($rutbe == 2){
								
								$rutbeyaz = "Deputy commander at fortress war";	
							}else if ($rutbe == 4){
								
								$rutbeyaz = "Fortress war administrator";
							}else if ($rutbe == 8){
								
								$rutbeyaz = "Production administrator";
							}else if($rutbe == 16){
								
								$rutbeyaz = "Training administrator";
							}else if($rutbe == 32){
								
								$rutbeyaz = "Military engineer";
							}else{
								
								$rutbeyaz = "";
							}											
										?>
                                                                                            <tr>
                                                    <td><span class="badge-rank rank-<?php echo ++$i; ?>"><?php echo ++$ii; ?></span>
                                                    </td>
                                                    <td>
                                                         <a href="charinfo.php?q=<?php echo $row['CharID']; ?>"><?php echo $row['CharName']; ?></a>
                                                    </td>
                                                     <td><?php if($row['MemberClass'] == 0){ echo '<font color="gold">Master</font>'; }else{ echo 'Üye'; } ?></td>
                                      <td><?php echo $row['CharLevel']; ?></td>
													 <td><?php echo $row['puan']; ?></td>
													
                                                    <td><?php echo $row['JoinDate']; ?></td>
                                                </tr>
													<?php } ?>
                                                   
                                                                                        </tbody>
                                        </table>

                                    </div>
<?php
	$detay = $users->link->db_conn_shard->query("SELECT a.ID,(SELECT sum(remaingold)FROM _GuildMember AS Musteri 
INNER JOIN _Char AS SatisSiparisBaslik
ON Musteri.CharID = SatisSiparisBaslik.CharID
where Musteri.GuildID = $id) as toplamgold,a.Name,a.Lvl,a.GatheredSP,a.FoundationDate,a.Alliance,a.Gold,b.CharID,b.CharName,b.RefObjID,b.MemberClass,(Panel.dbo._GetGuildItemPoints(a.ID)) AS Puan from _Guild a, _GuildMember b WHERE b.MemberClass=0 and b.GuildID=a.ID and a.ID = '$id'");
						$row = $detay->fetchAll();
 ?>
                                    <div class="guild-box"
                                         style="float: right;width: 183px;font-size: 14px;margin-top: 11px;">
                                        <p class="margin-top text-center text-danger">
                                         <?php echo $row[0]['Name']; ?> Guildi,<br> <?php echo $row[0]['FoundationDate']; ?> tarihinde kurulmuştur.
                                        </p>
                                        <ul class="guild-features list-unstyled">
                                            <li>
                                                Guild Adı: <b> <?php echo $row[0]['Name']; ?></b>
                                            </li>
                                            <li>
                                                Guild Leveli: <b><?php echo $row[0]['Lvl']; ?></b>
                                            </li>
                                            <li>
                                                <?= $dils['guild4']; ?>: <b><?php echo $rowmember[0]['toplam']; ?></b>
                                            </li>
                                            <li>
                                               <?= $dils['guild3']; ?>:
                                                <b><?php echo $rowmember[0]['avarage']; ?></b>
                                            </li>
                                            <li>
                                                Guild GP: <b><?php echo $row[0]['GatheredSP']; ?></b>
                                            </li>
                                            <li>
                                                <?= $dils['guild5']; ?>:
                                                <b><?php echo $row[0]['Puan']; ?></b>
                                            </li>
                                            <li>
                                                <?= $dils['guild6']; ?>:
                                                <b><?php echo wordwrap($row[0]["toplamgold"], 3, '.', TRUE); ?></b>
                                            </li>		
                                        </ul>
                                        <div class="separator margin-top"></div>
                                        <br>
                                    </div>

                                    <div style="clear: both;"></div>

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
