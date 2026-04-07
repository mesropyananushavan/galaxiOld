<?php
$sidebar='users';
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="shortcut icon" href="images/favicon.png" type="image/png">
  <title>Galaxy Group</title>
  <link href="css/style.default.css" rel="stylesheet">
  <link href="css/jquery.datatables.css" rel="stylesheet">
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
                    <th>Մուտքանուն</th>
                    <th>Աշխատավայր</th>
                    <th><i class="fa fa-trash-o"></i></th>
                 </tr>
              </thead>
              <tbody>
      				<?php 
      				$users = mysql_query("SELECT * FROM `users` WHERE ".checkDeleted());
              $index = 1;
      				while($user=mysql_fetch_array($users)){
                if($user['shop_id'] == 0){
                  $shopName = 'GALAXY';
                }else{
                    $shopName =mysql_fetch_array(mysql_query("SELECT `name` FROM `shops` WHERE `id` = ".$user['shop_id']." AND ".checkDeleted()));
                    $shopName = $shopName['name'];
                }
                
      				?>
                 <tr data-id="<?=$user['id'];?>" class="<?= $user['deleted']?'deleted':''.$access[3]?'':'no-permission';?>">
                    <td><?=$index?></td>
                    <td data-type="username"><?=$user['username'];?></td>
                    <td data-type="username"><?=$shopName;?></td>
                    <td>
                      <? if($access[4]){ ?>
            					<a class="btn-delete btn btn-xs btn-<?=$user['deleted']?'info':'danger';?>"><i class="<?=$user['deleted']?'fa fa-undo':'glyphicon glyphicon-remove';?>"></i></a>
                      <? } ?>
            				</td>
                </tr>
      				<? $index += 1;} ?>
              </tbody>
           </table>
          </div>                
        </div><!-- panel-body -->
      </div><!-- panel -->       
    </div><!-- contentpanel -->  
  </div><!-- mainpanel -->
</section>
<!-- Modal Add-->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ավելացնել նոր օգտատեր</h4>
      </div>
      <div class="modal-body">
		    <form class="form">
              <div class="form-group">
                <label class="col-sm-4 control-label">Աշխատավայր</label>
                <div class="col-sm-8">
                  <select class="form-control chosen-select mysql-data" data-type="shop_id" data-placeholder="Ընտրեք աշխատավայրը"> 
                  <option value='0'> GALAXY</option>             
                    <?php $shops = mysql_query("SELECT * FROM `shops` WHERE `deleted`='0' ");
                      while($shop=mysql_fetch_array($shops)){
                    ?>
                    <option value="<?=$shop['id'];?>"><?=$shop['name'];?></option>
                    <? } ?>
                  </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Մուտքանուն</label>
                <div class="col-sm-8">
                    <input type="text" data-type="username" class="form-control mysql-data">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Գաղտնաբառ</label>
                <div class="col-sm-8">
                    <input type="password" data-type="password" class="form-control mysql-data">
                </div>
            </div>
            <? foreach($userPerms as $key => $permission){ ?>
            <div class="form-group">
                <label class="col-sm-4 control-label"><?=$permission[0]?></label>
                <div class="col-sm-8">
                  <select class="chosen-select mysql-data" multiple data-type="<?=$key;?>">
                      <? for($i=1;$i<count($permission);$i++){ ?>
                      <option value="<?=$i;?>" <?if($key == "dashboard"){echo "selected";}?>><?=$permission[$i];?></option>
                      <? } ?>
                  </select>
                </div>
            </div>
            <? } ?>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-success action-btn" data-action="add" data-table="users">Հաստատել</button>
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
                <h4 class="modal-title">Փոփոխել օգտատիրոջը</h4>
            </div>
            <div class="modal-body">
                <form class="form">
                <div class="form-group">
                      <label class="col-sm-4 control-label">Աշխատավայր</label>
                      <div class="col-sm-8">
                      <select class="form-control chosen-select mysql-data" data-type="shop_id" data-placeholder="Ընտրեք աշխատավայրը">
<!--                        <option value="--><?//=$client['shop_id']?><!--">-->
<!--                          --><?php //$shop_name =mysql_fetch_array(mysql_query("SELECT `name` FROM `users` WHERE `id`=".$client['shop_id']." AND `deleted` = 0 "));
//                          echo $shop_name['name'];
//                          ?>
<!--                -->
<!--                        </option>-->
                        <option value="0">GALAXY</option>
                        <?php $shops = mysql_query("SELECT * FROM `shops` WHERE `deleted`='0' ");
                          while($shop=mysql_fetch_array($shops)){
                        ?>
                        <option value="<?=$shop['id'];?>"><?=$shop['name'];?></option>
                        <? } ?>
                      </select>
                      </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Մուտքանուն</label>
                        <div class="col-sm-8">
                            <input type="text" data-type="username" class="form-control mysql-data">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Գաղտնաբառ</label>
                        <div class="col-sm-8">
                            <input type="password" data-type="password" class="form-control mysql-data">
                        </div>
                    </div>
                    <? foreach($userPerms as $key => $permission){ ?>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?=$permission[0]?></label>
                        <div class="col-sm-8">
                          <select class="chosen-select mysql-data" multiple data-type="<?=$key;?>">
                              <? for($i=1;$i<count($permission);$i++){ ?>
                              <option value="<?=$i;?>"><?=$permission[$i];?></option>
                              <? } ?>
                          </select>
                        </div>
                    </div>
                    <? } ?>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="users">Հաստատել</button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
<!-- Modal Delete-->
<div class="modal fade" id="delModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ջնջել օգտատիրոջը</h4>
      </div>
      <div class="modal-body">
		    Դուք համոզված ե՞ք ջնջել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="users">Ջնջել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="recModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Վերականգնել օգտատիրոջը</h4>
      </div>
      <div class="modal-body">
		    Դուք համոզված ե՞ք վերականգնել
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-info action-btn" data-action="del" data-table="users">Վերականգնել</button>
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
$(".ckbox").click(function() {
    $that=$(this).children('input');
    $that.attr("checked", !$that.attr("checked"));
});
</script>
</body>
</html>