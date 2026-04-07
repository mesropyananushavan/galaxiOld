<?php
$sidebar='busy_cards';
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
          <h2>Զբաղված քարտեր</h2>          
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
                    <th>Քարտի համարը</th>
                    <th></th>
                 </tr>
              </thead>
              <tbody>
  				<? $cards = mysql_query("SELECT * FROM `cards` WHERE `busy` = 1");
          $index = 1;
  				while($card=mysql_fetch_array($cards)){
  				?>
                <tr data-id="<?=$card['id'];?>">
                    <td><?=$index?></td>   
                    <td><?=$card['card_id']?></td> 
                    <td></td>                                    
                </tr>
      			<? $index+=1; } ?>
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
        <h4 class="modal-title">Քարտի կարգավիճակը դարձնել ազատ</h4>
      </div>
      <div class="modal-body">
        Դուք իրո՞ք ուզում եք քարտը ազատ լինի
        <input type="hidden" data-type="busy" value = '0' class="form-control mysql-data freeCard">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="cards">Հաստատել</button>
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


</body>
</html>