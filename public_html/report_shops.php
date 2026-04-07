<?php
$sidebar='report_shops';
include('config.php');
if(!isset($_GET['start_date'])){
  $_GET['end_date']=date('Y-m-d');
  $_GET['start_date']=date('Y-m-d',strtotime("-1 month"));
}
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
  <link href="css/jquery.datatables.css" rel="stylesheet">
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
      <div class="panel panel-default">
        <div class="panel-body">
          <div class="row m-bot15">
              <div class="col-md-5 col-md-offset-7">
                  <div class="input-group input-large">
                      <input type="text" class="form-control dpd1" name="from" value="<?=$_GET['start_date'];?>">
                      <span class="input-group-addon">ից</span>
                      <input type="text" class="form-control dpd2" name="to" value="<?=$_GET['end_date'];?>">
                      <span class="input-group-btn">
                        <button class="btn btn-primary dateRangeFilterBtn" type="button" style="padding: 8px 15px;" disabled>Ֆիլտրել</button>
                    </span>
                  </div>                    
              </div>
          </div>
          <div class="table-responsive">
            <table class="table table-hover dataTable table-bordered" id="tableExcel">
              <thead>
                 <tr>
                    <th>#</th>
                    <th>Խանութ</th>
                    <th>Չեքերի քանակ</th>
                    <th>Գումար</th>
                    <th>Միավոր</th>
                    <th>Ստացած նվերներ</th>
                    <th>Վերցված նվերներ</th>
                 </tr>
              </thead>
              <tbody>
              <? 
              $gifts = mysql_query("SELECT g.`shop_id`,COUNT(h.`id`) as `count` FROM `gifts_history` h LEFT JOIN `gifts` g ON h.`gift_id`=`g`.`id` WHERE DATE(`h`.`create_date`)>='".$_GET['start_date']."' AND DATE(`h`.`create_date`)<='".$_GET['end_date']."' AND `h`.`deleted`=0 GROUP BY g.`shop_id`");
              while($gift = mysql_fetch_array($gifts)) $gh[$gift['shop_id']]['geted'] = $gift['count'];

              $gifts = mysql_query("SELECT g.`shop_id`,COUNT(h.`id`) as `count` FROM `gifts_history` h LEFT JOIN `gifts` g ON h.`gift_id`=`g`.`id` WHERE DATE(`h`.`create_date`)>='".$_GET['start_date']."' AND DATE(`h`.`create_date`)<='".$_GET['end_date']."' AND `h`.`deleted`=0 AND `h`.`geted`=1 GROUP BY g.`shop_id`");
              while($gift = mysql_fetch_array($gifts)) $gh[$gift['shop_id']]['taked'] = $gift['count'];

              while($shop = mysql_fetch_array($shops)) $shopName[$shop['id']] = $shop['name'];
              $checks = mysql_query("SELECT `s`.`name`,SUM(`c`.`total_price`) as `total_price`,SUM(`c`.`get_points`) as `get_points`,COUNT(`c`.`id`) as `check_count`,`shop_id` FROM `shops` s LEFT JOIN `checks` c ON c.`shop_id`=s.`id` WHERE DATE(`c`.`create_date`)>='".$_GET['start_date']."' AND DATE(`c`.`create_date`)<='".$_GET['end_date']."' AND `c`.`deleted`=0 GROUP BY `c`.`shop_id` ORDER BY `check_count`");
              while($check=mysql_fetch_array($checks)){
              ?>
                 <tr data-id="<?=$check['shop_id']?>">
                    <td><?= ++$quantity?></td>
                    <td><?=$check['name'];?></td>
                    <td><?=$check['check_count']?></td>
                    <td><?=$check['total_price']?></td>
                    <td><?=$check['get_points']?></td>
                    <td><?=(int)$gh[$check['shop_id']]['geted']?></td>
                    <td><?=(int)$gh[$check['shop_id']]['taked']?></td>
                 </tr>
              <? } ?>
              </tbody>
              <tfoot>
                <th>Ընդհանուր</th>
                <th></th>
                <th class="total-sum"></th>
                <th class="total-sum"></th>
                <th class="total-sum"></th>
                <th class="total-sum"></th>
                <th class="total-sum"></th>
              </tfoot>
           </table>
          </div>                
        </div><!-- panel-body -->
      </div><!-- panel -->       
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

<script src="js/jquery.datatables.min.js"></script>
<script src="js/DT_bootstrap.js"></script>
<script type="text/javascript" src="js/advanced-datatable/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="js/advanced-datatable/buttons.html5.js"></script>
<script type="text/javascript" src="js/advanced-datatable/jszip.min.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
<script>
$(".dateRangeFilterBtn").click(function() {
  window.location.href = '?start_date='+$('.dpd1').val()+'&end_date='+$('.dpd2').val();
});

$("#tableExcel tbody tr").click(function(){
  window.location.href = './report_shop.php?id='+$(this).attr("data-id")+'&start_date='+$('.dpd1').val()+'&end_date='+$('.dpd2').val();
})
</script>
</body>
</html>