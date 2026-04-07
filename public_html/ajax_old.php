<?php
require __DIR__ . '/params.php';
 // ini_set('display_errors', 1);
$link = mysql_connect(DB_HOST.':'.DB_PORT, DB_USER, DB_PASS);
mysql_set_charset('utf8',$link);
mysql_select_db(DB_DSN, $link);
$pdo = new PDO('mysql:host=' . DB_HOST . ';port=' .DB_PORT . ';dbname=' . DB_DSN, DB_USER, DB_PASS);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

session_start();

$logs = array(
    "shops"=>"խանութ",
    "clients"=>"աշխատող",
    "client_history"=>"աշխատողի աշխատանքի պատմություն",
    "card_history"=>"քարտի պատմություն",
    "card_type"=>"քարտի տեսակ",  
    "cards"=>"քարտեր",
    "users"=>"օգտատեր",
    "checks"=>"նոր գնում",
    "change_type"=>"քարտի կարգավիճակ",    
    "services"=>"Ծառայություններ",
    "clients_services"=>"Կցել Ծառայություններ",
    "services_group"=>"Ծառայությունների խմբեր",
    "services_rules"=>"Ծառայությունների արգելքներ",
);

function getCardType($price){	
	$result = mysql_fetch_assoc(mysql_query('SELECT MAX(`limitation`) as `limit` FROM `card_type` WHERE `limitation`<= '.$price.' AND `deleted`= 0'));	
	$type =mysql_fetch_assoc(mysql_query('SELECT `id` FROM `card_type` WHERE `limitation` ='.$result['limit'].' AND `deleted`= 0'));   
    return $type['id'];
}

function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function sendMail($header,$content,$toMail,$toPerson){
	$settings = mysql_fetch_array(mysql_query("SELECT * FROM `settings`"));
	require 'PHPMailer/PHPMailerAutoload.php';
	$mail = new PHPMailer;
	$mail->isSMTP();
	$mail->SMTPDebug = 0;
	$mail->CharSet = 'UTF-8';
	$mail->Host = $settings['host'];
	$mail->SMTPSecure = 'tls';
	$mail->SMTPAuth = true;
	$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for Gmail
	$mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
	);
	$mail->Username = $settings['username'];
	$mail->Password = $settings['pass'];
	$mail->Port = $settings['port'];
	$mail->setFrom($settings['from_email'], $settings['from_name']);
	$mail->addAddress($toMail,$toPerson);
	$mail->Subject = $header;
	$mail->IsHTML(true);
	$mail->msgHTML($content);
	//send the message, check for errors
	return $mail->send();
}

