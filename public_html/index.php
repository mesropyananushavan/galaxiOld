<?php
$sidebar='dashboard';
include('config.php');

$total = mysql_num_rows(mysql_query("SELECT `id` FROM `cards`"));
$active = mysql_num_rows(mysql_query("SELECT `id` FROM `cards` WHERE `busy`=1"));
$activeClients = mysql_num_rows(mysql_query("SELECT `id` FROM `checks` WHERE DATE(`create_date`)>'".DATE("Y-m-d",strtotime("-1 month"))."' AND `deleted`=0 GROUP BY `client_id` HAVING COUNT(`id`)>1"));
$newClients = mysql_result(mysql_query("SELECT COUNT(*) FROM `clients` WHERE DATE(`create_date`)>'".DATE("Y-m-d",strtotime("-1 month"))."'"), 0);
$cardInfo = '';
if(isset($_GET['qr']))
  {
    if(!strpos($_GET['qr'],' '))
    {
      $searchBy = strlen($_GET['qr'])==5?'card_id':'key';
      $card = mysql_query("SELECT `id` FROM `cards` WHERE `". $searchBy ."`='".$_GET['qr']."'");
      if(mysql_num_rows($card)>0)
      {
        $clients = mysql_query("SELECT * FROM `clients` WHERE `card_id`='".mysql_result($card, 0)."' AND `deleted`=0");
        if(mysql_num_rows($clients)>0){
          $client = mysql_fetch_array($clients);
        
        if($client['password'] == ''){
          $clients = "clients";
          $modal = "#mailModal";
          $id = $client['id'];
          $cardInfo = '<div class="alert alert-block alert-danger fade in" style="display:flex;">
            <p style="margin-right:10px;"> Քարտը ապաակտիվացված է </p>
            <button class="btn btn-info" onclick=getEdit("clients",'.$id.',"#mailModal")><i class="fa fa-envelope"></i> Ակտիվացնել</button></div>';
          }
          else{
            $cardInfo = "";
            header("Location: profile.php?id=".$client['id']."&page=shopping");
          }
        }
        else
        {
          $cardInfo = '<div class="alert alert-block alert-success fade in">Տվյալ քարտը չի սպասարկվում</div>';
        }
      }
      else
      {
        $cardInfo = '<div class="alert alert-block alert-danger fade in">Նմանատիպ քարտ գոյություն չունի</div>';
      }
      
    }
    else{header("Location: workers.php?search=".$_GET['qr']);}
}

$today = getdate();
$clientsCount = mysql_result(mysql_query("SELECT COUNT(`id`) FROM `clients` WHERE `password` !='' AND `deleted`=0"), 0);

