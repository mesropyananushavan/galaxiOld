<?php
$sidebar='the_most_active_shops';
include('config.php');
if(!isset($_GET['start_date'])){
  $_GET['end_date']=date('Y-m-d');
  $_GET['start_date']=date('Y-m-d',strtotime("-1 month"));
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
      <div class="panel panel-default">
        <div class="panel-body">
            <?if(!isset($_GET['id'])){ ?>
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
            <table class="table table-hover dataTable table-bordered" id="tableExcel">
              <thead>
                 <tr>
                    <th>#</th>                    
                    <th>Գնումների քանակը</th>
                    <th>Խանութի անունը</th>
                    <th>Ընդհանուր գումարը</th>                                        
                 </tr>
              </thead>
              <tbody>
                <? $shoppings = mysql_query("SELECT COUNT(ch.`shop_id`) as `shopping_count`,SUM(ch.`price`) as `total_price`, sh.`name` as `shop_name`, sh.id as shop_id FROM `checks` ch LEFT JOIN `shops` sh ON ch.`shop_id`=sh.`id` WHERE  DATE(`ch`.`create_date`)>='".$_GET['start_date']."' AND DATE(`ch`.`create_date`)<='".$_GET['end_date']."' AND sh.`deleted` = 0 AND ch.`deleted` = 0 GROUP BY ch.`shop_id` ORDER BY COUNT(ch.`shop_id`) ASC");
                $index = 1;
                while($shopping=mysql_fetch_array($shoppings)){            
                ?>
                      <tr  data-href='<?=$_SERVER['PHP_SELF']?>?id=<?=$shopping['shop_id']?>'>
                          <td><?=$index?></td>
                          <td><?=$shopping['shopping_count']?></td>
                          <td><?=$shopping['shop_name']?></td>
                          <td><?=$shopping['total_price']?></td>                                              
                      </tr>
                  <? 
                     $index++;
                  } ?>
              </tbody>              
           </table>
          </div>
            <? } else{
            $name =  mysql_result(mysql_query("SELECT  `name` FROM `shops` WHERE `id`=".$_GET['id']), 0);
            ?>
            <div class="row m-bot15">
                <div class="col-md-7">
                    <h2><?=$name?></h2>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="table2">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Հաճախորդ</th>
                        <th>Քարտ</th>
                        <th>Տիպ</th>
                        <th>Ընկերություն</th>
                        <th>Քանակ</th>
                        <th>Արժեք</th>
                        <th>Զեղչ</th>
                        <th>Վճարված գումար</th>
                        <th>Ամսաթիվ</th>
                        <th>Մեկնաբանություն</th>
                        <th><i class="fa fa-trash-o"></i></th>
                    </tr>
                    </thead>
                    <tbody>
			        <?
			        // $shops = mysql_query("SELECT * FROM `shops`");
			        // while($shop = mysql_fetch_array($shops)) $shopName[$shop['id']] = $shop['name'];
			        $priceSum = 0;
                    $totalPriceSum = 0;
			        $checks = mysql_query("SELECT ch.*, CONCAT(c.first_name,' ', c.last_name) as `client_name`, sh.name as shop_name , ca.card_id, ct.type FROM `checks` ch LEFT JOIN `clients` c ON c.`id` = ch.`client_id` LEFT JOIN cards ca ON c.card_id = ca.id LEFT JOIN shops sh ON sh.id = c.shop_id LEFT JOIN card_type ct ON c.type_id = ct.id WHERE ch.`shop_id`=".$_GET['id']);
			        $index = 1;
			        while($check=mysql_fetch_array($checks)){
                        if (!$check['deleted']){
	                        $priceSum += $check['price'];
	                        $totalPriceSum += $check['total_price'];
                        }
				        ?>
                        <tr data-id="<?=$check['id'];?>" class="no-permission <? echo $check['deleted']?'deleted ':'';?>">
                            <td><?=$index;?></td>
                            <td><?=$check['client_name'];?></td>
                            <td><?=$check['card_id'];?></td>
                            <td><?=$check['type'];?></td>
                            <td><?=$check['shop_name'];?></td>
                            <td><?=$check['count']?></td>
                            <td><?=$check['price'];?></td>
                            <td><?=$check['discount'].'%';?></td>
                            <td><?=$check['total_price'];?></td>
                            <td><?=$check['create_date'];?></td>
                            <td><?=$check['comment']?></td>
                            <td>
                                <?php if (!$check['deleted']): ?>
                                    <a class="returnBtn btn btn-xs btn-danger"><i class="glyphicon glyphicon-remove"></i></a>
                                <?php endif;?>
                            </td>
                        </tr>
				        <? $index += 1; } ?>
                    </tbody>
                    <tfoot>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th><?=$priceSum?></th>
                    <th></th>
                    <th><?=$totalPriceSum?></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    </tfoot>
                </table>
            </div>
	
	
	
	
	
	
	
	        <?}?>
        </div><!-- panel-body -->
      </div><!-- panel -->       
    </div><!-- contentpanel -->  
  </div><!-- mainpanel -->
    <div class="modal fade" id="returnModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Վերադաձնել վաճառքը</h4>
                </div>
                <div class="modal-body">
                    Դուք համոզված ե՞ք
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                    <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="checks">Վերադաձնել</button>
                </div>
            </div>
        </div>
    </div>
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
<script>
jQuery(".date").mask("99-99-99");
jQuery(".time").mask("99:99:99");

$(".dateRangeFilterBtn").click(function() {
  window.location.href = '?start_date='+$('.dpd1').val()+'&end_date='+$('.dpd2').val();
});

$(".returnBtn").on('click',function() {
    $parent=$(this).parent().parent();
    $ID=$parent.attr('data-id');
    $('#returnModal').modal('show');
});
</script>
</body>
</html>