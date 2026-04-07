<?php
$sidebar='workers';
include('config.php');

$client = mysql_fetch_array(mysql_query("SELECT * FROM `clients` WHERE `id`='".$_GET['id']."'"));


//shops where work client now
$clientShops = mysql_query("SELECT `shop_id`, `shop_name` FROM `client_history` WHERE `client_id`='".$_GET['id']."' AND `end_date` = '0000-00-00'");
$shops = '';
while($clientShop=mysql_fetch_array($clientShops)){
  if($clientShop['shop_id'] != 0){
    $shopName = mysql_fetch_array(mysql_query("SELECT `name` FROM `shops` WHERE `id`='".$clientShop['shop_id']."'"));   
    $shops = $shops.$shopName['name'].", ";
  }else{
    $shops = $shops.$clientShop['shop_name'].", ";
  }
}
$shops = substr($shops, 0, -2);



if($client['card_id']!='')
  $card = mysql_fetch_array(mysql_query("SELECT card_id FROM `cards` WHERE `id`='".$client['card_id']."'"));
$cardId = $card['card_id'];

$shop = mysql_fetch_array(mysql_query("SELECT name FROM `shops` WHERE `id`='".$client['shop_id']."'"));
$shopName = $shop['name'];

$cardType = mysql_fetch_array(mysql_query("SELECT * FROM `card_type` WHERE `id`='".$client['type_id']."' AND `deleted` = 0"));
$cardType = $cardType['type'];
$cardTypeId = $client['type_id'];

