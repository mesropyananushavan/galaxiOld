<?php
$sidebar='change_type';
include('config.php');

// ini_set('display_errors', 1);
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
        	<h2>Փոփոխման ենթակա քարտեր</h2>                  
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
                    <th>Քարտի համար</th>                    
                    <th>Քարտի նոր տեսակ</th>
                    <th>Քարտի նոր համար</th>
                    <th>Տպված է</th>
                    <th>Քարտի տրամադրում</th>
                    <th>Ամսաթիվ</th>
                 </tr>
              </thead>
              <tbody>
          			<? 
	                   $clients = mysql_query("SELECT cht.*, c.`first_name`, c.`last_name`, c.`card_id` as `card_id`, cards.`card_id` as `card` FROM `change_type` cht LEFT JOIN `clients` c ON c.`id` = cht.`client_id` LEFT JOIN `cards` ON cards.`id` = c.`card_id`");
	                   $index = 1;

	          			while($client=mysql_fetch_array($clients)){
	                    // $oldCardType = mysql_fetch_assoc(mysql_query("SELECT `type` FROM `card_type` WHERE `id` =".$client['type_id'])); 
	                    $newCardType = mysql_fetch_assoc(mysql_query("SELECT `type` FROM `card_type` WHERE `id` =".$client['new_type_id']));
	                    $isReady = "Ոչ"; 
	                    $isGiven = "Ոչ";
	                    if($client['is_ready']==1){
	                      $isReady = "Այո";
	                    }
	                    if($client['given']==1){
	                      $isGiven = "Այո";
	                    }
          			?>
                    <tr data-id="<?=$client['id']?>" class="<?=$access[2]?'':'no-permission'?>">
                        <td><?=$index;?></td>                    
                        <td><?=$client['first_name']." ".$client['last_name'];?></td>
                        <td data-type='card_id' data-id="<?=$client['card_id']?>"><?=$client['card'];?></td>                    
                        <td><?=$newCardType['type'];?></td>
                        <td><?=$client['new_card_id'];?></td>                        
                        <td><?=$isReady;?></td>
                        <td><?=$isGiven;?></td>                          
                        <td><?=$client['create_date'];?></td>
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



<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Փոփոխել կարգավիճակը</h4>
      </div>
      <div class="modal-body">
        <form class="form">
          <div class="form-group">
          	<label class="col-sm-4 control-label">Քարտի նոր համարը</label>
	          <div class="col-sm-8">	          	
	            <select class="form-control chosen-select mysql-data required" data-type="new_card_id" data-placeholder="Ընտրեք քարտը">
		        <option value=""></option>
		        <?php $cards = mysql_query("SELECT * FROM `cards` WHERE `busy`=0");
		        while($card=mysql_fetch_array($cards)){
		        ?>
		        <option value="<?=$card['id'];?>"><?=$card['card_id']?></option>
		        <? } ?>
		        </select>
		        <input  type="hidden"  value="" data-type="new_type_id" class="form-control mysql-data">
	          </div>
          </div>
          <div class="form-group">
          	<label class="col-sm-4 control-label">Տպված է</label>       
	        <div class="col-sm-8 mysql-data checkbox-permissions" data-type="is_ready" style="display:flex;">					        
	        	<label style="padding:0px 20px;"><input type="radio" name="printing"  value="1" class="isPrinting" >Այո</label>    
		        <label><input type="radio" name="printing" value="0"  class="notPrinting">Ոչ</label>              
	        </div>
          </div>  
          <div class="form-group">
          	<label class="col-sm-4 control-label">Քարտի տրամադրում</label>
          	<div class="col-sm-8 mysql-data checkbox-permissions" data-type="given" style="display:flex;">					        
	        	<label style="padding:0px 20px;"><input type="radio" name="given" value="1" class="isGiven">Այո</label>    
		        <label><input type="radio" name="given" value="0" class="notGiven">Ոչ</label>              
	        </div>	          
          </div>         
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="change_type">Հաստատել</button>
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