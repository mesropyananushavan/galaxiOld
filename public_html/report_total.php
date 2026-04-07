<?php
$sidebar='report_total';
include('config.php');
if(!isset($_GET['start_date'])){
  $_GET['end_date']=date('Y-m-d');
  $_GET['start_date']=date('Y-m-d',strtotime("-1 month"));
}

$sexs = mysql_query("SELECT `sex`,COUNT(`id`) as `count` FROM `clients` WHERE `deleted`=0 GROUP BY `sex`");
while($sex = mysql_fetch_array($sexs)) $clientsCount[$sex['sex']] = $sex['count'];
$clientsCount['total'] = $clientsCount['male']+$clientsCount['female'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charcheck="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">

  <title>Galaxy Group</title>

  <link href="css/style.default.css" rel="stylesheet">
  <link href="css/ajaxupload/style.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="js/bootstrap-datepicker/css/datepicker.css" />
  <link rel="stylesheet" type="text/css" href="js/bootstrap-daterangepicker/daterangepicker-bs3.css" />
  <link rel="stylesheet" type="text/css" href="js/bootstrap-datetimepicker/css/datetimepicker.css" />
</head>
<body>
<!-- Preloader -->
<div id="preloader">
    <div id="status"><i class="fa fa-spinner fa-spin"></i></div>
</div>
<section>
  <? include("sidebar.php"); ?>
  <!-- leftpanel -->
  <div class="mainpanel">
    <? include("header.php"); ?>
    <!-- headerbar -->
    <div class="contentpanel">    
      <div class="row">
        <div class="col-md-8">
          <div class="panel panel-default">
            <div class="panel-heading">
              <div class="input-group input-large">
                  <input type="text" class="form-control dpd1" name="from" value="<?=$_GET['start_date'];?>">
                  <span class="input-group-addon">ից</span>
                  <input type="text" class="form-control dpd2" name="to" value="<?=$_GET['end_date'];?>">
                  <span class="input-group-btn">
                    <button class="btn btn-primary dateRangeFilterBtn" type="button" style="padding: 8px 15px;" disabled>Ֆիլտրել</button>
                </span>
              </div>
            </div><!-- panel-heading -->
            <div class="panel-body">
              <ul class="nav nav-pills nav-stacked">
                <? $points = array(100000,250000,500000,750000,1000000);
                foreach($points as $point){
                  $count = mysql_query("SELECT `id` FROM `checks` WHERE `deleted`=0 AND DATE(`create_date`) BETWEEN '".$_GET['start_date']."' AND '".$_GET['end_date']."' GROUP BY `client_id` HAVING SUM(`total_price`)>=".$point)
                ?>
                <li>
                  <a href="#">
                    <span class="badge pull-right"><?=mysql_num_rows($count)?> հոգի</span>
                    <?=$point?>+
                  </a>
                </li>
                <? } ?>
              </ul>
            </div>
          </div><!-- panel -->
        </div>
        <div class="col-md-4">
          <div class="panel panel-success panel-stat">
            <div class="panel-heading">
              <div class="stat">
                <div class="row">
                  <div class="col-xs-4">
                    <img src="images/is-user.png" alt="">
                  </div>
                  <div class="col-xs-8">
                    <small class="stat-label">ընդհանուր հաճախորդ</small>
                    <h1><?=$clientsCount['total']?></h1>
                  </div>
                </div><!-- row -->
                <div class="mb15"></div>
                <div class="row">
                  <div class="col-xs-6">
                    <small class="stat-label">արական</small>
                    <h4><?=round($clientsCount['male']*100/$clientsCount['total'],1)?> %</h4>
                  </div>
                  <div class="col-xs-6">
                    <small class="stat-label">իգական</small>
                    <h4><?=round($clientsCount['female']*100/$clientsCount['total'],1)?> %</h4>
                  </div>
                </div><!-- row -->
              </div><!-- stat -->
            </div><!-- panel-heading -->
          </div>
        </div>
      </div>                    
    </div><!-- contentpanel -->  
  </div><!-- mainpanel -->
</section>
<script src="js/jquery-1.10.2.min.js"></script>
<script src="js/jquery-migrate-1.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/toggles.min.js"></script>
<script src="js/retina.min.js"></script>
<script src="js/jquery.cookies.js"></script>
<script src="js/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script src="js/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js"></script>
<script type="text/javascript" src="js/bootstrap-daterangepicker/moment.min.js"></script>
<script type="text/javascript" src="js/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="js/custom_datepicker.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
<script>
$(".dateRangeFilterBtn").click(function() {
  window.location.href = '?start_date='+$('.dpd1').val()+'&end_date='+$('.dpd2').val();
});
</script>
</body>
</html>