$changed = false;
$addCheckPerm = false;
  foreach($perms as $perm){
    if($perm == 3){
      $changed =true;
    } elseif ($perm == 5){
      $addCheckPerm = true;
    }
    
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
    <?if($permissions['workers']!=""){ ?>
      <div class="pageheader">
        <a href="workers.php"><h2><i class="fa fa-arrow-left"></i> Աշխատողներ</h2></a>
      </div>
    <?}?>
    <!-- headerbar -->
    <div class="contentpanel">
      
      <div class="row">       
        <div class="col-xs-12">
          <? if($client['photo']!=''){ ?><img src="./images/upload/clients/<?=$client['photo']?>" class="thumbnail img-responsive pull-left m-r-15" width="200px"><? } ?>
          <div class="profile-header">
            <h2 class="profile-name"><?=$client['first_name'].' '.$client['last_name'].' '.$client['father_name']?></h2>
            <?if($client['password']=='' && $client['status']==1){echo '<i class="fa fa-times" style="position: absolute;top: 5px;left: 179px;   color: red;font-size: 29px;"></i>';}
            if($client['password']=='' && $client['status']==0){echo '<i class="fa fa-ban" style="position: absolute;top: 5px;left: 179px;   color: yellow;font-size: 29px;"></i>';}
            if(!$client['password']==''){echo '<i class="fa fa-check" style="position: absolute;top: 5px;left: 179px;   color: green;font-size: 29px;"></i>';}?>
            <h4><?=$shops?></h4>
            <div class="profile-location"><i class="fa fa-envelope"></i> <?=$client['email']?></div>
            <div class="profile-location"><i class="fa fa-credit-card"></i> <?=$cardId.' '.$cardType?></div>
            <!-- <h2><i class="fa fa-star"></i> <?=$client['total_score']?> միավոր</h2> -->
            <div class="mb20"></div>
            <button class="btn btn-warning" <?=!$changed?'disabled':''?> onclick="getEdit('clients',<?=$_GET['id']?>,'#editModal')"><i class="fa fa-edit"></i> Փոփոխել</button>
            <?if($client['password']==''){?>
              <button class="btn btn-info" <?=!$changed?'disabled':''?> onclick="getEdit('clients',<?=$_GET['id']?>,'#mailModal')"><i class="fa fa-envelope"></i> Ակտիվացնել</button>
            <?}?>
             <button class="btn btn-primary" <?=!$changed?'disabled':''?> onclick="getEdit('clients',<?=$_GET['id']?>,'#editCardModal')"><i class="fa fa-edit"></i> Քարտի փոփոխություն</button>
            <!-- <a class="btn btn-success" data-toggle="modal" href="#specialModal"><i class="fa fa-gift"></i> Առանձնահատուկ նվեր</a> -->
            <?if($client['password']!=''){?>
              <button class="btn btn-danger" <?=!$changed?'disabled':''?> onclick="getEdit('clients',<?=$_GET['id']?>,'#deactivate')"><i class="fa fa-ban"></i> Ապաակտիվացնել</button>
            <?}?>
            <button class="btn" <?=!$changed?'disabled':''?>><a href="/admin/images/upload/cv/<?=$client['cv']?>" download> <i class="fa fa-download"></i> Բեռնել CV </a></button>
          </div><!-- profile-header -->
       </div>
     
<div class="modal fade" id="editCardModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Փոփոխել քարտը</h4>
      </div>
      <div class="modal-body">
    <form class="form">   
      <div class="form-group">
        <label class="col-sm-4 control-label">Քարտ*</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data required" data-type="card_id" data-placeholder="Ընտրեք քարտը">
            <option value="0">-</option>
            <option selected value="<?=$client['card_id']?>"><?=$cardId?></option>
        <?php $cards = mysql_query("SELECT * FROM `cards` WHERE `busy`=0");
        while($card=mysql_fetch_array($cards)){
        ?>
          <option value="<?=$card['id'];?>"><?=$card['card_id']?></option>
        <? } ?>
        </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Քարտի տեսակը*</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data required" data-type="type_id" data-placeholder="Ընտրեք քարտի տեսակը">
<!--        <option value="--><?//=$cardTypeId?><!--">--><?//=$cardType?><!--</option>       -->
        <?php $type = mysql_query("SELECT * FROM `card_type` WHERE `deleted`=0");
        while($cardType=mysql_fetch_array($type)){
        ?>
        <option value="<?=$cardType['id'];?>"><?=$cardType['type']?></option>
        <? } ?>
        </select>
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Մեկնաբանություն</label>
        <div class="col-sm-8">
          <textarea type="text" data-type="comment" class="form-control" placeholder="Թողնել մեկնաբանություն․․․"></textarea>  
        </div>  
      </div>    
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-warning action-btn" data-action="changeCard" data-table="clients">Հաստատել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Փոփոխել հաճախորդին</h4>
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
      <label class="col-sm-4 control-label">Էլ. հասցե*</label>
      <div class="col-sm-8">
        <input type="text" data-type="email" class="form-control mysql-data">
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
      <!-- Araks shop-->
      <div class="form-group">
        <label class="col-sm-4 control-label">Աշխատավայր*</label>
        <div class="col-sm-8">
            <?php $shop_name =mysql_fetch_array(mysql_query("SELECT `name` FROM `shops` WHERE `id`=".$client['shop_id']." AND `deleted` = 0 ")); ?>            
          <input disabled type="text"  class="form-control" value="<?=$shops?>">
        <!-- <select disabled="disabled" class="form-control chosen-select mysql-data required workinfo" data-type="shop_id" data-placeholder="Ընտրեք աշխատավայրը">
          <option value="<?=$client['shop_id']?>"> 
          </option>
          <?php $shops = mysql_query("SELECT * FROM `shops` WHERE `deleted`='0' ");
            while($shop=mysql_fetch_array($shops)){
          ?>
          <option value="<?=$shop['id'];?>"><?=$shop['name'];?></option>
          <? } ?>
        </select> -->
        </div>
      </div>
      <div class="form-group hide">
        <label class="col-sm-4 control-label">Պաշտոնը</label>
        <div class="col-sm-8">                     
            <input type="text" class="form-control workinfo" data-type="position">      
        </div>
      </div>
      <div class="form-group hide">
        <label class="col-sm-4 control-label">Աշխատանքի սկիզբ</label>
        <div class="col-sm-8">
          <input type="date" data-type="start_date" class="form-control workinfo" style="line-height: 13px !important;">
        </div>
      </div>
      <div class="form-group hide">
        <label class="col-sm-4 control-label">Աշխատանքի ավարտ</label>
        <div class="col-sm-8">
          <input type="date" data-type="end_date" class="form-control workinfo" style="line-height: 13px !important;">
        </div>
      </div> 
      <div class="form-group">
        <label class="col-sm-4 control-label">Նկար</label>
        <div class="col-sm-8">
          <div class="uploader_div"></div> 
          <input type="hidden" class="mysql-data photo_uploaded" data-type="photo" value="">
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">CV</label>
        <div class="col-sm-8">
          <div class="uploader_cv"></div> 
          <input type="hidden" class="mysql-data cv_uploaded" data-type="cv" value="">
        </div>
      </div>
      
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="clients">Հաստատել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
<div class="modal fade" id="mailModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ակտիվացնել</h4>
      </div>
      <div class="modal-body">
    <form class="form">
      Դուք ցանկանում ե՞ք ուղարկել ակտիվացման նամակ
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" class="btn btn-success action-btn" data-action="edit" data-table="sendActivationMail">Հաստատել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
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

        
          <ul class="nav nav-tabs">
            <li class="<?= $_GET['page']=='shopping'?'active':'';?>"><a href="?id=<?=$_GET['id']?>&page=shopping">Գնումների պատմություն</a></li>
            <li class="<?= $_GET['page']=='job_history'?'active':'';?>"><a href="?id=<?=$_GET['id']?>&page=job_history">Աշխատանքի պատմությունը</a></li> 
            <li class="<?= $_GET['page']=='card_history'?'active':'';?>"><a href="?id=<?=$_GET['id']?>&page=card_history">Քարտի պատմությունը</a></li>
              <li class="<?= $_GET['page']=='clients_services'?'active':'';?>"><a href="?id=<?=$_GET['id']?>&page=clients_services">Ծառայություններ</a></li>
          </ul>
        
       
          <?
          $user=mysql_fetch_array(mysql_query("SELECT `shop_id` FROM `users` WHERE `id`='".$_SESSION['user_id']."'")) or die(mysql_error());
          if($_GET['page']=='shopping'){?>
       
          <div class="panel panel-default">
            <div class="panel-body">
              <? if(!$client['deleted']){ 
                  if($client['password'] == ""){
                    $disabled = 'disabled';
                    $class = 'btn-grey';
                  } else {
                    $disabled = '';
                    $class = 'btn-success';
                  }
              if ($addCheckPerm === true) :
              ?>
               <a class="btn <?=$class?> m-bot15" data-toggle="modal" <?=$disabled?> data-target="#addCheck"><i class="glyphicon glyphicon-plus"></i> Ավելացնել</a>
              <? endif; } ?>
              <!-- <div class="ckbox ckbox-success pull-right">
                <input type="checkbox" id="checkboxSuccess" <?//=$_SESSION['deleted']?'checked':''?> />
                <label for="checkboxSuccess">Ցուցադրել ջնջվածները</label>
              </div> -->
              <?if($user['shop_id'] == 0){
                  $shopPerm = "";
                  
              } else{
	              $shopPerm = ' AND sh.id ='.$user["shop_id"];
              } ?>

                <div class="table-responsive">
                <table class="table table-hover table-bordered" id="table2">
                  <thead>
                     <tr>
                        <th>#</th>
                        <th>Խանութ</th>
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

                  $checks = mysql_query("SELECT ch.*, sh.`name` as `shop_name` FROM `checks` ch LEFT JOIN `shops` sh ON sh.`id` = ch.`shop_id` WHERE ch.`client_id`=".$_GET['id']."{$shopPerm}");
                  $index = 1;
                  while($check=mysql_fetch_array($checks)){
                  ?>
                     <tr data-id="<?=$check['id'];?>" class="no-permission <? echo $check['deleted']?'deleted ':'';?>">
                        <td><?=$index;?></td>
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
               </table>
              </div> 
            </div><!-- panel-body -->
          </div><!-- panel -->             
      </div><!-- row -->
    </div>
  </div><!-- mainpanel -->
</section>
<!-- Modal Add-->
<div class="modal fade" id="addCheck" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title">Ավելացնել նոր գնում</h4>
      </div>
      <div class="modal-body">
    <form class="form">
      <input type="hidden" class="mysql-data" value="<?=$_GET['id']?>" data-type="client_id">
      <input type="hidden" class="cardTypeId" value="<?=$cardTypeId?>" data-type="card_type_id">
      <!-- Araks -->
      <div class="form-group">
        <label class="col-sm-4 control-label">Խանութ*</label>
        <div class="col-sm-8">        
       
        <?php
        $disabledPerm = 'disabled';
          $user = mysql_fetch_assoc(mysql_query("SELECT `shop_id` FROM `users` WHERE `id`= ".$_SESSION['user_id']));
          if($user['shop_id'] != 0){
            $shop = mysql_fetch_array(mysql_query("SELECT * FROM `shops` WHERE `id` = ".$user['shop_id']." AND ".checkDeleted()));
            if($shop['editable_discount'] === '1'){
	            $disabledPerm = '';
            }
            echo "<select class='form-control chosen-select mysql-data required' data-type='shop_id' data-placeholder='Ընտրեք խանութը'>
                  <option value=".$shop['id'].">".$shop['name']."</option></select>";
          }else{
            $shops = mysql_query("SELECT * FROM `shops` WHERE ".checkDeleted());
            echo "<select class='form-control chosen-select mysql-data required' data-type='shop_id' data-placeholder='Ընտրեք խանութը'><option value=''></option>";
            while($shop=mysql_fetch_array($shops)){
            echo "<option value=".$shop['id'].">".$shop['name']."</option>";       
          } 
          echo "</select>";
          } 
        ?>

        </div>
      </div>      
      <div class="form-group">
        <label class="col-sm-4 control-label">Գումար*</label>
        <div class="col-sm-8">
          <input type="number" data-type="price" class="form-control mysql-data required">
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Ապրանքի քանակ</label>
        <div class="col-sm-8">
          <input type="number" data-type="count" class="form-control mysql-data" value="1">
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Զեղչ</label>
        <div class="col-sm-8">
          <input type="text" class="sale form-control mysql-data" value="%" data-type="discount" <?= $disabledPerm?> style="width: 50px; text-align: right; padding: 0px 6px;">
        </div>
      </div>      
      <div class="form-group">
      <label class="col-sm-4 control-label">Ընդհանուր գումար</label>
      <div class="col-sm-8">
        <input data-type="total_price" disabled class="total_price mysql-data" style="width: 150px; text-align: right; padding: 0px 6px;">
      </div>
      </div>
      <div class="form-group">
        <label class="col-sm-4 control-label">Մեկնաբանություն</label>
        <div class="col-sm-8">
          <textarea data-type="comment" class="form-control mysql-data"></textarea> 
        </div>
      </div>      
    </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
        <button type="button" disabled class="btn btn-success action-btn" data-action="add" data-table="checks">Հաստատել</button>
      </div>
    </div><!-- modal-content -->
  </div><!-- modal-dialog -->
</div><!-- modal -->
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
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
<?}else if($_GET['page']=='card_history'){?>            
          <div class="panel panel-default">
            <div class="panel-body">                            
              <div class="table-responsive">
                <table class="table table-hover table-bordered" id="table2">
                  <thead>
                     <tr>
                    <th>#</th>                    
                    <th>Ամսաթիվ</th> 
                    <th>Քարտ</th>          
                    <th>Քարտի տեսակը</th>
                    <th>Մեկնաբանություն</th>                    
                 </tr>
                  </thead>
                  <tbody>
                  <!-- araks -->
                    <?php $sql = mysql_query("SELECT ch.*, ct.`type`, c.`card_id` AS `card_id` FROM `card_history` ch LEFT JOIN `card_type` ct ON  ch.`type_id` = ct.`id` LEFT JOIN `cards` c ON c.`id` = ch.`card_id` WHERE ch.`client_id`=".$_GET['id']);
                      $index = 1;
            while($cardHistory=mysql_fetch_array($sql)){ ?>
                    <tr class="no-permission">
                        <td><?=$index?></td>
                        <td><?=$cardHistory['create_date']?></td>
                        <td><?=$cardHistory['card_id']?></td>
                        <td><?=$cardHistory['type']?></td>
                        <td><?=$cardHistory['comment']?></td>                    
                    </tr>
                  <? $index++; } ?>
                  </tbody>
               </table>
              </div>                
            </div><!-- panel-body -->
          </div>



          <?}else if($_GET['page']=='job_history'){?>
            
          <div class="panel panel-default">
            <div class="panel-body">
              <? if(!$client['deleted']){ ?>
               <a class="btn btn-success m-bot15" <?=!$changed?'disabled':''?> data-toggle="modal" data-target="#addHistory"><i class="glyphicon glyphicon-plus"></i> Ավելացնել պատմություն</a>
              <? } ?>              
              <div class="table-responsive">
                <table class="table table-hover table-bordered" id="table2">
                  <thead>
                     <tr>
                        <th>#</th> 
                        <th>Աշխատավայր</th>
                        <th>Տեսակը</th>
                        <th>Պաշտոն</th>    
                        <th>Աշխատանքի սկիզբ</th>  
                        <th>Աշխատանքի ավարտ</th>                        
                        <th>Ավելացման օրը</th>                       
                        <th><i class="fa fa-edit"></i></th>
                     </tr>
                  </thead>
                  <tbody>
                  <!-- araks -->
                    <?php $sql = mysql_query("SELECT ch.*,ch.`shop_name` AS `name`, sh.`name` AS `shop_name` FROM `client_history` ch LEFT JOIN `shops` sh ON ch.`shop_id` = sh.`id` WHERE `client_id`=".$_GET['id']);
                    	$index = 1;
						while($history=mysql_fetch_array($sql)){	
            if($history['end_date'] == "0000-00-00"){
              $history['end_date'] = 'մինչ օրս';
            }					
					?>
                    <tr class="no-permission">
                      <td><?=$index?></td>
                      <td><?if($history['shop_id']!=0){echo $history['shop_name'];}else{echo $history['name'];}?></td>
                      <td><?if($history['shop_id']==0){echo 'Խմբից դուրս է';}else{echo 'Խմբում է';}?></td>
                      <td><?=$history['position']?></td>
                      <td><?=$history['start_date']?></td>
                      <td><?=$history['end_date']?></td>
                      <td><?=$history['create_date']?></td>
                      <td> <button class="btn btn-warning" <?=!$changed?'disabled':''?> onclick="getEdit('client_history',<?=$history['id']?>,'#editHistoryModal')"><i class="fa fa-edit"></i> Փոփոխել</button></td>
                    </tr>
                    <? $index +=1; }?>
                  </tbody>
               </table>
              </div>                
            </div><!-- panel-body -->
          </div><!-- panel -->      
         	<div class="modal fade" id="addHistory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		  <div class="modal-dialog">
		    <div class="modal-content">
		      <div class="modal-header">
		        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		        <h4 class="modal-title">Ավելացնել նոր աշխատավայր</h4>
		      </div>
		      <div class="modal-body">
				    <form class="form">
				      <input type="hidden" class="mysql-data" value="<?=$_GET['id']?>" data-type="client_id">
				      <div class="form-group">
				        <label class="col-sm-4 control-label">Աշխատավայր</label>
				        <div class="col-sm-8">
					        <select class="form-control chosen-select mysql-data required" data-type="shop_id" data-placeholder="Ընտրեք խանութը" >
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
				      	<label class="col-sm-4 control-label">Տեսակը</label>
					      <div class="col-sm-8" style="display:flex;">					        
					        	<label style="padding:0px 20px;"><input type="radio" name="type" value="1" class="inGroup" checked>Խմբում է</label>    
						        <label><input type="radio" name="type" value="0" class="outOfGroup">Խմբից դուրս է</label>              
					      </div>					       
				      </div>
				      <div class="form-group hide">
				      	<label class="col-sm-4 control-label">Ավելացնել աշխատավայրը</label>
					      <div class="col-sm-8">					           
					          <input type="text" class="form-control mysql-data otherShop" data-type="shop_name" >      
					      </div>
				      </div>
				      <div class="form-group">
				      	<label class="col-sm-4 control-label">Պաշտոնը</label>
					      <div class="col-sm-8">					           
					          <input type="text" class="form-control mysql-data" data-type="position">      
					      </div>
				      </div>				      
				      <div class="form-group">
				      	<label class="col-sm-4 control-label">Աշխատանքի սկիզբ</label>
					      <div class="col-sm-8">
					        <input type="date" data-type="start_date" class="form-control mysql-data" style="line-height: 13px !important;">
					      </div>
				      </div>
				      <div class="form-group">
				      	<label class="col-sm-4 control-label">Աշխատանքի ավարտ</label>
					      <div class="col-sm-8">
					        <input type="date" data-type="end_date" class="form-control mysql-data" style="line-height: 13px !important;">
					      </div>
				      </div>				      
				    </form>
		      </div>
		      <div class="modal-footer">
		        <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
		        <button type="button" class="btn btn-success action-btn" data-action="add" data-table="client_history">Հաստատել</button>
		      </div>
		    </div><!-- modal-content -->
		  </div><!-- modal-dialog -->
		</div>
    <div class="modal fade" id="editHistoryModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Փոփոխել Աշխատանքի պատմությունը</h4>
                </div>
                <div class="modal-body">
                    <form class="form">
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Պաշտոն</label>
                            <div class="col-sm-8">
                                <input type="text" data-type="position" class="form-control mysql-data">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Աշխատանքի սկիզբ</label>
                            <div class="col-sm-8">
                                <input type="date" data-type="start_date" class="form-control mysql-data">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Աշխատանքի ավարտ</label>
                            <div class="col-sm-8">
                                <input type="date" data-type="end_date" class="form-control mysql-data">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                    <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="client_history">Հաստատել</button>
                </div>
            </div><!-- modal-content -->
        </div><!-- modal-dialog -->
    </div><!-- modal -->

    </div><!-- row -->
    </div>
  </div><!-- mainpanel -->
</section>
<!-- Modal Add-->

          <?php }
 else if($_GET['page']=='clients_services'){?>

<div class="panel panel-default">
    <div class="panel-body">
		<? if(!$client['deleted']){ ?>
            <a class="btn btn-success m-bot15" data-toggle="modal" data-target="#addService"><i class="glyphicon glyphicon-plus"></i> Ավելացնել Ծառայություն</a>
		<? } ?>
        <div class="table-responsive">
            <table class="table table-hover table-bordered" id="table2">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Անվանում</th>
                    <th>Խանութ</th>
                    <th>Զեղչ</th>
                    <th>Վճարման օր</th>
                    <th>Վավեր է մինչև</th>
                    <th>Ստեղծման ամսաթիվ</th>
                    <th>Կասեցված</th>
                    <th><i class="fa fa-edit"></i></th>
                </tr>
                </thead>
                <tbody>
                <!-- araks -->
				<?php $sql = mysql_query("SELECT cs.*, sh.`name` AS `shop_name`,s.title, cs.deleted FROM `clients_services` cs LEFT JOIN services s ON cs.service_id = s.id LEFT JOIN services_group sg ON s.services_group_id = sg.id LEFT JOIN `shops` sh ON sg.`shop_id` = sh.`id` WHERE cs.deleted = 0 AND `client_id`=".$_GET['id']);
				$index = 1;
				while($history=mysql_fetch_array($sql)){
					?>
                    <tr data-id="<?=$history['id']?>" class="no-permission">
                        <td><?=$index?></td>
                        <td><?= $history['title'];?></td>
                        <td><?= $history['shop_name'];?></td>
                        <td><?= $history['discount'];?></td>
                        <td><?=$history['pay_day']?></td>
                        <td><?=$history['expire_date']?></td>
                        <td><?=$history['create_date']?></td>
                        <td><?=$history['deactivated']?></td>
                        <td> <button class="btn btn-warning" <?=!$changed?'disabled':''?> onclick="getEdit('clients_services',<?=$history['id']?>,'#editServiceModal')"><i class="fa fa-edit"></i> Փոփոխել</button>
                            <a class="btn-delete btn btn-xs btn-<?=$history['deleted']?'info':'danger';?>"><i class="<?=$history['deleted']?'fa fa-undo':'glyphicon glyphicon-remove';?>"></i></a>
                        </td>
                    </tr>
					<? $index +=1; }?>
                </tbody>
            </table>
        </div>
    </div><!-- panel-body -->
</div><!-- panel -->
<div class="modal fade" id="addService" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Կցել Ծառայություն</h4>
            </div>
            <div class="modal-body">
                <form class="form">
                    <input type="hidden" class="mysql-data" value="<?=$_GET['id']?>" data-type="client_id">
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Ծառայություն</label>
                        <div class="col-sm-8">
                            <select class="form-control chosen-select mysql-data required" data-type="service_id" data-placeholder="Ընտրեք Ծառայություն" >
                                <option value=""></option>
								<?php
								   foreach (getServices($_GET['id']) as $services) { ?>
                                    <option value="<?=$services['id']?>"><?=$services['title']?></option>
								   <?php } ?>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" class="cardTypeId" value="<?=$cardTypeId?>" data-type="card_type_id">
                    <div class="form-group ">
                        <label class="col-sm-4 control-label">Զեղչ</label>
                        <div class="col-sm-8">
                            <input type="number" class="form-control mysql-data " data-type="discount" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Վճարման օր</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control mysql-data" data-type="pay_day">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Վավեր է մինչև</label>
                        <div class="col-sm-8">
                            <input type="date" data-type="expire_date" class="form-control mysql-data" style="line-height: 13px !important;">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                <button type="button" class="btn btn-success action-btn" data-action="add" data-table="clients_services">Հաստատել</button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div>
<div class="modal fade" id="editServiceModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Փոփոխել</h4>
            </div>
            <div class="modal-body">
                <form class="form">
                    <input type="hidden" class="mysql-data" value="<?=$_GET['id']?>" data-type="client_id">
                    <div class="form-group ">
                        <label class="col-sm-4 control-label">Զեղչ</label>
                        <div class="col-sm-8">
                            <input type="number" class="form-control mysql-data " data-type="discount" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Վճարման օր</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control mysql-data" data-type="pay_day">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label">Վավեր է մինչև</label>
                        <div class="col-sm-8">
                            <input type="date" data-type="expire_date" class="form-control mysql-data" style="line-height: 13px !important;">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Չեղարկել</button>
                <button type="button" class="btn btn-warning action-btn" data-action="edit" data-table="clients_services">Հաստատել</button>
            </div>
        </div><!-- modal-content -->
    </div><!-- modal-dialog -->
</div><!-- modal -->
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
                     <button type="button" class="btn btn-danger action-btn" data-action="del" data-table="clients_services">Ջնջել</button>
                 </div>
             </div><!-- modal-content -->
         </div><!-- modal-dialog -->
     </div><!-- modal -->

</div><!-- row -->
</div>
</div><!-- mainpanel -->
</section>
<!-- Modal Add-->

<?php } ?>
  



      
   




        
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
<script src="js/jquery.maskedinput.min.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
<script>
//upload image
$('.uploader_div').ajaxupload({
    url:'upload.php',
    remotePath:'images/upload/clients/',
    thumbHeight:900,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:900,     //max thumbnial width if set generate thumbnial of images on server side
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
$('.uploader_cv').ajaxupload({
    url:'uploadcv.php',
    remotePath:'images/upload/cv/',
    thumbHeight:900,    //max thumbnial height if set generate thumbnial of images on server side
    thumbWidth:900,     //max thumbnial width if set generate thumbnial of images on server side
    thumbPostfix:'',  //set the post fix of generated thumbs, default filename_thumb.ext,
    thumbPath:'images/upload/cv/',
    autoStart: true,
    onSelect: function(file_name){
         $('.ax-file-list li:not(:last)').remove();
    },
    success: function(file_name){
         $('.ax-progress-info').html(file_name);
         $('.cv_uploaded').val(file_name);
    }
});

jQuery(".date").mask("99-99-99");
jQuery(".time").mask("99:99");
jQuery(".birthday").mask("9999/99/99");
jQuery(".phone").mask("(999) 999-999");

$(".returnBtn").on('click',function() {
    $parent=$(this).parent().parent();
    $ID=$parent.attr('data-id');
        $('#returnModal').modal('show');
});
</script>
</body>
</html>