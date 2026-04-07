<?php
$sidebar='clients_mails';
include('config.php');
if(!isset($_GET['start_date'])){
  $_GET['end_date']=date('Y-m-d');
  $_GET['start_date']=date('Y-m-d',strtotime("-1 week"));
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
                    <th>Հաճախորդ</th>
                    <th>Էլփոստ</th>
                    <th>Գրանցման ամսաթիվ</th>  
                 </tr>
              </thead>
              <tbody>
              <? 
              $clients = mysql_query("SELECT `id`,`email`,CONCAT(`first_name`,' ',`last_name`) as `name`,DATE_FORMAT(`create_date`,'%d.%m.%y') as `create_date` FROM `clients` WHERE `deleted`=0 AND DATE(`create_date`)>='".$_GET['start_date']."' AND DATE(`create_date`)<='".$_GET['end_date']."'");
              while($client=mysql_fetch_array($clients)){
              ?>
                 <tr>
                    <td><?=$client['id']?></td>
                    <td><?=$client['name']?></td>
                    <td><?=$client['email']?></td>
                    <td><?=$client['create_date']?></td>
                 </tr>
              <? } ?>
              </tbody>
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
</script>
</body>
</html>