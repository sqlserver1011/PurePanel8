   <aside class="sidebar">
    <div class="shop-block">
        <div class="shop ninja">
            <p>MaxiCard E-Pin Al</p>
            <span>Bonus ile al.</span>
            <a href ="http://www.maxigame.org/k/296-maxicard.php" target="_blank" class="blue-a">YÜKLE</a>
	
        </div>
        <div class="shop sura">
            <p>RANKINGS</p>
            <span>The best players, guilds</span>
            <a href="ranking.php" class="blue-a green-a">VIEW NOW</a>
        </div>
        <div class="shop shaman">
            <p>SEARCH</p>
            <span>Search Player & Guild</span>
            <a href="search.php" class="gold-a">VIEW NOW</a>
        </div>
    </div>
    <div class="login-block">
        <div class="login-block-b">
		 <?php if(!isset($_SESSION['guardf'])){ ?>  
                            <form class="login-form block-p" id="login-form">
                    <div class="login-title">
                        <span>OR <i class="fa fa-arrow-right"></i>&nbsp;&nbsp;<a href="register.php"><?= $dils['register']; ?></a></span><?= $dils['login']; ?>
                    </div>
					 <div id="loginstart"></div>

                            <input type="hidden" name="login"/>
                            <p><input type="text" name="username" placeholder="<?= $dils['login1']; ?>"
                                      id="logusername"></p>
                            <p><input type="password" name="pass" placeholder="<?= $dils['login2']; ?>"
                                      id="logpassword"></p>
                            <button type="submit" class="login-button button-n"><?= $dils['login']; ?></button>
                            <div style="margin-top: 10px">
                                <a style="color:white;"  class="margin-top-5" href="lostpassword.php"><?= $dils['unuttum']; ?> ?</a>
                             
                            </div>
  		<?php }else {
			echo '  
                            <div class="block-p">
                    <div class="login-title">
                        sawwas123                    </div>
                    <ul class="widget-categories">
                        <li><b>Silk : </b>: '.$_SESSION['silk'].' Silk</li>
                        <li>
                            <b>TL : </b>: '.$_SESSION['tlmiktari'].' <i class="fa fa-try"></i>                        </li>
                        <li><a href="/user">User Panel</a></li>
                         <li><a href="/user/maxicard.php" target="_blank">Maxicard E-Pin Yükle</a></li>
                        <li><a href="exit.php">Logout</a></li>
                    </ul>
                </div>
		 ';
		}?>                                       
                </form>
                    </div>
    </div>
    <div class="widget-schedule">
	<div class="mb-1">
    <h4 class="title-divider">
	<div class="sidebar-title">
        <span><?=$dils['server'];?></span>
    </h4>
	<br>
    <div class="text-center">

       <table class="table">
         
            <tbody>
  <tr>
 <td><span style="color:gold;"><i class="fa fa-fw fa-chevron-circle-down"></i></span> Level Cap</td>
      <td ><?= $rowayar[0]['levelcap']; ?></td>

	</tr>
	  <tr>
 <td><span style="color:gold;"><i class="fa fa-fw fa-book"></i></span> Mastery Cap</td>
      <td ><?= $rowayar[0]['masterycap']; ?></td>

	</tr>
	  <tr>
 <td><span style="color:gold;"><i class="fa fa-fw fa-flask"></i></span> Exp Rate</td>
  <td ><?= $rowayar[0]['exprate']; ?></td>

	</tr>
	  <tr>
 <td><span style="color:gold;"><i class="fa fa-fw fa-archive"></i></span> Sp Rate</td>
  <td ><?= $rowayar[0]['sprate']; ?></td>

	</tr>
	  <tr>
 <td><span style="color:gold;"><i class="fa fa-fw fa-star"></i></span> Silk</td>
  <td ><?= $rowayar[0]['baslangic']; ?></td>

	</tr>	
                  </tbody>
            <!--Table body-->
          </table>
          <!--Table--> 
 

    </div>
</div>

