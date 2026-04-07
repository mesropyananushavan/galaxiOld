<?php
$sidebar='blocking';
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
          <h2>Ապաակտիվացման ենթակա աշխատողներ</h2>          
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
                    <th>Անուն ազգանուն</th>
                    <th>Քարտի համարը</th>
                    <th>Ամսաթիվ</th>
                    <? if(isset($access[2]) && $access[2] === true){?>
                    <th></th>
                    <?}?>
                 </tr>
              </thead>
              <tbody> 
              <?
                $clients = mysql_query(" SELECT dc.create_date, dc.`client_id` as `id`, c.`first_name`, c.`last_name`, cards.`card_id` as `card`  FROM `deactive_cards` dc LEFT JOIN `clients` c ON c.`id` = dc.`client_id` LEFT JOIN `cards` ON cards.`id` = c.`card_id` ");
                     $index = 1;

                  while($client=mysql_fetch_array($clients)){ 	?>		
                <tr data-id="<?=$client['id'];?>">
                    <td><?=$index?></td>
                    <td><?=$client['first_name']." ".$client['last_name']?></td>
                    <td><?=$client['card']?></td>
                    <td><?=$client['create_date']?></td>
                    <? if(isset($access[2]) && $access[2] === true){?> <td><button class="btn btn-danger" onclick="getEdit('clients',<?=$client['id']?>,'#deactivate')"><i class="fa fa-ban"></i> Ապաակտիվացնել</button></td> <?}?>
                </tr>
      		    <? $index += 1; } ?>
              </tbody>
           </table>
          </div>                
        </div><!-- panel-body -->
      </div><!-- panel -->       
    </div><!-- contentpanel -->  
  </div><!-- mainpanel -->
</section>
<div class="modal fade" id="deactivate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ապաակտիվացնել</h4>
      </div>
      <div class="modal-body">
    <form class="form">
      Վստահ եք, որ ցանկանում եք ապաակտիվացնել օգտատիրոջը՞
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-success action-btn" data-action="edit" data-table="sendDeactivationMail">Հաստատել</button>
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

<!-- <script type="text/javascript">
$('.uploader_div').ajaxupload({
    url:'upload.php',
    remotePath:'images/upload/shops/',
    thumbHeight:300,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:300,     //max thumbnial width if set generate thumbnial of images on server side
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
</script> -->
</body>
</html>