$deactiveClientsCount = mysql_result(mysql_query("SELECT COUNT(`id`) FROM `clients` WHERE `password` ='' AND `deleted`=0"), 0);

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
      <div class="row">
        <div class="col-sm-6 col-md-3">
          <div class="panel panel-dark panel-stat">
            <div class="panel-heading"    style="background-color: white;">              
              <div class="stat" style="margin:auto;">
                <div class="row">
                  <div class="col-xs-12" style="text-align: center;">                    
                      <?if($shop_admin){?>
                        <div style="width:35%; margin: auto; height:55px;">
                          <img src="./images/upload/shops/<?=$shopLogo['logo']?>" style="width:100%;" height="100%">
                        </div>
                      <?}else{?>                        
                        <img src='images/galaxylogo.png' style="width: 65px; height: 55px">
                      <?}?>                    
                  </div>
                </div><!-- row -->
              </div><!-- start -->              
            </div><!-- panel-heading -->
          </div><!-- panel -->
        </div><!-- col-sm-6 -->
        <div class="col-sm-6 col-md-3">
          <div class="panel panel-danger panel-stat">
            <div class="panel-heading" style="background-color: #033a69;">
              <div class="stat" >
                <div class="row">
                  <div class="col-xs-4">
                    <i class="fa fa-clock-o" style="border: none; padding: 0px;font-size: 56px;"></i>                   
                  </div>
                  <div class="col-xs-8">
                     <label id="timer" style="font-size: 37px; color: white;position: absolute; right: 16px; top: 21px;"> </label>
                  </div>                  
                </div><!-- row -->                
              </div><!-- stat -->              
            </div><!-- panel-heading -->
          </div><!-- panel -->
        </div><!-- col-sm-6 -->
        <div class="col-sm-6 col-md-3">
          <div class="panel panel-primary panel-stat">
            <div class="panel-heading">
              
              <div class="stat">
                <div class="row">
                  <div class="col-xs-4">
                    <img src="images/is-user.png" alt="">
                  </div>
                  <div class="col-xs-8">
                    <small class="stat-label">ակտիվ քարտապաններ</small>
                    <h1><?=$clientsCount?></h1>
                  </div>
                </div><!-- row -->
              </div><!-- stat -->
              
            </div><!-- panel-heading -->
          </div><!-- panel -->
        </div><!-- col-sm-6 -->
        <div class="col-sm-6 col-md-3">
          <div class="panel panel-success panel-stat">
            <div class="panel-heading" style="padding-bottom: 8px !important;">
              
              <div class="stat">
                <div class="row">
                  <div class="col-xs-3">
                    <img src="images/is-document.png" alt="">
                  </div>
                  <div class="col-xs-9">
                    <small class="stat-label">Ապաակտիվացված քարտապաններ</small>
                    <h1><?=$deactiveClientsCount?></h1>
                  </div>
                </div><!-- row -->
                  
              </div><!-- stat -->
              
            </div><!-- panel-heading -->
          </div><!-- panel -->
        </div><!-- col-sm-6 -->
      </div>


      


      <div class="panel panel-default panel-alt">
          <div class="panel-heading">
            <h3 class="panel-title">Փնտրել քարտ</h3>
          </div>
          <div class="panel-body">
            <form>
              <input type="text" class="form-control" autocomplete="off" placeholder="Մուտքագրեք քարտի կոդը կամ քարտապանի ամբողջական անունը" name="qr" id="search" value="<?=!empty($_GET['qr'])?$_GET['qr']:''?>">
              <button class="btn btn-white btn-block mt10" id="searchButton">Փնտրել</button>
            </form><!-- tab-content -->
          </div><!-- panel-body -->
      </div>

    <?=$cardInfo; ?>

    
    
    <a class="btn btn-success btn-lg m-bot15" data-toggle="modal" data-target="#addModal"><i class="glyphicon glyphicon-plus"></i> Ավելացնել քարտապան</a>
    </div>
  </div><!-- mainpanel --> 
</section>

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
      <label class="col-sm-4 control-label">Էլփոստ*</label>
      <div class="col-sm-8">
        <input type="text" data-type="email" class="form-control mysql-data required">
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
        <label class="col-sm-4 control-label">Քարտ*</label>
        <div class="col-sm-8">
        <select class="form-control chosen-select mysql-data required" data-type="card_id" data-placeholder="Ընտրեք քարտը">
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
        <label class="col-sm-4 control-label">Քարտի տեսակը*</label>
        <div class="col-sm-8">
          <select class="form-control chosen-select mysql-data required" data-type="type_id" data-placeholder="Ընտրեք քարտի տեսակը">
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

<script src="js/jquery-1.10.2.min.js"></script>
<script src="js/jquery-migrate-1.2.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/modernizr.min.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/toggles.min.js"></script>
<script src="js/retina.min.js"></script>
<script src="js/jquery.cookies.js"></script>

<script src="js/chosen.jquery.min.js"></script>
<script src="js/jquery.maskedinput.min.js"></script>

<script src="js/custom.js"></script>
<script src="js/common.js"></script>
<script type="text/javascript">
var $focus = true;




$('html').on('focusout','input',function(){
    $focus = true;
});
$('html').on('focusin','input',function(){
    $focus = false;
});

$(window).keydown( function(e) {
  if(((e.keyCode>=48 && e.keyCode<=57) || (e.keyCode>=96 && e.keyCode<=105)) && $focus) $('#search').focus();
});

$('#search').keyup(function(){
  length = $('#search').val().length;
  if(length==64) $("#searchButton").click();
});

jQuery(".birthday").mask("9999/99/99");
jQuery(".phone").mask("(999) 999-999");
</script>

<script>
    var d = new Date();
    setInterval(function() {
        d.setSeconds(d.getSeconds() + 1);
        var minute = '';
        var seconds = '';
        if((d.getMinutes() - d.getMinutes()%10) == 0){
          minute = '0';
        }
        if((d.getSeconds() - d.getSeconds()%10) == 0){
          seconds = '0';
        }
        $('#timer').text((d.getHours() +':' + minute + d.getMinutes() + ':' + seconds + d.getSeconds()));
    }, 1000);
</script>

</body>
</html>