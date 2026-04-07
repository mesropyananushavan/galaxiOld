<?php
$sidebar='changes';
include('config.php');

if(isset($_GET['search'])){
  $search = " (CONCAT(`first_name`,' ',`last_name`) LIKE '%".$_GET['search']."%' OR CONCAT(`last_name`,' ',`first_name`) LIKE '%".$_GET['search']."%') AND ";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charclient="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">

  <title>Galaxy Group</title>

  <link href="css/style.default.css" rel="stylesheet">
  <link href="css/jquery.datatables.css" rel="stylesheet">
  <link href="css/ajaxupload/style.css" rel="stylesheet">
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


   <div class="contentpanel">    
      <div class="panel panel-default">
        <div class="panel-body"> 
         
          <div class="table-responsive">
            <table class="table table-hover table-bordered" id="table2">
              <thead>
                 <tr>
                    <th>#</th>
                    <th>Կարգավորում</th>
                    <th>Տվյալներ</th>                    
                 </tr>
              </thead>
              <tbody>
                
              </tbody>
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
        <h4 class="modal-title">Ջնջել աշխատողին</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք ջնջել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="clients">Ջնջել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="recModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Վերականգնել աշխատողին</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք վերականգնել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-info action-btn" data-action="del" data-table="clients">Վերականգնել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<!-- Modal Add-->



<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ավելացնել նոր քարտապան</h4>
      </div>
      <div class="modal-body">
    <form class="form">
      <div class="form-group">
      <label class="col-sm-4 control-label">Անուն*</label>
      <div class="col-sm-8">
        <input type="text" data-type="first_name" class="form-control mysql-data required">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ազգանուն*</label>
      <div class="col-sm-8">
        <input type="text" data-type="last_name" class="form-control mysql-data required">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Հայրանուն*</label>
      <div class="col-sm-8">
        <input type="text" data-type="father_name" class="form-control mysql-data required">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Անձնագրի սերիա*</label>
      <div class="col-sm-8">
        <input type="text" data-type="passport" class="form-control mysql-data required">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Էլփոստ*</label>
      <div class="col-sm-8">
        <input type="text" data-type="email" class="form-control mysql-data required">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Սեռ</label>
      <div class="col-sm-8">
        <select data-type="sex" class="form-control mysql-data">
          <option value="male">Տղամարդ</option>
          <option value="female">Կին</option>
        </select>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Հեռախոսահամար*</label>
      <div class="col-sm-8">
        <input type="text" data-type="phone" class="form-control mysql-data phone required">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Հեռախոսահամար 2րդ</label>
      <div class="col-sm-8">
        <input type="text" data-type="phone2" class="form-control mysql-data phone">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ծննդյան ամսաթիվ</label>
      <div class="col-sm-8">
        <input type="text" data-type="birthday" class="form-control mysql-data birthday">
      </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Աշխատավայր*</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data required workinfo" data-type="shop_id" data-placeholder="Ընտրեք աշխատավայրը">
          <option value=""></option>
          <?php $shops = mysql_query("SELECT * FROM `shops` WHERE `deleted`='0' ");
            while($shop=mysql_fetch_array($shops)){
          ?>
          <option value="<?=$shop['id'];?>"><?=$shop['name'];?></option>
          <? } ?>
        </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Պաշտոնը</label>
        <div class="col-sm-8">                     
            <input type="text" class="form-control workinfo" data-type="position">      
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Աշխատանքի սկիզբ</label>
        <div class="col-sm-8">
          <input type="date" data-type="start_date" class="form-control workinfo" style="line-height: 13px !important;">
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Աշխատանքի ավարտ</label>
        <div class="col-sm-8">
          <input type="date" data-type="end_date" class="form-control workinfo" style="line-height: 13px !important;">
        </div>
      </div>    
      <div class="form-group">
        <label class="col-sm-4 control-label">Քարտ*</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data required" data-type="card_id" data-placeholder="Ընտրեք քարտը">
        <option value=""></option>
        <?php $cards = mysql_query("SELECT * FROM `cards` WHERE `busy`=0");
        while($card=mysql_fetch_array($cards)){
        ?>
        <option value="<?=$card['id'];?>"><?=$card['card_id']?></option>
        <? } ?>
        </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Քարտի տեսակը*</label>
        <div class="col-sm-8">
          <select class="form-control chosen-select mysql-data required" data-type="type_id" data-placeholder="Ընտրեք քարտի տեսակը">
            <option value=""></option>
              <?php $card_type = mysql_query("SELECT * FROM `card_type` WHERE `deleted` = 0");
              while($type=mysql_fetch_array($card_type)){
              ?>
            <option value="<?=$type['id'];?>"><?=$type['type']?></option>
          <? } ?>
            
          </select>
        </div>
      </div>
      
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-success action-btn" data-action="add" data-table="clients">Հաստատել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->


<!-- Modal Edit-->
<script src="js/jquery-1.10.2.min.js"></script>
<script src="js/jquery-migrate-1.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/toggles.min.js"></script>
<script src="js/retina.min.js"></script>
<script src="js/jquery.cookies.js"></script>

<script src="js/jquery.datatables.min.js"></script>
<script src="js/DT_bootstrap.js"></script>
<script type="text/javascript" src="js/advanced-datatable/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="js/advanced-datatable/buttons.html5.js"></script>
<script type="text/javascript" src="js/advanced-datatable/jszip.min.js"></script>

<script src="js/chosen.jquery.min.js"></script>
<script src="js/ajaxupload-min.js"></script>
<script src="js/jquery.maskedinput.min.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
<script type="text/javascript">
$('.uploader_div').ajaxupload({
    url:'upload.php',
    remotePath:'images/upload/clients/',
    thumbHeight:300,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:300,     //max thumbnial width if set generate thumbnial of images on server side
    thumbPostfix:'',  //set the post fix of generated thumbs, default filename_thumb.ext,
    thumbPath:'images/upload/clients/',
    autoStart: true,
    onSelect: function(file_name){
         $('.ax-file-list li:not(:last)').remove();
    },
    success: function(file_name){
         $('.ax-progress-info').html(file_name);
         $('.photo_uploaded').val(file_name);
    }
});

jQuery(".birthday").mask("99.99.9999");
jQuery(".phone").mask("(999) 999-999");
</script>
</body>
</html>