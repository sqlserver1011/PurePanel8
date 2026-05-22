<?php 
include ('fonksiyonlar/header.tpl');
?>
 <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div class="content-title c-title">
                            <span class="title"><?=$dils['userstats'];?></span>
                        </div>
						<?php if($rowayar[0]['userstats'] == 1) { ?>
<?php $dosyaAdi = "userstats.txt";
$cache = "cache/".$dosyaAdi;
$sure = 230;

	if (time() - $sure < filemtime($cache)){
		readfile($cache);
	}else {
		
		unlink($cache);
		ob_start(); ?>						
                                                                <div id="lineChart" style="height:400px"></div>
                    <br>
                        <div class="table-responsive">
                                              <table class="table table-rankings">
                                <thead>
                                <tr>
                                    <td class="text-center">#</td>
                                    <td class="text-center">İsim</td>
                                    <td class="text-center"><?=$dils['userstats3'];?></td>
                                    <td class="text-center"><?=$dils['userstats4'];?></td>
                                </tr>
                                </thead>
                                <tbody>

								<?PHP 
		$usersa = $users->link->db_conn_pann->query("select top 50 * from _OnlineOffline where Status = 'Online' order by Minutes desc ");

		$ranks = 1;
		$rankss = 1;
		  foreach($usersa as $row){
		  ?>

                                      <tr>
                                        <td class="text-center"><span
                                                class="badge-rank rank-<?php echo $rankss++; ?>"><?php echo $ranks++; ?></span></td>
                                        <td class="text-center">
                                            <b><a href="charinfo.php?q=<?php echo $row['CharID']; ?>"><?php echo $row['Charname']; ?></a></b>
                                        </td>
                                        <td class="text-center"><?php echo $row['mOnline']; ?></td>
                                        <td class="text-center"><?php echo $row['Minutes']; ?> Dakika</td>
                                    </tr>

		  <?php } ?>
                                                                </tbody>
                            </table>
                        </div>
			                 <script type="text/javascript">
                            var chartData = {
                                labels: [<?PHP 
		$blogg = $users->link->db_conn_account->prepare(" SELECT 
      CONVERT(VARCHAR(5), dLogDate, 108) AS [time],
      nUserCount  AS [count]
    FROM SRO_VT_ACCOUNT.dbo._ShardCurrentUser
    WHERE CONVERT(VARCHAR(10), dLogDate, 104) = CONVERT(VARCHAR(10), GETDATE(), 104)
    ORDER BY [time]
  ");
		
		$blogg -> execute();
		$rank = 0;
		  foreach($blogg as $row){
		  ?>'<?php echo $row['time'] ?>',<?php } ?>],
                                counts: [<?PHP 
		$blogg = $users->link->db_conn_account->prepare("
 SELECT 
      CONVERT(VARCHAR(5), dLogDate, 108) AS [time],
      nUserCount AS [count]
    FROM SRO_VT_ACCOUNT.dbo._ShardCurrentUser
    WHERE CONVERT(VARCHAR(10), dLogDate, 104) = CONVERT(VARCHAR(10), GETDATE(), 104)
    ORDER BY [time]
");
		
		$blogg -> execute();
		
		  foreach($blogg as $row){
		  ?> [<?php echo $rank++; ?>,<?php echo $row['count'] + $rowayar[0]['fake']; ?>],<?php } ?>]};

                            jQuery(document).ready(function () {
                                jQuery.plot("#lineChart", [
                                    {data: chartData.counts}
                                ], {
                                    colors: ["#e08821"],
                                    series: {
                                        lines: {show: true},
                                        points: {show: true}
                                    },
                                    grid: {
                                        hoverable: true,
                                        clickable: true,
                                        borderWidth: {
                                            top: 1,
                                            right: 1,
                                            bottom: 1,
                                            left: 1
                                        },
                                        color: "#c8791d"
                                    },
                                    xaxis: {
                                        tickFormatter: function (x) {
                                            return chartData.labels[x];
                                        }
                                    },
                                    yaxis: {
                                        axisMargin: 10,
                                        tickDecimals: 0
                                    },
                                    shadowSize: 1,
                                    tooltip: {
                                        show: true,
                                        content: "<span class='text-danger'><?=$dils['userstats1'];?> %x - %y <?=$dils['userstats2'];?></span>"
                                    }
                                });
                            });
                        </script>
                        <script type="text/javascript" src="media/javascripts/jquery.flot.min.js"></script>
                        <script src="media/javascripts/jquery.flot.resize.min.js"></script>
                        <script src="media/javascripts/jquery.flot.tooltip.min.js"></script> <?php
			$ac = fopen($cache, "w+");
			fwrite($ac, ob_get_contents());
			fclose($ac);
		
		ob_end_flush();
		
		
	}

?>                                  
							<?php }else{
										echo'<div class="alert alert-danger text-center">
'.$dils['userstatsh'].'
</div></p>';
							} ?>								
             </div>
                </div>
            </div>
        </main>
              <?php include("fonksiyonlar/sag.tpl"); ?> 


    <?php include('fonksiyonlar/footer.php'); ?>
