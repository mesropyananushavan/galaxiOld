<?php
// ini_set('display_errors', 1);
require __DIR__ . '/config_db.php';


$userPerms = array(
    "dashboard" => array("Գլխավոր","Հասանելի"),
    "shops" => array("Խանութներ","Հասանելի","Ավելացնել","Փոփոխել","Ջնջել"),
    "services" => array("Ծառայություններ","Հասանելի","Ավելացնել","Փոփոխել","Ջնջել"),
    "workers" => array("Քարտապաններ","Հասանելի","Ավելացնել","Փոփոխել","Ջնջել","Կցել Չեկ"),
    "notifications" => array("Ծանուցումներ","Հասանելի","Փոփոխել"),
    "birthdays" => array("Ծննդյան օրեր","Հասանելի"),
    "checks" => array("Հաշվետվություններ","Հասանելի"),   
    "users" => array("Օգտատերեր","Հասանելի","Ավելացնել","Փոփոխել","Ջնջել"),
    "card_type" => array("Քարտեր","Հասանելի","Ավելացնել","Փոփոխել","Ջնջել"),    
    "settings" => array("Կայք","Հասանելի")
);

$sidebarArr = array(
    "dashboard"=> array(
        "title"=>"Գլխավոր",
        "icon"=>"home",
        "href"=>"index.php"
    ),    
    "shops"=> array(
        "title"=>"Խանութներ",
        "icon"=>"shopping-cart",
        "href"=>"shops.php"        
    ),
	"services"=> array(
		"title"=>"Ծառայություններ",
		"icon"=>"list",
		"href"=>"",
		"submenu"=>array(
			"services"=>"Ծառայություններ",
			"services_group"=>"Խմբեր",
			"services_rules"=>"Խմբերի արգելքներ"
		)
	),
    "workers"=> array(
        "title"=>"Քարտապաններ",
        "icon"=>"users",
        "href"=>"workers.php"        
    ),
    "notifications"=> array(
        "title"=>"Ծանուցումներ",
        "icon"=>"bell",
        "href"=>"",
        "submenu"=>array(
            "change_type"=>"Քարտերի փոփոխումներ",
            "blocking"=>"Ապաակտիվացումներ"
        )
    ),
    "birthdays"=> array(
        "title"=>"Ծննդյան օրեր",
        "icon"=>"gift",
        "href"=>"birthdays.php"       
    ),
    "users"=> array(
        "title"=>"Օգտատերեր",
        "icon"=>"user",
        "href"=>"",
        "submenu"=>array(
            "users"=>"Օգտատերեր",
            "logs"=>"Գործողությունների պատմություն",
	        
        )
    ),       
    "card_type"=> array(
        "title"=>"Քարտեր",
        "icon"=>"credit-card",
        "href"=>"",
        "submenu"=>array(
            "card_type"=>"Քարտի տեսակ",
            "card_list"=>"Քարտեր",
            "history"=>"Քարտերի պատմություն",
            "busy_cards"=>"Զբաղված քարտեր"
        )       
    ),
    "checks"=> array(
        "title"=>"Հաշվետվություններ",
        "icon"=>"paste",
        "href"=>"",
        "submenu"=>array(          
            "the_most_active_shops"=>"Խանութներ",
            "cardholders"=>"Քարտապաններ",
            "inactive_cards"=>"Պասիվ քարտապաններ",
            "work_history"=>"Աշխատակիցների տեղափոխություններ",
            "the_most_active_clients"=>"Ակտիվ քարտապաններ"
        )
    ),
    "settings"=> array(
        "title"=>"Կայք",
        "icon"=>"wrench",
        "href"=>"settings.php"       
    )
);

foreach($sidebarArr as $key => $parent){
    if(isset($parent["submenu"])){
        foreach($parent["submenu"] as $child => $val){
            $sidebarParent[$child] = $key;
        }
    }
    else $sidebarParent[$key] = $key;
}

$sidebarParent["dashboard"] = "dashboard";

if(!isset($_SESSION['user_id']) || $_SESSION['user_id']==''){
    header('Location: login.php');
    exit();
}
else{
    $permissions=mysql_fetch_array(mysql_query("SELECT * FROM `users` WHERE `id`='".$_SESSION['user_id']."'")) or die(mysql_error());  
    if(isset($permissions[$sidebarParent[$sidebar]]) && $permissions[$sidebarParent[$sidebar]]=="" && $sidebar!="unlock"){
        if(!$sidebarParent[$sidebar] == 'workers'){
            header('Location: 404.html');
            exit();
        }else{
            $perms = explode(",",$permissions[$sidebarParent[$sidebar]]);
            foreach($perms as $perm) $access[$perm]=true;
        }
    }
    else{
        $perms = explode(",",$permissions[$sidebarParent[$sidebar]]);
        foreach($perms as $perm) $access[$perm]=true;
    }
}

function checkDeleted(){
    if(isset($_SESSION['deleted']) && $_SESSION['deleted']=== false) return "`deleted`=0";
    else return "1=1";
}


