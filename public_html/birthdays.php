<?php
$sidebar='birthdays';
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
          <h2>Ծննդյան օրեր</h2>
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
                     <th>Ծննդյան օրը</th>
                     <th>Կազմակերպություն</th>
                     <th>Քարտ</th>
                    <th>Մնաց</th>
                 </tr>
              </thead>
              <tbody> 
              <?             
               
                $currentYear = date("Y");

              $clients = mysql_query("SELECT c.`id`,
                                                   c.`first_name`,
                                                   c.`last_name`,
                                                   DATE_FORMAT(STR_TO_DATE(c.`birthday`,'%d.%m.%Y'), '%Y-%m-%d') as `birthday`,
                                                   DATEDIFF(DATE_FORMAT(STR_TO_DATE(c.`birthday`,'%d.%m.%Y'), '" . $currentYear . "/%m/%d'),
                                                   DATE_FORMAT(NOW(), '%Y/%m/%d')) as `days`,
                                                   sh.name as shop_name,
                                                   ca.card_id
                                                   FROM `clients` c
                                                   LEFT JOIN shops sh ON c.shop_id = sh.id
                                                   LEFT JOIN cards ca ON c.card_id = ca.id
                                                   WHERE DATE_FORMAT(DATE_SUB(STR_TO_DATE(c.`birthday`, '%d.%m.%Y'), INTERVAL 5 DAY), '%m-%d') <= DATE_FORMAT(NOW(), '%m-%d')
                                                   AND DATE_FORMAT(STR_TO_DATE(c.`birthday`, '%d.%m.%Y'), '%m-%d') >= DATE_FORMAT(NOW(), '%m-%d')");
                  
                  $index = 1;                  
                 
                  while($client=mysql_fetch_array($clients)){
                  
                  
                  if($client['days'] == 0){
                    $days = 'Այսօր';
                  }else{
                    $days = $client['days']." օր";
                  }
              ?> 			
                <tr data-id="<?=$client['id'];?>">                  
                  <td><?=$index?></td>
                	<td><?=$client['first_name']." ".$client['last_name']?></td>
                	<td><?=$client['birthday']?></td>
                	<td><?=$client['shop_name']?></td>
                	<td><?=$client['card_id']?></td>
                	<td><?=$days?></td>
                </tr>
      			 <? 
      			 $index +=1; } ?>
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