if(isset($_POST['username']) && isset($_POST['password'])){

	$stmt = $pdo->prepare('SELECT `id` FROM `users` WHERE `username`= :name AND `password`= :pass AND `deleted`=0'); 
    $stmt->execute(array('name' => $_POST['username'], 'pass' => md5($_POST['password'])));

    $result = $stmt->setFetchMode(PDO::FETCH_ASSOC); 
    $result = $stmt->fetchAll();
    
    if(count($result)==1 )
    {
        $_SESSION['deleted'] = false;
    	$_SESSION['user_id']=$result[0]['id'];
        header('Location: index.php');
    }
    else{
    	$_SESSION['login_error']++;
        header('Location: login.php');
    }
}
else if(isset($_GET['logout'])){
    unset($_SESSION['user_id']);
    header('Location: login.php');
}
else if(isset($_POST['action'])){
	if($_POST['action']=='add'){
		//add row into mysql table
		$data=json_decode($_POST['data'], true);
		//change uploaded file name

		if(isset($data['photo']) && $data['photo']!='' && $_POST['table']!='slider'){			
			$format=explode(".",$data['photo']);
			$last_id=mysql_result(mysql_query("SELECT MAX(`id`) FROM `".$_POST['table']."`"),0);
			$new_name=$last_id+1 ."_300x300.".$format[count($format)-1];			
			rename("images/upload/".$_POST['table']."/".$data['photo'], "images/upload/".$_POST['table']."/".$new_name);
			$data['photo']=$new_name;
		}	

		if(isset($data['logo']) && $data['logo']!='' && $_POST['table']!='slider'){			
			$format=explode(".",$data['logo']);
			$last_id=mysql_result(mysql_query("SELECT MAX(`id`) FROM `".$_POST['table']."`"),0);
			$new_name=$last_id+1 ."_300x300.".$format[count($format)-1];			
			rename("images/upload/".$_POST['table']."/".$data['logo'], "images/upload/".$_POST['table']."/".$new_name);
			$data['logo']=$new_name;
		}
		// if(isset($data['cv']) && $data['cv']!='' && $_POST['table']!='news'){	
				
		// 	$format=explode(".",$data['cv']);
		// 	$last_id=mysql_result(mysql_query("SELECT MAX(`id`) FROM `".$_POST['table']."`"),0);
		// 	$new_name=$last_id+1."_cv.".$format[count($format)-1];			
		// 	rename("images/upload/cv/".$data['cv'], "images/upload/cv/".$new_name);
		// 	$data['cv']=$new_name;
		// }	
		
		
		
		if(isset($data['password'])){
			if($data['password']!='') $data['password'] = md5($data['password']);
			else unset($data['password']);
		}
		if($_POST['table']=='clients'){
			if (!empty($data['passport'])){
				$checkClient = mysql_result(mysql_query("SELECT COUNT(`id`) FROM `clients` WHERE deleted = 0 AND `passport`='".$data['passport']."'"), 0);
				if($checkClient>0) exit("Նմանատիպ անձնագրի սերիայով աշխատող գոյություն ունի: Ստուգել կարգավիճակը");
			}
			if (!empty($data['email'])) {
			
			$check = mysql_result(mysql_query("SELECT COUNT(`id`) FROM `clients` WHERE deleted = 0 AND `email`='".$data['email']."'"), 0);
			if($check>0) exit("Նմանատիպ էլփոստով աշխատող գոյություն ունի: Գրանցումը չեղարկված է");
			}
			mysql_query("UPDATE `cards` SET `busy`=1 WHERE `id`='".$data['card_id']."'") or die(mysql_error("err1"));
			$key = generateRandomString();
			$data['activation_key']=$key;
//			$clientEmail = mysql_result(mysql_query("SELECT CONCAT(`first_name`, ' ', `last_name`) as `name` FROM `clients` WHERE `email`='".$data['email']."'"), 0);
//			$content = "<html><body><table><tbody><tr style='width:1vw;'><td style='background:url(http://clubyerevanmall.am/) no-repeat;width:1vw;width:100%;padding: 116px 362px;display:block' height='50px'><h4 style='width:31%'> Հարգելի ".$clientEmail."</h4></td>
//				<td></tr></tbody></table></body></html>";

			// Անձնական էջը ակտիվացնելու համար խնդրում ենք
			// 	այցելել  <a href='http://galaxy.smartproductionllc.com/client/activate.php?key=".$key."'>հետևյալ հղմամբ</a> :</h4><h4 style='width:31%'>Please follow the <a href='hhttp://galaxy.smartproductionllc.com/client/activate.php?key=".$key."'>link</a> in order to activate your account.</h4></td>
			// 	<td></tr></tbody></table></body></html>";
//			$mail = sendMail("Registration completed successfully. Գրանցումը հաջողությամբ ավարտված է:",$content,$data['email'],$data['first_name'].' '.$data['last_name']);
		}
		if ($_POST['table']==='services_rules' && $data['group_id'] === $data['rule_group_id']) {
		        exit('Նշված խմբերը չեն կարող նույնը լինել։');
		}
		//mysql generation
		
		$mysql_generator="INSERT INTO `".$_POST['table']."` (";		
		$first=true;
		$keys = '';
		$values = '';
		foreach ($data as $key => $value) {
			$value  = mysql_real_escape_string($value);
			if($first){
				$keys="`".$key."`";
				$values.="'".$value."'";
				$first=false;
			}
			else{
				$keys.=", `".$key."`";
				$values.=", '".$value."'";
			}
		}		
		$mysql_generator.="$keys) VALUES($values)";
		mysql_query($mysql_generator) or die(mysql_error());

		$lastInsId = mysql_insert_id();

// araks function
//		if($_POST['table']=='checks'){
//			$price = mysql_fetch_assoc(mysql_query("SELECT SUM(ch.`total_price`) as `total_price`, c.`type_id` as `type_id` FROM `checks` ch JOIN `clients` c ON c.`id` = '".$data['client_id']."' WHERE `client_id`='".$data['client_id']."'"),0);
//
//			$type = getCardType($price['total_price']);
//			if( $type != $price['type_id']){
//				mysql_query("INSERT INTO `change_type` (`client_id`,`card_type_id`,`new_type_id`) VALUES('".$data['client_id']."','".$price['type_id']."','".$type."')");
//			}
//		}

		mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Ավելացվել է ".$logs[$_POST['table']]." (#".mysql_insert_id().")','".$_POST['table']."')");

		if($_POST['table']=='clients'){
			//add card history
			mysql_query("INSERT INTO `card_history` (`card_id`,`type_id`,`client_id`, `comment`) VALUES('".$data['card_id']."','".$data['type_id']."','".$lastInsId."', 'նոր գրանցում')");	
			mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Ավելացվել է ".$logs['card_history']."(#".mysql_insert_id().")','card_history')");			

			// add client history
			$workinfo=json_decode($_POST['workinfo'], true);			
			mysql_query("INSERT INTO `client_history` (`client_id`,`shop_id`,`position`, `start_date`, `end_date`) VALUES('".$lastInsId."','".$workinfo['shop_id']."','".$workinfo['position']."', '".$workinfo['start_date']."','".$workinfo['end_date']."')");	
			mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Ավելացվել է ".$logs['client_history']."(#".mysql_insert_id().")','client_history')");			
			die(json_encode($lastInsId));
		}
		exit('true');
	}
	else if($_POST['action']=='get_edit'){	
		// get row content from mysql
		$rows=mysql_query("SELECT * FROM `".$_POST['table']."` WHERE `id`='".$_POST['id']."'") or die(mysql_error());
		$row=mysql_fetch_array($rows);
		if(isset($row['password'])) $row['password']='';

		$data = json_encode($row);
		exit($data);
	}
	else if($_POST['action']=='getDiscount'){	
		$percents=mysql_query("SELECT `percent` FROM `".$_POST['table']."` WHERE `id`='".$_POST['id']."'") or die(mysql_error());
		$percent=mysql_fetch_array($percents);
		$discount = json_decode($percent['percent'], 1);
				
		$result = $discount[$_POST['percent']];
		// var_dump($result);
		// kam $discount->$_POST['percent'];
		exit($result);
	}
	else if($_POST['action']=='getDiscountService'){
		$shop = mysql_fetch_array(mysql_query("SELECT sg.shop_id FROM services s LEFT JOIN services_group sg ON s.services_group_id = sg.id WHERE s.`id`='".$_POST['id']."'"));
		$percents=mysql_query("SELECT `percent` FROM `".$_POST['table']."` WHERE `id`='".$shop['shop_id']."'") or die(mysql_error());
		$percent=mysql_fetch_array($percents);
		$discount = json_decode($percent['percent'], 1);
		
		$result = $discount[$_POST['percent']];

		exit($result);
	}
	if(isset($_POST['table']) && $_POST['table'] ==='sendActivationMail'){
		$data = mysql_fetch_array(mysql_query("SELECT *, CONCAT(`first_name`, ' ', `last_name`) as `name` FROM `clients` WHERE `id`='".$_POST['id']."'"));
		$key=$data['activation_key'];

		$pass = rand(1000000000000000, 10000000000000000);
		mysql_query("UPDATE `clients` SET `password`='".md5($pass)."' WHERE `id`='".$_POST['id']."'") or die(mysql_error());		
		
		$content = "<html><body><table><tbody><tr style='width:1vw;'><td style='background:url(http://galaxy.smartproductionllc.com/admin/images/galaxybig.jpg) no-repeat;width:1vw;width:100%;padding: 6px 0px 80px 213px;display:block; background-size: 16%;' height='50px'><h4 style='width:31%'> Հարգելի ".$data['name']." ձեր քարտն ակտիվացված է </h4></td>
				<td></tr></tbody></table></body></html>";			
//		$mail = sendMail("Registration completed successfully. Գրանցումը հաջողությամբ ավարտված է:",$content,$data['email'],$data['first_name'].' '.$data['last_name']);

		// $content = "<html><body><table><tbody><tr style='width:1vw;'><td style='background:url(http://galaxy.smartproductionllc.com/admin/images/galaxybig.jpg) no-repeat;width:1vw;width:100%;padding: 6px 0px 80px 213px;display:block; background-size: 16%;' height='50px'><h4 style='width:31%'>Անձնական էջը ակտիվացնելու համար խնդրում ենք
		// 	այցելել  <a href='http://galaxy.smartproductionllc.com/client/activate.php?key=".$key."'>հետևյալ հղմամբ</a> :</h4><h4 style='width:31%'>Please follow the <a href='http://galaxy.smartproductionllc.com/client/activate.php?key=".$key."'>link</a> in order to activate your account.</h4></td>
		// 	<td></tr></tbody></table></body></html>";
		// $mail = sendMail("Registration completed successfully. Գրանցումը հաջողությամբ ավարտված է:",$content,$data['email'],$data['first_name'].' '.$data['last_name']);
		mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Ուղարկվել է ակտիվացման նամակ (#".$_POST['id'].")','clients')");
		exit('true');
	}
	if(isset($_POST['table']) && $_POST['table'] === 'sendDeactivationMail'){

		// Araks jan Martin@` aysinqn ES :D , posxela `status` = 1 esqan ban :)

		mysql_query("UPDATE `clients` SET `password`='' , `status` = 1 WHERE `id`='".$_POST['id']."'");
		mysql_query("DELETE FROM deactive_cards WHERE `client_id`='".$_POST['id']."'");
		$data = mysql_fetch_array(mysql_query("SELECT * FROM `clients` WHERE `id`='".$_POST['id']."'"));
		$key=$data['activation_key'];
		$content = "<html><body> <h1>Ձեր անձնական էջը ապաակտիվացվել է</h1> </br> <h1>Your account is deactivated</h1></body></html>";
//		$mail = sendMail("Deactivation․ Ապաակտիվացում։",$content,$data['email'],$data['first_name'].' '.$data['last_name']);
		mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Հաճախորդ է ապաակտիվացվել (#".$_POST['id'].")','clients')");
		exit('true');
	}
	if($_POST['action']=='edit'){
		//edit row into mysql table
		$data=json_decode($_POST['data'], true);		

		//change uploaded file name
		if(isset($data['photo']) && $data['photo']!='' && $data['photo'] != "14335_300x300.png" && $_POST['table']!='news'){	
				
			$format=explode(".",$data['photo']);
			$new_name=$_POST['id'] ."_300x300.".$format[count($format)-1];			
			rename("images/upload/".$_POST['table']."/".$data['photo'], "images/upload/".$_POST['table']."/".$new_name);
			$data['photo']=$new_name;
		}
		if(isset($data['logo']) && $data['logo']!=''){	
				
			$format=explode(".",$data['logo']);
			$new_name=$_POST['id'] ."_300x300.".$format[count($format)-1];			
			rename("images/upload/".$_POST['table']."/".$data['logo'], "images/upload/".$_POST['table']."/".$new_name);
			$data['logo']=$new_name;
		}
		if(isset($data['cv']) && $data['cv']!='' && $_POST['table']!='news'){	
				
			$format=explode(".",$data['cv']);
			$new_name=$_POST['id'] ."_cv.".$format[count($format)-1];			
			rename("images/upload/cv/".$data['cv'], "images/upload/cv/".$new_name);
			$data['cv']=$new_name;
		}

		if(isset($data['password'])){
			if($data['password']!='') $data['password'] = md5($data['password']);
			else unset($data['password']);
		}
		

		// if($_POST['table']=='clients'){
		// 	mysql_query("UPDATE `cards` SET `busy`=1 WHERE `id`='".$data['card_id']."'") or die(mysql_error("err1"));
		// }

		//mysql generation
		$mysql_generator="UPDATE `".$_POST['table']."` SET ";		
		$first=true;
		foreach ($data as $key => $value) {
			$value  = mysql_real_escape_string($value);
			if($first){
				$mysql_generator.="`$key`='$value'";
				$first=false;
			}
			else{
				$mysql_generator.=", `$key`='$value'";
			}
		}
		$mysql_generator.=" WHERE `id`='".$_POST['id']."'";

		mysql_query($mysql_generator) or die(mysql_error());

		//logs
		mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Փոփոխվել է ".$logs[$_POST['table']]." (#".$_POST['id'].")','".$_POST['table']."')");
		
		if(isset($data['given']) && $data['given'] == 1){
			$clientId = mysql_fetch_array(mysql_query("SELECT `client_id`, `new_type_id` FROM `change_type` WHERE `id`='".$_POST['id']."'"));
			mysql_query("UPDATE `cards` SET `busy`=1 WHERE `id`='".$data['new_card_id']."'") or die(mysql_error("err1"));
			mysql_query("UPDATE `clients` SET `card_id`='".$data['new_card_id']."', `type_id` = '".$data['new_type_id']."'   WHERE `id`='".$clientId['client_id']."'") or die("err1");			
			mysql_query("INSERT INTO `card_history` (`card_id`,`type_id`,`client_id`, `comment`) VALUES('".$data['new_card_id']."','".$data['new_type_id']."','".$clientId['client_id']."', 'սահմանաչափի անցում')");
			mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Փոփոխվել է հաճախորդի քարտը (#".$clientId['client_id'].")','clients')");


		}
		// araks add
		$workinfo=json_decode($_POST['workinfo'], true);
		if(count($workinfo)!=0){			
			mysql_query("INSERT INTO `client_history` (`client_id`,`shop_id`,`position`, `start_date`, `end_date`) VALUES('".$_POST['id']."','".$workinfo['shop_id']."','".$workinfo['position']."', '".$workinfo['start_date']."','".$workinfo['end_date']."')");	
			mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Ավելացվել է ".$logs['client_history']."(#".mysql_insert_id().")','client_history')");			
		}

		if($_POST['table'] == 'clients'){exit($_POST['id']);}
		
		exit('true');
	}
	else if($_POST['action']=='del'){
		//delete or recover row from mysql table
		$mysql_generator="UPDATE `".$_POST['table']."` SET `deleted`='1'-`deleted` WHERE `id`='".$_POST['id']."' ";		
		mysql_query($mysql_generator) or die('add error');
		//logs
		mysql_query("INSERT INTO `logs` (`user_id`,`action`,`section`) VALUES('".$_SESSION['user_id']."','Ջնջվել է ".$logs[$_POST['table']]." (#".$_POST['id'].")','".$_POST['table']."')");
		exit('true');
	}
	else if($_POST['action']=='toggleDeleted'){	
		$_SESSION['deleted']=!$_SESSION['deleted'];
		exit('true');
	}
	else if($_POST['action']=='changeCard'){	
		$data=json_decode($_POST['data'], true);
		$checkInfo = mysql_fetch_array(mysql_query("SELECT * FROM `clients` WHERE `id`='".$_POST['id']."'"));
		if($checkInfo['card_id'] !== $data['card_id']){
			mysql_query("UPDATE `cards` SET `busy`=0 WHERE `id`=".$checkInfo['card_id']) or die("err1");
		}
		if ($checkInfo['card_id'] !== $data['card_id'] || $checkInfo['type_id'] !== $data['type_id']){
			mysql_query("UPDATE `clients` SET `card_id`=".$data['card_id'].", `type_id` = ".$data['type_id']."  WHERE `id`=".$_POST['id']) or die("err1");
			mysql_query("INSERT INTO `card_history` (`card_id`,`type_id`,`client_id`, `comment`) VALUES('".$data['card_id']."','".$data['type_id']."','".$_POST['id']."', '".$data['comment']."' )");
			mysql_query("UPDATE `cards` SET `busy`=1 WHERE `id`=".$data['card_id']) or die("err1");
		}

		exit('true');
	}
	
}
else exit('false');
?>