// those who have made more than 50 purchases from one store within a month
$clients = array();
$fiftyShops=mysql_query("SELECT
    `clients`.*,
    `shops`.`name`,
    `shops`.`blocking`,
    `shops`.`block_limit`,
    (
        SELECT
            COUNT(`checks`.`shop_id`)
        FROM
            `checks`
        WHERE
            `checks`.`client_id` = `clients`.`id` AND `checks`.`shop_id` = `shops`.`id`
    ) AS ct
FROM
    `clients`
LEFT JOIN `checks` ON `clients`.`id` = `checks`.`client_id`
LEFT JOIN `shops` ON `checks`.`shop_id` = `shops`.`id`
WHERE TIMESTAMPDIFF(SECOND, TIMESTAMP(checks.`create_date`), NOW()) < 2592000
GROUP BY shops.`name`, `first_name`");



while($fiftyShop=mysql_fetch_array($fiftyShops)){     
    if($fiftyShop['blocking'] == 1 && $fiftyShop['ct'] >= $fiftyShop['block_limit']){
        if(!in_array($fiftyShop['id'],$clients)){
            array_push($clients, $fiftyShop['id']);
        }        
    }
}

// if not exist in `deactive_cards`, insert
if(count($clients) != 0 ){
    foreach($clients as $client){ 
        $deactive_client=mysql_query("SELECT * FROM `deactive_cards` WHERE `client_id`='".$client."'") or die(mysql_error());
        if(!$deactive = mysql_fetch_array($deactive_client)){       
            mysql_query("INSERT INTO `deactive_cards` (`client_id`) VALUES ('".$client."')");
        }  
    }
}

// user last access time
if(isset($_SESSION['user_id'])){
    $result = mysql_query("SELECT * FROM `users` WHERE `id` = '" .$_SESSION['user_id']."'");    
    mysql_query("UPDATE `users` SET `last_activity_date`= CURRENT_TIMESTAMP WHERE `id` = " . $_SESSION['user_id']);
    $_OPER = mysql_fetch_assoc($result);    
    $activePage = array_shift(explode('.', end(explode('/',$_SERVER['PHP_SELF']))));   
}

// notifications
// limit past cards
$newType= mysql_fetch_assoc(mysql_query("SELECT COUNT(*) as `count`, `id` FROM `change_type` WHERE `create_date` > '".$_OPER['last_activity_date']."'"));

if($newType['count'] == 0)
    $newType['count'] = '';

// blocking cards
$newblocking= mysql_fetch_assoc(mysql_query("SELECT COUNT(*) as `count` FROM `deactive_cards` WHERE `create_date` > '".$_OPER['last_activity_date']."'"));
if($newblocking['count'] == 0)
    $newblocking['count'] = '';

// all notifications
$newNot = (int)$newType['count'] + (int)$newblocking['count'];
if($newNot == 0)
    $newNot = '';


$birth = mysql_query("SELECT `id`
                                                   FROM `clients`
                                                   WHERE  DATE_FORMAT(STR_TO_DATE(`birthday`, '%d.%m.%Y'), '%m-%d') = DATE_FORMAT(NOW(), '%m-%d')");
$newbirthdays = mysql_num_rows($birth);
if($newbirthdays == 0)
    $newbirthdays = '';


$shop_admin = false;
if($_OPER['shop_id'] != 0){
    $shop_admin = true;
    $shopLogo= mysql_fetch_assoc(mysql_query("SELECT `logo` FROM `shops` WHERE `id` = '".$_OPER['shop_id']."'")); 
} 


function getServices($client_id){
	$serviceArr = [];
	$clientServices = mysql_query("SELECT count(S.services_group_id) as group_count , S.services_group_id FROM clients_services A LEFT JOIN services S ON A.service_id = S.id LEFT JOIN services_group SG ON S.services_group_id = SG.id WHERE A.client_id = {$client_id} AND A.deleted = 0 GROUP BY S.services_group_id");
	if (mysql_num_rows($clientServices)){
		$existArr = [];
		while ($clientService = mysql_fetch_assoc($clientServices)){
			$rule= mysql_query("SELECT * FROM services_rules WHERE group_id = {$clientService['services_group_id']}");
			while ($rules = mysql_fetch_assoc($rule)){
				$existArr[$rules['group_id']][] = $rules['rule_group_id'];
			}
		}
		$availableArr = [];
		$i = 0;
		foreach($existArr as $key => $value) {
			if($i === 0) {
				$availableArr = $value;
			} else {
				$availableArr = array_intersect($availableArr, $value);
			}
			$i++;
		}
		$groupStr = join(',',$availableArr);
		$services = mysql_query("SELECT id,title FROM services WHERE deleted = 0 AND services_group_id in ({$groupStr})");
		while ($service = mysql_fetch_assoc($services)){
			$serviceArr[] = $service;
		}
	} else{
		$services = mysql_query("SELECT id,title FROM services WHERE deleted = 0");
		while ($service = mysql_fetch_assoc($services)){
			$serviceArr[] = $service;
		}
	}
	return $serviceArr;
}
?>