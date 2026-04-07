<?php
$sidebar='notifications';
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charnotification="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">

  <title>Galaxy Group</title>

  <link href="css/style.default.css" rel="stylesheet">
  <link href="css/jquery.datatables.css" rel="stylesheet">
  <link href="css/ajaxupload/style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap-wysihtml5.css" />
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
                    <th>Նկար</th>
                    <th>Ծանուցում</th>
                    <th><i class="fa fa-trash-o"></i></th>
                 </tr>
              </thead>
              <tbody>
  				<? $notifications = mysql_query("SELECT * FROM `notifications` WHERE ".checkDeleted());
  				while($notification=mysql_fetch_array($notifications)){
  				?>
                <tr data-id="<?=$notification['id'];?>" class="<? echo $notification['deleted']?'deleted ':''; echo $access[3]?'':'no-permission';?>">
                    <td><?=$notification['id'];?></td>
                    <td><img src="./images/upload/notifications/<?=$notification['photo']?>"></td>
                    <td data-type="name"><?=$notification['description_hy'];?></td>
                    <td><? if($access[4]){ ?><a class="btn-delete btn btn-xs btn-<?=$notification['deleted']?'info':'danger';?>"><i class="<?=$notification['deleted']?'fa fa-undo':'glyphicon glyphicon-remove';?>"></i></a><? } ?></td>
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
        <h4 class="modal-title">Ջնջել ծանուցումը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք ջնջել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="notifications">Ջնջել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="recModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Վերականգնել ծանուցումը</h4>
      </div>
      <div class="modal-body">
        Դուք համոզված ե՞ք վերականգնել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-info action-btn" data-action="del" data-table="notifications">Վերականգնել</button>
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
        <h4 class="modal-title">Ավելացնել նոր ծանուցում</h4>
      </div>
      <div class="modal-body">
    		<form class="form">
    		  <div class="form-group">
    			<label class="col-sm-12 control-label">Ծանուցում</label>
    			<div class="col-sm-12">
    			  <textarea data-type="description_hy" class="form-control mysql-data wysiwyg" rows="6"></textarea>
    			</div>
    		  </div>
          <div class="form-group">
          <label class="col-sm-12 control-label">Notification</label>
          <div class="col-sm-12">
            <textarea data-type="description_en" class="form-control mysql-data wysiwyg" rows="6"></textarea>
          </div>
          </div>
          <div class="form-group">
            <label class="col-sm-4 control-label">Նկար</label>
            <div class="col-sm-8">
              <div class="uploader_div"></div> 
              <input type="hidden" class="mysql-data photo_uploaded" data-type="photo" value="avatar.png">
            </div>
          </div>
    		</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-success action-btn" data-action="add" data-table="notifications">Հաստատել</button>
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
        <h4 class="modal-title">Փոփոխել ծանուցումը</h4>
      </div>
      <div class="modal-body">
        <form class="form">
          <div class="form-group">
          <label class="col-sm-12 control-label">Ծանուցում</label>
          <div class="col-sm-12">
            <textarea data-type="description_hy" class="form-control mysql-data wysiwyg" rows="6"></textarea>
          </div>
          </div>
          <div class="form-group">
          <label class="col-sm-12 control-label">Notification</label>
          <div class="col-sm-12">
            <textarea data-type="description_en" class="form-control mysql-data wysiwyg" rows="6"></textarea>
          </div>
          </div>
          <div class="form-group">
            <label class="col-sm-4 control-label">Նկար</label>
            <div class="col-sm-8">
              <div class="uploader_div"></div> 
              <input type="hidden" class="mysql-data photo_uploaded" data-type="photo" value="avatar.png">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="notifications">Հաստատել</button>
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

<script src="js/wysihtml5-0.3.0.min.js"></script>
<script src="js/bootstrap-wysihtml5.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>

<script type="text/javascript">
$('.uploader_div').ajaxupload({
    url:'upload.php',
    remotePath:'images/upload/notifications/',
    thumbHeight:64,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:64,     //max thumbnial width if set generate thumbnial of images on server side
    thumbPostfix:'',  //set the post fix of generated thumbs, default filename_thumb.ext,
    thumbPath:'images/upload/notifications/',
    autoStart: true,
    onSelect: function(file_name){
         $('.ax-file-list li:not(:last)').remove();
    },
    success: function(file_name){
         $('.ax-progress-info').html(file_name);
         $('.photo_uploaded').val(file_name);
    }
});

$(document).ready(function(){
  $('.wysiwyg').wysihtml5({color: true,html:true});
});
</script>
</body>
</html>