<script>
function tTimer(iEndTimeStamp, iTimeStamp, sElement) {
    iTimeStamp = iTimeStamp - Math.round(+new Date() / 1000) - iEndTimeStamp;
    if (iTimeStamp < 0) {
        jQuery('#' + sElement).html('<font color="green">Aktif</font>');
        return false;
    }
    diffDay = iTimeStamp / (3600 * 24 );
    diffDay = diffDay.toString();
    diffDay = diffDay.split(".");
    diffHour = iTimeStamp / 3600 % 24;
    diffHour = diffHour.toString();
    diffHour = diffHour.split(".");
    diffMin = iTimeStamp / 60 % 60;
    diffMin = diffMin.toString();
    diffMin = diffMin.split(".");
    diffSek = iTimeStamp % 60;
    diffSek = diffSek.toString();
    diffSek = diffSek.split(".");
    if (diffDay[0] != 0) {
        jQuery('#' + sElement).html(diffDay[0] + ':' + checkLength(diffHour[0]) + ':' + checkLength(diffMin[0]) + ':' + checkLength(diffSek[0]));
        return true;
    } else {
        jQuery('#' + sElement).html(checkLength(diffHour[0]) + ':' + checkLength(diffMin[0]) + ':' + checkLength(diffSek[0]));
        return true;
    }
}

function checkLength(sString) {
    sString = sString.toString();
    if (sString.length == 1) {
        sString = '0' + sString;
    }
    return sString;
}
</script>
        <div class="sidebar-title">
		
            <?=$dils['schedule'];?>
        </div>
        <div class="block-bt" id="timers" style="padding: 25px 15px; ">
            <table class="table">
              <?php include('fonksiyonlar/ekstra.tpl'); ?>                                   
                            </table>
        </div>

    </div>

    <div class="widget-fortress">
        <div class="sidebar-title">
            Fortress War
        </div>
        <div class="block-bt" style="padding: 25px 25px; ">
            <div class="fortress-wrapper">
<?php $dosyaAdi = "kaleayar.txt";
$cache = "cache/".$dosyaAdi;
$sure = $rowayar[0]['genelcache'];

	if (time() - $sure < filemtime($cache)){
		readfile($cache);
	}else {
		
		unlink($cache);
		ob_start(); ?>

  <?php $aliance =  $users->link->db_conn_shard->query("SELECT b.name,b.ID,a.*,(select jangan from Panel..kaleayar where id = 1) as jangan,(select hotan from Panel..kaleayar where id = 1) as hotan,(select bandit from Panel..kaleayar where id = 1) as bandit,(select cons from Panel..kaleayar where id = 1) as cons from _SiegeFortress as a inner join _Guild b on b.ID=a.GuildID");
$rows = $aliance->fetchAll();
foreach($rows as $row){
 ?>    
<?php if($row['FortressID'] == 1){ ?> 
<?php if($rows[0]['jangan'] == 1){ ?> 
<div id="jangan_fortress" class="fortress">
<h3>Jangan Fortress</h3>
<div class="guildname"><?php if($row['name'] == dummy){ echo $dils['fortress']; }else{ echo '<a href="guildinfo.php?q='.$row['ID'].'">'.$row['name'].'</a>'; } ?></div>
<div class="guildtax">Tax: %<?php echo $row['TaxRatio']; ?></div>
  </div>

		<?php } ?>
	<?php } ?>
<?php if($row['FortressID'] == 3){ ?> 
<?php if($rows[0]['hotan'] == 1){ ?> 
<div id="hotan_fortress" class="fortress">
<h3>Hotan Fortress</h3>
<div class="guildname"><?php if($row['name'] == dummy){ echo $dils['fortress']; }else{ echo '<a href="guildinfo.php?q='.$row['ID'].'">'.$row['name'].'</a>'; } ?></div>
<div class="guildtax">Tax: %<?php echo $row['TaxRatio']; ?></div>
  </div>


	<?php } ?>
	<?php } ?>	
<?php if($row['FortressID'] == 6){ ?> 
<?php if($rows[0]['bandit'] == 1){ ?> 
<div id="bandit_fortress" class="fortress">
<h3>Bandit Fortress</h3>
<div class="guildname"><?php if($row['name'] == dummy){ echo $dils['fortress']; }else{ echo '<a href="guildinfo.php?q='.$row['ID'].'">'.$row['name'].'</a>'; } ?></div>
<div class="guildtax">Tax: %<?php echo $row['TaxRatio']; ?></div>
  </div>

	<?php } ?>
<?php } ?>		
<?php if($row['FortressID'] == 4){ ?> 
<?php if($rows[0]['cons'] == 1){ ?> 
<div id="constantinople_fortress" class="fortress">
<h3>Constantinople Fortress</h3>
<div class="guildname"><?php if($row['name'] == dummy){ echo $dils['fortress']; }else{ echo '<a href="guildinfo.php?q='.$row['ID'].'">'.$row['name'].'</a>'; } ?></div>
<div class="guildtax">Tax: %<?php echo $row['TaxRatio']; ?></div>
  </div>

	<?php } ?>	
	<?php } ?>	
<?php } ?>
                     <?php 		
$ac = fopen($cache, "w+");
fwrite($ac, ob_get_contents());
fclose($ac);		
ob_end_flush();
}
?>  			

                                        <div style="clear: both"></div>
            </div>
        </div>
    </div>

    <div class="best-players">
    <div class="sidebar-title best-players-title">
        BEST CHARACTERS <span>TOP<b>5</b></span>
    </div>
    <div class="top-players block-bt" style="padding: 25px 15px;">
        <!--        <div class="player-info">-->
        <!--            <div class="top-number"><img src="nors_theme_data/images/highscore/1.png" width="14" height="15"-->
        <!--                                         class="top5-rank-img"></div>-->
        <!--            <div class="top-ava">-->
        <!--                <img src="nors_theme_data/images/faces/0.png">-->
        <!--                <img src="nors_theme_data/images/faces/0.png" class="blur-avatar">-->
        <!--            </div>-->
        <!--            <div class="top-name"><span class="top3-rank-text font-weight-bold">MertBASKAN</span></div>-->
        <!--            <div class="top-r">-->
        <!--                <span>Lv. 120</span> <a href="index033a.php?GoPage=GetPlayerDetail&amp;pName=MertBASKAN"-->
        <!--                                        class="green-a profile-button">VIEW INFO</a>-->
        <!--            </div>-->
        <!--        </div>-->
    </div>
