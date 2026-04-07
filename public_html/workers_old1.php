<?php
$sidebar='workers';
include('config.php');
$search = "";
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
    <style>
        nav {
            position: absolute;
            right: 30px;
        }
        .panel-body {
            padding-bottom: 50px;
        }
        #tableExcel_paginate {
            display: none !important;
            opacity: 0 !important;
        }
        .pagination .page-item a.active {
            background: #428bca !important;
            color: #ffffff;
        }
    </style>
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
      <? if(isset($_GET['search'])){ ?>  
      <div class="panel panel-default panel-alt">
          <div class="panel-heading">
            <div class="panel-btns">
              <a href="./workers.php">×</a>
              <a href="#" class="minimize">−</a>
            </div>
            <h4 class="panel-title">Փնտրել աշխատող</h4>
          </div>
          <div class="panel-body">
            <form>
              <input type="text" class="form-control" placeholder="Մուտքագրեք քարտի այդին կամ QR կոդը" name="search" value="<?=$_GET['search']?>">
              <button class="btn btn-white btn-block mt10">Փնտրել</button>
            </form><!-- tab-content -->
          </div><!-- panel-body -->
      </div>
      <? } ?>
      <div class="panel panel-default">
        <div class="panel-body">
          <? if(isset($access[2]) && $access[2] ===true){ ?><a class="btn btn-success m-bot15" data-toggle="modal" data-target="#addModal"><i class="glyphicon glyphicon-plus"></i> Ավելացնել նորը</a><? } ?>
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
              <div style="display: flex">
                  Ցուցադրել
                  <form method="get" enctype="multipart/form-data" style="margin-inline: 5px">
                      <input id="rowsLimit" type="hidden" value="<?= isset($_GET['page1']) ? $_GET['page1'] : '' ?>">
                      <select name="page1" id="page1" onchange="this.form.submit()">
                          <option value="10" <?= isset($_GET['page1']) && (int)$_GET['page1'] === 10 ? 'selected' : ''?>>10</option>
                          <option value="25" <?= isset($_GET['page1']) && (int)$_GET['page1'] === 25 ? 'selected' : ''?>>25</option>
                          <option value="50" <?= isset($_GET['page1']) && (int)$_GET['page1'] === 50 ? 'selected' : ''?> >50</option>
                          <option value="100" <?= isset($_GET['page1']) && (int)$_GET['page1'] === 100 ? 'selected' : ''?>>100</option>
                      </select>
                  </form>
                  արդյունքներ մեկ էջում
              </div>
            <table class="table table-hover" id="tableExcel">
              <thead>
                 <tr>
                    <th>#</th>
                    <th>Քարտ</th>
                    <th>Քարտի տեսակը</th>
                    <th>Ընկերություն</th>
                     <th>Ներկա աշխատավայր</th>
                     <th>Պաշտոնը</th>
                    <th>Անուն</th>
                    <th>Ազգանուն</th>
                    <th>Հեռ</th>
                    <th>Անձնագիր</th>
                    <th>Էլփոստ</th>
                    <th>Գրանցման ամսաթիվ</th>
                    <th><i class="fa fa-trash-o"></i></th>


                 </tr>
              </thead>
              <tbody>
      				<?
              //checks count
              $checks = mysql_query("SELECT COUNT(*) as `count`,SUM(`total_price`) as `price`,`client_id` FROM `checks` WHERE `deleted`=0 GROUP BY `client_id`");
              $index = 1;
              while($check = mysql_fetch_array($checks)){
                $checkCount[$check['client_id']] = $check['count'];
                $checkPrice[$check['client_id']] = $check['price']; 
              }
              //gifts count
              // $gifts = mysql_query("SELECT COUNT(*) as `count`,`client_id` FROM `gifts_history` WHERE `deleted`=0 GROUP BY `client_id`");
              // while($gift = mysql_fetch_array($gifts)) $giftCount[$gift['client_id']] = $gift['count']; 

              $user = mysql_fetch_assoc(mysql_query("SELECT `shop_id` FROM `users` WHERE `id`= ".$_SESSION['user_id']));

              if(isset($_GET['search'])){
                $search = " (CONCAT(c.`first_name`,' ',c.`last_name`) LIKE '%".$_GET['search']."%' OR CONCAT(c.`last_name`,' ',c.`first_name`) LIKE '%".$_GET['search']."%') AND ";
              }
              if(!$_SESSION['deleted']){$checkDeleted = "c.`deleted`=0";}else{$checkDeleted = "1=1";}

              if($user['shop_id'] != 0){
                $clients = mysql_query("SELECT c.*, ct.`type` as `type` FROM `clients` c LEFT JOIN `card_type` ct ON ct.`id` = c.`type_id` WHERE c.`shop_id` = ".$user['shop_id']." AND ".$search.$checkDeleted);
              }else{
                $clients = mysql_query("SELECT c.*, ct.`type` as `type`, sh.name as shop_title, ca.card_id as cardId FROM `clients` c LEFT JOIN `card_type` ct ON ct.`id` = c.`type_id` LEFT JOIN cards ca on c.card_id = ca.id LEFT JOIN shops sh ON c.shop_id = sh.id WHERE ".$search.$checkDeleted);
              }
			        $now = date('Y-m-d');
                    if (!isset ($_GET['page']) ) {
                        $page_number = 1;
                    } else {
                        $page_number = $_GET['page'];
                    }
                    $limit = 10;
                    if(isset($_GET['page1'])){
                        $limit = $_GET['page1'];
                    }
                    $initial_page = ($page_number-1) * $limit;
                    $result = mysql_query("SELECT c.*, ct.`type` as `type`, sh.name as shop_title, ca.card_id as cardId FROM `clients` c LEFT JOIN `card_type` ct ON ct.`id` = c.`type_id` LEFT JOIN cards ca on c.card_id = ca.id LEFT JOIN shops sh ON c.shop_id = sh.id WHERE ".$search.$checkDeleted);
                    $total_rows = mysql_num_rows($clients);
                    $total_pages = ceil ($total_rows / $limit);
                    $result = mysql_query("SELECT c.*, ct.`type` as `type`, sh.name as shop_title, ca.card_id as cardId FROM `clients` c LEFT JOIN `card_type` ct ON ct.`id` = c.`type_id` LEFT JOIN cards ca on c.card_id = ca.id LEFT JOIN shops sh ON c.shop_id = sh.id WHERE ".$search.$checkDeleted." LIMIT ".$initial_page.','.$limit);

                    while ($row = mysql_fetch_array($result)) {
				        $sql = <<<SQL
SELECT sh.name FROM client_history h
    LEFT JOIN shops sh ON h.shop_id = sh.id
WHERE h.client_id = {$row['id']}
AND h.start_date < '{$now}'
AND (h.end_date is null OR h.end_date > '{$now}')
ORDER BY h.id DESC
SQL;
				        $query = mysql_query($sql);
				        $currentShop = mysql_fetch_assoc($query);
      //           if($client['birthday']=='') $age='-';
      //           else{
      //             $birthDate = $client['birthday'];
				  // $birthDate = explode(".", $birthDate);
				  // $age = (date("md", date("U", mktime(0, 0, 0, $birthDate[0], $birthDate[1], $birthDate[2]))) > date("md")
				  //   ? ((date("Y") - $birthDate[2]) - 1)
				  //   : (date("Y") - $birthDate[2]));
      //           }

                if($row['password']=='' && $row['status'] == 1){
                  $color = 'danger';
                }else if($row['password']=='' && $row['status'] == 0){
                   $color = 'faded';
                 }else{
                  $color = 'info';
                 }
                $clientPosition = mysql_fetch_assoc(mysql_query("SELECT `position` FROM `client_history` WHERE `client_id`= ".$row['id']));
      				?>
                        <tr class="<?= $row['deleted'] ? 'deleted ' : ''; ?> no-permission <?= $color ?>"
                            data-id="<?= $row['id'] ?>">
                            <td><?= $index; ?></td>
                            <td><?= $row['cardId']; ?></td>
                            <td><?= $row['type']; ?></td>
                            <td><?= $row['shop_title']; ?></td>
                            <td><?= isset($currentShop['name']) ? $currentShop['name'] : ''; ?></td>
                            <td><?= $clientPosition['position']; ?></td>
                            <td><?= $row['first_name']; ?></td>
                            <td><?= $row['last_name']; ?></td>
                            <td><?= $row['phone']; ?></td>
                            <td><?= $row['passport']; ?></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= date("d.m.y", strtotime($row['create_date'])); ?></td>
                            <td><? if ($access[4]) { ?><a
                                    class="btn-delete btn btn-xs btn-<?= $row['deleted'] ? 'info' : 'danger'; ?>"><i
                                            class="<?= $row['deleted'] ? 'fa fa-undo' : 'glyphicon glyphicon-remove'; ?>"></i>
                                    </a><? } ?>
                                <a href="profile.php?id=<?= $row['id'] ?>&page=shopping" class="btn-success btn btn-xs"><i
                                            class="fa fa-info"></i></a>
                            </td>
                        </tr>
      				<? $index += 1; } ?>
              </tbody>
            </table>
              <nav aria-label="Page navigation example">
                  <ul class="pagination">
                      <li class="page-item">
                          <a class="page-link firstPage" href="workers.php">Առաջին էջ</a>
                      </li>
                      <?
                      if ($page_number >= 2) { ?>
                          <li class="page-item">
                              <a class="page-link previousPage" href="workers.php?<?= isset($_GET['page1']) ? 'page1='.$_GET['page1'].'&&' : '' ?>page=<?= ($page_number - 1) ?>">Նախորդ էջ</a>
                          </li>
                      <? } ?>
                      <?
                      for ($i = 1; $i <= $total_pages; $i++) {
                          if ($i == $page_number) { ?>
                              <li class="page-item">
                                  <a class="active" href="workers.php?<?= isset($_GET['page1']) ? 'page1='.$_GET['page1'].'&&' : '' ?>page=<?= $i ?>"><?= $i ?></a>
                              </li>
                          <? } else { ?>
                              <li class="page-item">
                                  <a href="workers.php?<?= isset($_GET['page1']) ? 'page1='.$_GET['page1'].'&&' : '' ?>page=<?= $i ?>"><?= $i ?></a>
                              </li>
                              <?
                          }
                      };
                      if ($page_number < $total_pages) {
                          ?>
                          <li class="page-item">
                              <a class="page-link nextPage" href="workers.php?<?= isset($_GET['page1']) ? 'page1='.$_GET['page1'].'&&' : '' ?>page=<?= ($page_number + 1) ?>">Հաջորդ էջ</a>
                          </li>
                          <?
                      }
                      ?>
                      <li class="page-item">
                          <a class="page-link lastPage" href="workers.php?<?= isset($_GET['page1']) ? 'page1='.$_GET['page1'].'&&' : '' ?>page=<?= $total_pages ?>">Վերջին էջ</a>
                      </li>
                  </ul>
              </nav>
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
      <label class="col-sm-4 control-label">Էլփոստ</label>
      <div class="col-sm-8">
        <input type="text" data-type="email" class="form-control mysql-data ">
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
        <label class="col-sm-4 control-label">Քարտ</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data " data-type="card_id" data-placeholder="Ընտրեք քարտը">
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
        <label class="col-sm-4 control-label">Քարտի տեսակը</label>
        <div class="col-sm-8">
          <select class="form-control chosen-select mysql-data" data-type="type_id" data-placeholder="Ընտրեք քարտի տեսակը">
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

const pageButtons = document.querySelectorAll('.page-item > a:not(#tableExcel_paginate a, .firstPage, .previousPage, .nextPage, .lastPage)');
let activeIndex;
pageButtons.forEach((button, index) => {
    if(button.classList.contains('active')) { activeIndex = index; }
})
pageButtons.forEach((button, index) => {
    if((index < activeIndex && activeIndex - index > 4) || (index > activeIndex && index - activeIndex > 4)) { button.style.display = 'none'; }
})

// const maxCount = document.querySelector('#rowsLimit');
// const limitOptions = document.querySelectorAll('#page1 > option');
//
// limitOptions.forEach(option => {
//     if(option.value === maxCount.value) { option.setAttribute('selected', 'true') }
// })

</script>
</body>
</html>