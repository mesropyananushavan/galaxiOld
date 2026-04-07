<?php
$sidebar='gifts';
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta chargift="utf-8">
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
    <!-- headerbar -->
    <div class="contentpanel">    
      <div class="panel panel-default">
        <div class="panel-body">
          <? if($access[2]){ ?><a class="btn btn-success m-bot15" data-toggle="modal" data-target="#addModal"><i class="glyphicon glyphicon-plus"></i> Ավելացնել նորը</a><? } ?>
          <div class="ckbox ckbox-success pull-right">
            <input type="checkbox" id="checkboxSuccess" <?=$_SESSION['deleted']?'checked':''?> />
            <label for="checkboxSuccess">Ցուցադրել ջնջվածները</label>
          </div>
          <div class="table-responsive">
            <table class="table table-hover table-bordered" id="table2">
              <thead>
                 <tr>
                    <th>#</th>
                    <th>Տեսակ</th>
                    <th>Անվանում</th>
                    <th>Միավորներ</th>
                    <th>Նկար</th>
                    <th>Ակտիվ է</th>
                    <th>Գործում է</th>
                    <th>Խանութ</th>
                    <th>Քանակ</th>
                    <th>Մին. գնում</th>
                    <th><i class="fa fa-trash-o"></i></th>
                 </tr>
              </thead>
              <tbody>
      				<? $gifts = mysql_query("SELECT * FROM `gifts` WHERE ".checkDeleted());
      				while($gift=mysql_fetch_array($gifts)){
                $giftTypes = array("Փոխանակում","Անակնկալ","Առանձնահատուկ");
      				?>
                 <tr data-id="<?=$gift['id'];?>" class="<? echo $gift['deleted']?'deleted ':''; echo $access[3]?'':'no-permission';?>">
                    <td><?=$gift['id'];?></td>
                    <td><?=$giftTypes[$gift['auto_get']];?></td>
                    <td data-type="title"><?=$gift['title_hy'];?></td>
                    <td data-type="points"><?=$gift['points'];?></td>
                    <td ><? if($gift['photo']){ ?><img src="./images/upload/gifts/<?=$gift['photo']?>"><? } ?></td>
                    <td data-type="valid_days"><?=$gift['valid_days']?> օր</td>
                    <td data-type="experiation_date"><?=$gift['experiation_date']?></td>
                    <td><?=mysql_result(mysql_query("SELECT `name` FROM `shops` WHERE `id`='".$gift['shop_id']."'"), 0);?></td>
                    <td><?=$gift['count'];?></td>
                    <td><?=$gift['min_buy_price'];?></td>
                    <td>
  					          <? if($access[4]){ ?><a class="btn-delete btn btn-xs btn-<?=$gift['deleted']?'info':'danger';?>"><i class="<?=$gift['deleted']?'fa fa-undo':'glyphicon glyphicon-remove';?>"></i></a><? } ?>
  				          </td>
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
<!-- Modal Edit-->
<div class="modal fade" id="delModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ջնջել նվերը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք ջնջել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="gifts">Ջնջել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="recModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Վերականգնել նվերը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք վերականգնել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-info action-btn" data-action="del" data-table="gifts">Վերականգնել</button>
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
        <h4 class="modal-title">Ավելացնել նոր նվեր</h4>
      </div>
      <div class="modal-body">
		<form class="form">
		  <div class="form-group">
			<label class="col-sm-4 control-label">Անվանում</label>
			<div class="col-sm-8">
			  <input type="text" data-type="title_hy" class="form-control mysql-data">
			</div>
		  </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Նկարագրություն</label>
      <div class="col-sm-8">
        <input type="text" data-type="description_hy" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Title</label>
      <div class="col-sm-8">
        <input type="text" data-type="title_en" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Description</label>
      <div class="col-sm-8">
        <input type="text" data-type="description_en" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Օգտագործում</label>
      <div class="col-sm-8">
        <select data-type="type" class="form-control mysql-data">
          <option value="single">Միանգամյա</option>
          <option value="multi">Բազմակի</option>
        </select>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Տեսակ</label>
      <div class="col-sm-8">
        <select data-type="auto_get" class="form-control mysql-data">
          <option value="0">Փոխանակում</option>
          <option value="1">Անակնկալ</option>
          <option value="2">Առանձնահատուկ</option>
        </select>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Միավորներ</label>
      <div class="col-sm-8">
        <input type="text" data-type="points" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ակտիվ է</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control mysql-data" data-type="valid_days">
          <span class="input-group-addon">օր</span>
        </div>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Գործում է մինչ</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control datepicker mysql-data" data-type="experiation_date">
          <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
        </div>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Քանակ</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control mysql-data" data-type="count">
          <span class="input-group-addon">հատ</span>
        </div>
      </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Խանութ</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data" data-type="shop_id" data-placeholder="Ընտրեք խանութ">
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
      <label class="col-sm-4 control-label">Խանութի անհրաժեշտություն</label>
      <div class="col-sm-8">
        <select data-type="shop_checking" class="form-control mysql-data">
          <option value="1">Այո</option>
          <option value="0">Ոչ</option>
        </select>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Մինիմալ գնում</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control mysql-data" data-type="min_buy_price">
          <span class="input-group-addon">դրամ</span>
        </div>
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
        <button type="button" class="btn btn-success action-btn" data-action="add" data-table="gifts">Հաստատել</button>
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
        <h4 class="modal-title">Փոփոխել նվերը</h4>
      </div>
      <div class="modal-body">
    <form class="form">
      <div class="form-group">
      <label class="col-sm-4 control-label">Անվանում</label>
      <div class="col-sm-8">
        <input type="text" data-type="title_hy" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Նկարագրություն</label>
      <div class="col-sm-8">
        <input type="text" data-type="description_hy" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Title</label>
      <div class="col-sm-8">
        <input type="text" data-type="title_en" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Description</label>
      <div class="col-sm-8">
        <input type="text" data-type="description_en" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Օգտագործում</label>
      <div class="col-sm-8">
        <select data-type="type" class="form-control mysql-data">
          <option value="single">Միանգամյա</option>
          <option value="multi">Բազմակի</option>
        </select>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Տեսակ</label>
      <div class="col-sm-8">
        <select data-type="auto_get" class="form-control mysql-data">
          <option value="0">Փոխանակում</option>
          <option value="1">Անակնկալ</option>
          <option value="2">Առանձնահատուկ</option>
        </select>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Միավորներ</label>
      <div class="col-sm-8">
        <input type="text" data-type="points" class="form-control mysql-data">
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Ակտիվ է</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control mysql-data" data-type="valid_days">
          <span class="input-group-addon">օր</span>
        </div>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Գործում է մինչ</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control datepicker mysql-data" data-type="experiation_date">
          <span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
        </div>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Քանակ</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control mysql-data" data-type="count">
          <span class="input-group-addon">հատ</span>
        </div>
      </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Խանութ</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data" data-type="shop_id" data-placeholder="Ընտրեք խանութ">
        <?php $shops = mysql_query("SELECT * FROM `shops` WHERE `deleted`='0' ");
        while($shop=mysql_fetch_array($shops)){
        ?>
        <option value="<?=$shop['id'];?>"><?=$shop['name'];?></option>
        <? } ?>
        </select>
        </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Խանութի անհրաժեշտություն</label>
      <div class="col-sm-8">
        <select data-type="shop_checking" class="form-control mysql-data">
          <option value="1">Այո</option>
          <option value="0">Ոչ</option>
        </select>
      </div>
      </div>
      <div class="form-group">
      <label class="col-sm-4 control-label">Մինիմալ գնում</label>
      <div class="col-sm-8">
        <div class="input-group">
          <input type="text" class="form-control mysql-data" data-type="min_buy_price">
          <span class="input-group-addon">դրամ</span>
        </div>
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
        <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="gifts">Հաստատել</button>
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

<script src="js/jquery.datatables.min.js"></script>
<script src="js/DT_bootstrap.js"></script>
<script src="js/chosen.jquery.min.js"></script>
<script src="js/ajaxupload-min.js"></script>
<script src="js/jquery-ui-1.10.3.min.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
<script type="text/javascript">
$('.uploader_div').ajaxupload({
    url:'upload.php',
    remotePath:'images/upload/gifts/',
    thumbHeight:300,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:300,     //max thumbnial width if set generate thumbnial of images on server side
    thumbPostfix:'',  //set the post fix of generated thumbs, default filename_thumb.ext,
    thumbPath:'images/upload/gifts/',
    autoStart: true,
    onSelect: function(file_name){
         $('.ax-file-list li:not(:last)').remove();
    },
    success: function(file_name){
         $('.ax-progress-info').html(file_name);
         $('.photo_uploaded').val(file_name);
    }
});
$('.datepicker').datepicker({
  dateFormat: "yy-mm-dd"
});
$(window).load(function(){
  <?if(isset($_GET['id'])){?>
    console.log('aa');
    $(".table tbody tr[data-id='<?=$_GET['id'];?>'] td").trigger('click');
  <?}?>  
}) 
</script>
</body>
</html>