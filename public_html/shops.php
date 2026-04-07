<?php
$sidebar='shops';
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charshop="utf-8">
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
            <input type="checkbox" id="checkboxSuccess" <?=isset($_SESSION['deleted'])&&$_SESSION['deleted']===true?'checked':''?> >
            <label for="checkboxSuccess">Ցուցադրել ջնջվածները</label>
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
            <table class="table table-hover table-bordered" id="table2">
              <thead>
                 <tr>
                    <th>#</th>                  
                    <th>Անվանում</th>
                    <th><i class="fa fa-trash-o"></i></th>
                 </tr>
              </thead>
              <tbody>
  				<? 
          $user = mysql_fetch_assoc(mysql_query("SELECT `shop_id` FROM `users` WHERE `id`= ".$_SESSION['user_id']));
          if($user['shop_id'] != 0){
            $shops = mysql_query("SELECT * FROM `shops` WHERE `id` = ".$user['shop_id']." AND ".checkDeleted());           
          }else{
            $shops = mysql_query("SELECT * FROM `shops` WHERE ".checkDeleted());
          }
          $index = 1;
  				while($shop=mysql_fetch_array($shops)){
  				?>
                <tr data-id="<?=$shop['id'];?>" class="<? echo $shop['deleted']?'deleted ':''; echo $access[3]?'':'no-permission';?>">
                    <td><?=$index;?></td>                    
                    <td data-type="name"><?=$shop['name'];?></td>
                    <td><? if($access[4]){ ?><a class="btn-delete btn btn-xs btn-<?=$shop['deleted']?'info':'danger';?>"><i class="<?=$shop['deleted']?'fa fa-undo':'glyphicon glyphicon-remove';?>"></i></a><? } ?></td>
                </tr>
      			<? $index +=1; } ?>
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
        <h4 class="modal-title">Ջնջել խանութը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք ջնջել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="shops">Ջնջել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="recModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Վերականգնել խանութը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք վերականգնել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-info action-btn" data-action="del" data-table="shops">Վերականգնել</button>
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
        <h4 class="modal-title">Ավելացնել նոր խանութ</h4>
      </div>
      <div class="modal-body">
		<form class="form">
		  <div class="form-group">
			<label class="col-sm-4 control-label">Անվանում</label>
			<div class="col-sm-8">
			  <input type="text" data-type="name" class="form-control mysql-data">
			</div>
		  </div>
      
      <?php $card_type = mysql_query("SELECT * FROM `card_type` WHERE `deleted`='0'");
        while($card=mysql_fetch_array($card_type)){
        ?>
      <div class="form-group">
        <label class="col-sm-4 control-label"><?=$card['type']?> տոկոս</label>
        <div class="col-sm-8">
          <input value="" type="number" data-type="<?=$card['id']?>" class="form-control percent">
        </div>
      </div>
      <? } ?>
            <div class="form-group">
                <label class="col-sm-4 control-label">Փոփոխվող զեղչ</label>
                <div class="col-sm-8">
                    <select data-type="editable_discount" class="form-control mysql-data">
                        <option value="1">ԱՅՈ</option>
                        <option value="0">ՈՉ</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
        <label class="col-sm-4 control-label">Մեկ ասմվա բլոկավորման պայմանները</label>
        <div class="col-sm-4">          
          <input value="" type="number" data-type="block_limit" class="form-control mysql-data">
        </div>
        <div class="col-sm-4">
          <select data-type="blocking" class="form-control mysql-data">
            <option value="1">ԱՅՈ</option>
            <option value="0">ՈՉ</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Լոգո</label>
        <div class="col-sm-8">
          <div class="uploader_div"></div> 
          <input type="hidden" class="mysql-data photo_uploaded" data-type="logo" value="">
        </div>
      </div>       
		</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-success action-btn" data-action="add" data-table="shops">Հաստատել</button>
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
        <h4 class="modal-title">Փոփոխել խանութը</h4>
      </div>
      <div class="modal-body">
    <form class="form">
      <div class="form-group">
      <label class="col-sm-4 control-label">Անվանում</label>
      <div class="col-sm-8">
        <input type="text" data-type="name" class="form-control mysql-data">
      </div>
      </div>
      
      <?php $card_type = mysql_query("SELECT * FROM `card_type` WHERE `deleted`='0'");
        while($card=mysql_fetch_array($card_type)){
        ?>
      <div class="form-group">
        <label class="col-sm-4 control-label"><?=$card['type']?> տոկոս</label>
        <div class="col-sm-8">
          <input value="" type="number" data-type="<?=$card['id']?>" class="form-control percent">
        </div>
      </div>
      <? } ?>
        <div class="form-group">
            <label class="col-sm-4 control-label">Փոփոխվող զեղչ</label>
            <div class="col-sm-8">
                <select data-type="editable_discount" class="form-control mysql-data">
                    <option value="1">ԱՅՈ</option>
                    <option value="0">ՈՉ</option>
                </select>
            </div>
        </div>
        <div class="form-group">
        <label class="col-sm-4 control-label">Մեկ ասմվա բլոկավորման պայմանները </label>
        <div class="col-sm-4">          
          <input value="" type="number" data-type="block_limit" class="form-control mysql-data">
        </div>
        <div class="col-sm-4">
          <select data-type="blocking" class="form-control mysql-data">
            <option value="1">ԱՅՈ</option>
            <option value="0">ՈՉ</option>
          </select>
        </div>
      </div> 
      <div class="form-group">
        <label class="col-sm-4 control-label">Լոգո</label>
        <div class="col-sm-8">
          <div class="uploader_div"></div> 
          <input type="hidden" class="mysql-data photo_uploaded" data-type="logo" value="">
        </div>
      </div>  
      
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="shops">Հաստատել</button>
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
<script type="text/javascript">
$.fn.dataTable.ext.search.push(
    function( settings, data, dataIndex ) {
        var min = parseInt( $('.min').val(), 10 );
        var max = parseInt( $('.max').val(), 10 );       
        var index = parseFloat( data[0] );

        if ( ( isNaN( min ) && isNaN( max ) ) ||
             ( isNaN( min ) && index <= max ) ||
             ( min <= index   && isNaN( max ) ) ||
             ( min <= index   && index <= max ) )
        {
            return true;
        }
        return false;
    }
);
</script>
<script src="js/custom.js"></script>
<script src="js/common.js"></script>

<script type="text/javascript">
$('.uploader_div').ajaxupload({
    url:'upload.php',
    remotePath:'images/upload/shops/',
    thumbHeight:200,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:200,     //max thumbnial width if set generate thumbnial of images on server side
    thumbPostfix:'',  //set the post fix of generated thumbs, default filename_thumb.ext,
    thumbPath:'images/upload/shops/',
    autoStart: true,
    onSelect: function(file_name){
         $('.ax-file-list li:not(:last)').remove();
    },
    success: function(file_name){
         $('.ax-progress-info').html(file_name);
         $('.photo_uploaded').val(file_name);
    }
});
</script>
</body>
</html>