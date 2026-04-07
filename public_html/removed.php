 <?php
$sidebar='work_history';
include('config.php');
if(!isset($_GET['start_date'])){
  $_GET['end_date']=date('Y-m-d');
  $_GET['start_date']=date('Y-m-d',strtotime("-1 month"));
}


$workers = mysql_query("SELECT ch.* FROM `client_history` ch LEFT JOIN `clients` c ON c.`id` = ch.`client_id` WHERE c.`deleted` = 0");
$removed_id = '';
while($worker=mysql_fetch_array($workers)){
  if($worker['shop_id'] != 0 && $worker['end_date'] != '0000-00-00' && (time()-(60*60*24)) > strtotime($worker['end_date']) && $worker['end_date'] >= $_GET['start_date'] && $worker['end_date'] <= $_GET['end_date']){
    $removed_id = $removed_id.$worker['id'].', ';
  }else if($worker['shop_id'] == 0 && $worker['start_date'] >= $_GET['start_date'] && $worker['start_date'] <= $_GET['end_date']){
    $removed_id = $removed_id.$worker['id'].', ';
  }
}
$removed_id = substr($removed_id, 0, -2);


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
              <div class="col-md-7">
                <h2>Դուրս եկած աշխատողներ</h2>
              </div>
              <div class="col-md-5">
                  <!-- <div class="input-group input-large">
                      <input type="text" class="form-control dpd1" name="from" value="<?=$_GET['start_date'];?>">
                      <span class="input-group-addon">ից</span>
                      <input type="text" class="form-control dpd2" name="to" value="<?=$_GET['end_date'];?>">
                      <span class="input-group-btn">
                        <button class="btn btn-primary dateRangeFilterBtn" type="button" style="padding: 8px 15px;" disabled>Ֆիլտրել</button>
                    </span>
                  </div> -->                    
              </div>
          </div>
          <div class="table-responsive">
            <table border="0" cellspacing="5" cellpadding="5" style="margin-bottom: 10px;">
                <tbody>
                  <tr>
                      <td style="padding-right:6px">From</td>
                      <td><input style="width: 43px; border-radius: 3px; border: 1px solid #CCCCCC;" type="text" class="min" name="min"></td>
                      <td style="width: 13px;"></td>
                      <td style="padding-right:6px">To</td>
                      <td><input style="width: 43px; border-radius: 3px; border: 1px solid #CCCCCC;" type="text" class="max" name="max"></td>
                  </tr>               
                </tbody>
            </table>
            <table class="table table-hover dataTable table-bordered" id="tableExcel">
              <thead>
                 <tr>
                    <th>#</th>                    
                    <th>Անուն ազգանուն</th>
                    <th>Կազմակերպություն</th>
                    <th>Հեռացման/տեղափոխման ամսաթիվ</th>                                                            
                 </tr>
              </thead>
              <tbody>
                <?
                $workers = mysql_query("SELECT ch.*, c.`first_name`, c.`last_name` FROM `client_history` ch LEFT JOIN `clients` c ON c.`id` = ch.`client_id` WHERE ch.`id` in (".$removed_id.") ");

                $index = 1;
                while($worker=mysql_fetch_array($workers)){                         
                ?>
                  <tr>
                      <td><?=$index?></td>
                      <td><?=$worker['first_name']." ".$worker['last_name']?></td>
                      <td><?=$worker['shop_name']?></td>
                      <td><?if($worker['shop_id'] == 0){
                          echo $worker['start_date'];}
                        else{
                          echo $worker['end_date'];}?>
                      </td>                                  
                  </tr>
                <? 
                  $index++;} 
                ?>
              </tbody>              
           </table>
          </div>                
        </div><!-- panel-body -->
      </div><!-- panel -->
        
    </div><!-- contentpanel -->  
  </div><!-- mainpanel -->
</section>
<!-- Modal Edit-->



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

<script src="js/chosen.jquery.min.js"></script>
<script src="js/ajaxupload-min.js"></script>
<script src="js/jquery-ui-1.10.3.min.js"></script>
<script src="js/jquery.maskedinput.min.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
<script>
jQuery(".date").mask("99-99-99");
jQuery(".time").mask("99:99:99");

$(".dateRangeFilterBtn").click(function() {
  window.location.href = '?start_date='+$('.dpd1').val()+'&end_date='+$('.dpd2').val();
});

</script>
</body>
</html>