</div>

<div class="best-guilds">
    <div class="sidebar-title best-guilds-title"> BEST GUILDS <span>TOP<b>5</b></span></div>
    <div class="top-guilds block-bt" style="padding: 25px 15px;">
        <!--        <div class="player-info">-->
        <!--            <div class="top-number"><img src="nors_theme_data/images/highscore/1.png" width="14" height="15"-->
        <!--                                         class="top5-rank-img"></div>-->
        <!--            <div class="top-ava">-->
        <!--                <img src="nors_theme_data/images/empires/1.png" alt="">-->
        <!--                <img src="nors_theme_data/images/empires/1.png" alt="" class="blur-avatar">-->
        <!--            </div>-->
        <!--            <div class="top-name"><span class="top3-rank-text font-weight-bold">TheMoruQ</span></div>-->
        <!--            <div class="top-r">-->
        <!--                <span>19600</span> <a href="indexafeb.php?GoPage=GetGuildDetail&amp;gName=TheMoruQ"-->
        <!--                                      class="gold-a profile-button">VIEW INFO</a>-->
        <!--            </div>-->
        <!--        </div>-->
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $('.top-players').append('<div class="loaderHorizontal"></div>');
        $('.top-guilds').append('<div class="loaderHorizontal"></div>');
        $.post('ranks.php', {action: 'player-mini'})
            .done(function (data) {
                $('.top-players').html(data).show('blind');
            })
            .fail(function (data) {
                $('.top-players').html('Operation Failed.').show('blind');
            });
        $.post('ranks.php', {action: 'guild-mini'})
            .done(function (data) {
                $('.top-guilds').html(data).show('blind');
            })
            .fail(function (data) {
                $('.top-guilds').html('Operation Failed.').show('blind');
            });
    });
</script>
    <div class="widget">
        <div class="sidebar-title">
            <?= $dils['maxi']; ?>
        </div>
        <div class="block-bt" style="padding: 25px 25px; ">
            <div style="text-align: center;">
                      <a href="http://www.maxigame.com/odeme-secenekleri.php" target="_blank"><img
                    src="maxicard/img/sol_banner.gif"></a>
            </div>
        </div>
    </div>

    <div class="widget">
        <div class="sidebar-title">
            <?= $dils['sponsor']; ?>
        </div>
        <div class="block-bt" style="padding: 25px 25px; ">
    <div style="text-align: center; margin-bottom: 10px">
        <a href="https://maxigame.com" title="Maxigame" target="_blank">
            <img src="https://www.maxigame.com/forum/images/maxigamelogo.png" style="width: 160px; height: auto;"/>
        </a>
    </div>
	
    <div style="text-align: center; margin-bottom: 10px">
        <a href="http://www.vsro.org/" title="Vsro.org" target="_blank">
            <img src="https://www.vsro.org/styles/default/xenforo/xenforo-logo2x.png" style="width: 190px; height: auto;"/>
        </a>
    </div>

    <div style="text-align: center; margin-bottom: 10px">
        <a href="http://www.maxiguard.org" title="Maxiguard" target="_blank">
            <img src="https://i.hizliresim.com/5g6lVd.png" style="width: 190px; height: auto;"/>
        </a>
    </div>  
        </div>
    </div>
</aside>
    </div>