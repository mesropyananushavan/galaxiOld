<div class="headerbar">
    <a class="menutoggle"><i class="fa fa-bars"></i></a>
    <div class="header-right">
        <ul class="headermenu">
            <li>
                <div class="btn-group">
                  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                    <img src="images/photos/loggeduser.png" alt="">
                    <?=mysql_result(mysql_query("SELECT `username` FROM `users` WHERE `id`='".$_SESSION['user_id']."'"), 0) ?>
                    <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-usermenu pull-right">
                    <li><a href="user.php"><i class="glyphicon glyphicon-cog"></i> Պրոֆիլ</a></li>
                    <li><a href="ajax.php?logout=1"><i class="glyphicon glyphicon-log-out"></i> Ելք համակարգից</a></li>
                  </ul>
                </div>
            </li>
        </ul>
    </div>
</div>