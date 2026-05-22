<?php 
include ('fonksiyonlar/header.tpl');
?>	
<head>
  <style>
  
 .trophyFirst {
    color: #F1A90E
}

.trophySecond {
    color: #b7b6b6
}

.trophyThird {
    color: #a74c39
}
    .hs_table a {
      color: #ffffff;
    }
</style>
           <div class="content-block-info">
                <div class="left-content-block-info">
                    <div class="news-block">
                        <div class="content-title c-title">
                            <span class="title"><?=$dils['rank'];?></span>
                        </div>
                        <div style="display: inline-block; width: 215px">
                            <ul id="ranking-menu" class="ranking-nav ranking-nav-section-menu mb-4 py-3">
                                <li class="ranking-nav-header">Menu</li>
                                <li><a href="#" class="ranking-nav-link first active" data-link="playerrank"><span>Player Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="guildrank"><span>Guild Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="unionrank"><span>Union Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="uniquerank"><span>Unique Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="thiefrank"><span>Thief Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="traderrank"><span>Trader Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="hunterrank"><span>Hunter Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="honorrank"><span>Honor Rank</span>
                                        <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="pvprank"><span>PvP Rank</span> <i
                                                class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link"
                                       data-link="extunique"><span>Unique Anlık</span> <i
                                                class="fa fa-angle-right"></i></a></li>
                                <li><a href="#" class="ranking-nav-link" data-link="extpvp"><span>PvP Anlık</span> <i
                                                class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                        <div style="display: inline-block; width: 627px; padding-left: 15px;" id="ranking">
                            <h3 id="ranking-title" class="fsize-20 mb20"><span>Player Rank</span></h3>
                            <div id="ajaxloader"></div>
                            <div id="ranking-result">

                            </div>
                        </div>
                        <script type="text/javascript">
                            $(document).ready(function () {
                                var loader = $('#ajaxloader');

                                loader.html('<div class="loaderHorizontal"></div>');
                                $.post('ranks.php', {action: 'playerrank'})
                                    .done(function (data) {
                                        loader.find('.loaderHorizontal').remove();
                                        $('#ranking-result').html(data).show('blind');
                                    })
                                    .fail(function () {
                                        loader.find('.loaderHorizontal').remove();
                                        $('#ranking-result').html('Bad request.').show('blind');
                                    });

                                return false;
                            });

                            $('#ranking-menu').find('a').click(function (e) {
                             var btn = $(this), link = btn.data('link'), loader = $('#ranking #ajaxloader'),
                                    title = btn.text();

                                loader.html('<div class="loaderHorizontal"></div>');
                                $('#ranking-result').empty().show('blind');
                                $.post('ranks.php', {action: link})
                                    .done(function (data) {
                                      btn.parents(':eq(1)').find('.active').removeClass('active');
                                        btn.addClass('active');
                                       
                                        $('#ranking-title').text(title);
                                        loader.find('.loaderHorizontal').remove();
                                        $('#ranking-result').html(data).show('blind');
                                    })
                                    .fail(function (data) {
										 $('#ranking-menu').find('li.active').removeClass('active');
                                        loader.find('.loaderHorizontal').remove();
                                        $('#ranking-result').html('Bad request.').show('blind');
                                    });

                                return false;
                            })
                        </script>
                                         </div>
                </div>
            </div>
        </main>

		<?php include("fonksiyonlar/sag.tpl"); ?> 

    <?php include('fonksiyonlar/footer.php'); ?>