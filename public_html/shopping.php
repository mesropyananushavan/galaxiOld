<?php
$sidebar='cardholders';
include('config.php');
if(!isset($_GET['start_date'])){
  $_GET['end_date']=$_GET['start_date']=date('Y-m-d');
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
      <div class="panel panel-default panel-alt">
          <div class="panel-body">
            <form>
              <input type="text" class="form-control" placeholder="Մուտքագրեք չեքի ֆիսկալ համարը" name="search" value="<?=$_GET['search']?>">
              <button class="btn btn-white btn-block mt10">Փնտրել չեք</button>
            </form><!-- tab-content -->
          </div><!-- panel-body -->
      </div>  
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
                    <th>Հաճախորդ</th>
                    <th>Խանութ</th>
                    <th>Ֆիսկալ համար</th>
                    <th>Ամսաթիվ</th>
                    <th>Գումար</th>
                    <th>Միավոր</th>
                    <th><i class="fa fa-trash-o"></i></th>
                 </tr>
              </thead>
              <tbody>
              <? 
              if(isset($_GET['search'])) 
                $checks = mysql_query("SELECT * FROM `checks` WHERE `fiscal_number`='".$_GET['search']."' AND ".checkDeleted());
              else 
                $checks = mysql_query("SELECT * FROM `checks` WHERE DATE(`create_date`)>='".$_GET['start_date']."' AND DATE(`create_date`)<='".$_GET['end_date']."' AND ".checkDeleted());

              while($check=mysql_fetch_array($checks)){
              ?>
                 <tr data-id="<?=$check['id'];?>" class="<? echo $check['deleted']?'deleted ':''; echo $access[3]?'':'no-permission';?>">
                    <td><?=$check['id'];?></td>
                    <td><?=mysql_result(mysql_query("SELECT `first_name` FROM `clients` WHERE `id`='".$check['client_id']."'"), 0).' '.mysql_result(mysql_query("SELECT `last_name` FROM `clients` WHERE `id`='".$check['client_id']."'"), 0);?></td>
                    <td><?=mysql_result(mysql_query("SELECT `name` FROM `shops` WHERE `id`='".$check['shop_id']."'"), 0);?></td>
                    <td><?=$check['fiscal_number'];?></td>
                    <td><?=$check['create_date'];?></td>
                    <td><?=$check['total_price'];$gumar+=$check['total_price'];?></td>
                    <td><?=$check['get_points'];$miavor+=$check['get_points'];?></td>
                    <td>
                      <? if($access[4]){ ?><a class="btn-delete btn btn-xs btn-<?=$check['deleted']?'info':'danger';?>"><i class="<?=$check['deleted']?'fa fa-undo':'glyphicon glyphicon-remove';?>"></i></a><? } ?>
                    </td>
                 </tr>
              <? } ?>
              </tbody>
              <tfoot>
                <th>Ընդհանուր</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th class="total-sum"></th>
                <th class="total-sum"></th>
                <th></th>
              </tfoot>
           </table>
          </div>                
        </div><!-- panel-body -->
      </div><!-- panel -->       
    </div><!-- contentpanel -->  
  </div><!-- mainpanel -->
</section>
<!-- Modal Edit-->
<div class="modal fade" id="delModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ջնջել չեքը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք ջնջել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="checks">Ջնջել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="recModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Վերականգնել չեքը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք վերականգնել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-info action-btn" data-action="del" data-table="checks">Վերականգնել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<!-- Modal Edit-->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Փոփոխել չեքը</h4>
      </div>
      <div class="modal-body">
    <form class="form">
      <div class="form-group">
        <label class="col-sm-4 control-label">Հաճախորդ</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data" data-type="client_id" data-placeholder="Choose a section...">
        <?php $clients = mysql_query("SELECT * FROM `clients` WHERE `deleted`='0' ");
        while($client=mysql_fetch_array($clients)){
        ?>
        <option value="<?=$client['id'];?>"><?=$client['first_name'].' '.$client['last_name'];?></option>
        <? } ?>
        </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Խանութ</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data" data-type="shop_id" data-placeholder="Choose a section...">
        <?php $shops = mysql_query("SELECT * FROM `shops` WHERE `deleted`='0' ");
        while($shop=mysql_fetch_array($shops)){
        ?>
        <option value="<?=$shop['id'];?>"><?=$shop['name'];?></option>
        <? } ?>
        </select>
        </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ամսաթիվ</label>
      <div class="col-sm-8">
        <div class="input-group">    
          <input type="text" class="form-control date mysql-data" data-type="date">
          <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
        </div>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ժամ</label>
      <div class="col-sm-8">
        <div class="input-group">    
          <input type="text" class="form-control time mysql-data" data-type="time">
          <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>
        </div>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ընդհանուր գումար</label>
      <div class="col-sm-8">
        <input type="number" data-type="total_price" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ֆիսկալ համար</label>
      <div class="col-sm-8">
        <input type="text" data-type="fiscal_number" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Վիճակահանության համար</label>
      <div class="col-sm-8">
        <input type="text" data-type="raffle_number" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Նկար</label>
        <div class="col-sm-8">
          <div class="uploader_div"></div> 
          <input type="hidden" class="mysql-data photo_uploaded" data-type="photo" value="">
        </div>
      </div>
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="checks">Հաստատել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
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