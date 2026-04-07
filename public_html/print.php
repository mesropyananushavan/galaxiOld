<? 
$sidebar='clients';
include('config.php');

$get = mysql_fetch_array(mysql_query("SELECT g.*,c.`card_id` FROM `gifts_history` g LEFT JOIN `clients` cl ON g.`client_id`=cl.`id` LEFT JOIN `cards` c ON cl.`card_id`=c.`id` WHERE g.`id`='".$_GET['id']."'"));
$gift = mysql_fetch_array(mysql_query("SELECT g.*,s.`name` FROM `gifts` g LEFT JOIN `shops` s ON g.`shop_id`=s.`id` WHERE g.`id`='".$get['gift_id']."'"));

mysql_query("UPDATE `gifts_history` SET `printed`=1 WHERE `id`='".$get['id']."'");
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
    <link href="css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container">
      <h2 class="text-center">ՆՎԵՐԻ ՍՏԱՑԱԿԱՆ | GIFT RECEIPT <img src="./images/club_card.png" width="150px"></h2>
      <hr>
    	<div class="row">
        <div class="col-xs-5">
          <img class="featurette-image img-responsive center-block data" src="./images/upload/gifts/<?=$gift['photo']?>" data-holder-rendered="true" data-type="photo">
        </div>
        <div class="col-xs-7">
          <p class="lead"><b>Նվերի անվանումը՝</b> <?=$gift['title_hy']?></p>
          <p class="lead"><b>Նվերի կոդը՝</b> <?=$get['key']?></p>
          <p class="lead"><b>Խանութը՝</b> <?=$gift['name']?></p>
          <p class="lead"><b>Քարտի համարը՝</b> <?=$get['card_id']?></p>
          <br><br>
          <p class="lead"><b>Ամսաթիվ՝</b> <?=date("d.m.y")?></p>
        </div>
      </div>
      <br>
      <p class="lead">Նվերի ստացականը հարկավոր է ներկայացնել համապատասխան խանութ մինչև նվերի հասանելիության ժամկետի ավարտը, որը նշված է համակարգում:</p>
    </div>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-1.10.2.min.js"></script>
    <script type="text/javascript">
      $(document).ready(function(){ 
        window.print(); 
      }); 
      setTimeout(function(){ window.close(); }, 2000);
    </script>
  </body>
</html>