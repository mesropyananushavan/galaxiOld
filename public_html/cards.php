<?php
$sidebar='cards';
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
              <div class="col-md-7">
                <div class="ckbox ckbox-success">
                  <input type="checkbox" id="checkboxSuccess" <?=$_SESSION['deleted']?'checked':''?> />
                  <label for="checkboxSuccess">Ցուցադրել ջնջվածները</label>
                </div>
              </div>
              <div class="col-md-5">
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
                    <th>Ամսաթիվ</th>
                    <th>Քարտապանի անուն ազգանուն</th>
                    <th>Քարտ</th> 
                    <th>Քարտի հին տեսակը</th>
                    <th>Քարտի տեսակը</th>
                    <th>Մեկնաբանություն</th>                    
                 </tr>
              </thead>
              <tbody>
                <? $cardHistory = mysql_query("SELECT ch.*, crd.`card_id` as `card_id`, ct.`type` as `type`, c.`id` as `client_id`, c.`first_name` as `name`, c.`last_name` as `lastName` FROM `card_history` ch LEFT JOIN `clients` c ON ch.`client_id` = c.`id` LEFT JOIN `card_type` ct ON ch.`type_id` = ct.`id` LEFT JOIN `cards` crd ON crd.`id` = ch.`card_id` WHERE DATE(`ch`.`create_date`)>='".$_GET['start_date']."' AND DATE(`ch`.`create_date`)<='".$_GET['end_date']."' AND c.`deleted` = 0");
                $index = 1;
                while($history=mysql_fetch_array($cardHistory)){            
                ?>
                      <tr>
                          <td><?=$index?></td>
                          <td><?=$history['create_date']?></td>
                          <td><?=$history['name'].' '.$history['lastName']?></td>
                          <td><?  if($oldCard[$history['client_id']] != $history['card_id'] && $oldCard[$history['client_id']] !=''){ 
                                $old = " (".$oldCard[$history['client_id']].")";
                              }else{
                                $old = "";
                              }
                          echo $history['card_id'].' '.$old?></td>
                          
                          <td><?=$oldType[$history['client_id']]?></td>
                          <td><?=$history['type']?></td>
                          <td><?=$history['comment']?></td>                    
                      </tr>
                  <? $oldType[$history['client_id']] =  $history['type'];
                     $oldCard[$history['client_id']] =  $history['card_id'];
                     $index++;
                  } ?>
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
//upload image
$('.uploader_div').ajaxupload({
    url:'upload.php',
    remotePath:'images/upload/checks/',
    thumbHeight:900,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:900,     //max thumbnial width if set generate thumbnial of images on server side
    thumbPostfix:'',  //set the post fix of generated thumbs, default filename_thumb.ext,
    thumbPath:'images/upload/checks/',
    autoStart: true,
    onSelect: function(file_name){
         $('.ax-file-list li:not(:last)').remove();
    },
    success: function(file_name){
         $('.ax-progress-info').html(file_name);
         $('.photo_uploaded').val(file_name);
    }
});

jQuery(".date").mask("99-99-99");
jQuery(".time").mask("99:99:99");

$(".dateRangeFilterBtn").click(function() {
  window.location.href = '?start_date='+$('.dpd1').val()+'&end_date='+$('.dpd2').val();
});

</script>
</body>
</html>