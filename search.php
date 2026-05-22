<?php 
include ('fonksiyonlar/header.tpl');

?>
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
                            <span class="title"><?=$dils['search'];?></span>
                        </div>
                        <div id="idSearchForm">
                            <div class="form-inline">
                                <label for="idSelectValue"></label>
                                <select id="idSelectValue" class="form-control">
                                    <option value="player">Player</option>
                                    <option value="guild">Guild</option>
                                </select>
                                <input id="searchInput" type="text" placeholder="Player / Guild name"
                                       class="form-control"/>
                                <button onclick="doAjaxSearch();" class="search-button"><i
                                            class="fa fa-search"></i></button>
                            </div>
                        </div>
                        <hr>
                        <div id="ajaxloader"></div>
                        <div id="ranking-result">


                    </div>
         
                </div>
                   <script type="text/javascript">
                        var xhr, fastSearch, searchType = 'player';

                        $('#searchInput').keydown(function () {
                            if (xhr && xhr.readyState != 4) {
                                xhr.abort();
                            }
                            window.clearTimeout(fastSearch);
                            fastSearch = window.setTimeout(function () {
                                doAjaxSearch();
                            }, 500);
                        });

                        function doAjaxSearch() {
                            var sValue = $('#searchInput').val().replace(/[^a-zA-Z0-9_]/gi, ''), loader = $('#ajaxloader');
                            if (sValue.length < 2) {
                                return;
                            }
                            if (xhr && xhr.readyState != 4) {
                                xhr.abort();
                            }

                            loader.append('<div class="loaderHorizontal"></div>');
                            $('#ranking-result').empty().show('blind');
                           $.post('ranks.php?name='+sValue,{action:searchType})
                                .done(function (data) {
                                    loader.find('.loaderHorizontal').remove();
                                    $('#ranking-result').html(data).show('blind');
                                })
                                .fail(function (data) {
                                    loader.find('.loaderHorizontal').remove();
                                    $('#ranking-result').html('Request Failed.').show('blind');
                                });

                            return false;
                        }

                        $('#idSelectValue').click(function () {
                            var sel = document.getElementById('idSelectValue');
                            if (sel.options[sel.selectedIndex].value == 'guild') {
                                searchType = 'guild';
                            } else {
                                searchType = 'player';
                            }
                        });
                    </script>

 
			<script type="text/javascript">
                    $(document).ready(function () {
                        var loader = $('#ranking').find('#ajaxloader');

                        loader.append('<div class="loaderHorizontal"></div>');
                        $.post('ranks.php', {action: 'playerrank'})
                            .done(function (data) {
                                loader.find('.loaderHorizontal').remove();
                                $('#ranking-result').html(data).show('blind');
                            })
                            .fail(function () {
                                loader.find('.loaderHorizontal').remove();
                                $('#ranking-result').html('İşlem gerçekleştirilemedi.').show('blind');
                            });

                        return false;
                    });

                    $('#ranking-menu').find('a').click(function () {
                        var btn = $(this), link = btn.data('link'), loader = $('#ranking').find('#ajaxloader'), title = btn.text();
                        remo.loaderOn();
                        $('#ranking-result').empty().show('blind');
                        $.post('ranks.php', link)
                            .done(function (data) {
                                btn.parent().find('.active').removeClass('active');
                                btn.addClass('active');
                                $('#ranking-title').find('span').text(title);
                                remo.loaderOff();
                                $('#ranking-result').html(data).show('blind');
                            })
                            .fail(function (data) {
                                remo.loaderOff();
                                $('#ranking-result').html('İşlem gerçekleştirilemedi.').show('blind');
                            });

                        return false;
                    })
                </script>
                  
                </div>
            </div>
        </main>
        
		<?php include("fonksiyonlar/sag.tpl"); ?> 

    <?php include('fonksiyonlar/footer.php'); ?>