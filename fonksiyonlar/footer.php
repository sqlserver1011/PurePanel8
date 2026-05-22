   <footer class="footer">
<!--        <div class="footer-links-block">-->
<!--            <div class="footer-links-block-i">-->
<!--                <div class="footer-top">-->
<!--                    <div class="footer-logo">-->
<!--                        <a href="indexa36e.php?GoPage=Home"></a>-->
<!--                    </div>-->
<!--                    <div class="footer-s">-->
<!--                        <span><a href="register.php">Kayıt Ol</a></span>-->
<!--                        <span><a href="lostpassword.php">Şifremi Unuttum</a></span>-->
<!--                        <span><a href="contact.php">İletİşim</a></span>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->

        <div class="footer-nav">
            <div class="soc-links">
                    <a href="<?php echo $rowayar[0]['facebook']; ?>" target="_blank"
       class="facebook"></a>
<a href="<?php echo $rowayar[0]['youtube']; ?>" target="_blank" class="inst"></a>
<a href="<?php echo $rowayar[0]['twitter']; ?>" target="_blank" class="twitter"></a>
            </div>
            <div class="f-menu">
                <ul>
                    <li><a href="index.php"><?= $dils['anasayfa']; ?></a></li>
                    <li><a href="download.php"><?= $dils['download']; ?></a></li>
                    <li>
                        <a href="ranking.php"><?= $dils['rank']; ?></a>
                    </li>
                    <li>
                        <a href="search.php"><?= $dils['search']; ?></a>
                    </li>
                    <li>
                        <a href="userstats.php"><?= $dils['userstats']; ?></a>
                    </li>
                        <li><a href="/user">Donate</a></li>
                    <li><a
                                href="iletisim.php"><?= $dils['iletisim']; ?></a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-info">
            <div class="copyright">
                                Copyright &copy; 2019 <span style="color:white"><?php echo $rowayar[0]['oyunismi']; ?></span>. All rights reserved. | Coded by <a href='http://puresropanel.com'
                                                                                           target='_blank'><span style="color:white">Pure</span></a>
            </div>
            <div id="toTop"></div>
        </div>
    </footer>

        <div>

</body>

</html>
