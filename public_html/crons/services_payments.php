<?php
require_once __DIR__.'/../config_db.php';


/**
 * @param $pdo
 */
function payServices($pdo)
{
	try {
		$now = date('Y-m-d H:i:s');
		$date = date('Y-m-d');
		$day = date('d');
		
		$stmt = $pdo->prepare('
       SELECT A.*, C.shop_id, B.price
FROM clients_services A
         LEFT JOIN services B ON A.service_id = B.id
       	 LEFT JOIN services_group C ON B.services_group_id = C.id
WHERE (IF('.$date.' = LAST_DAY(now()), A.pay_day > '.$day.' , A.pay_day = '.$day.'))
  AND A.deactivated = 0
  AND A.deleted = 0
  AND (A.expire_date = "0000-00-00" OR A.expire_date >= "'.$now.'")');
		$stmt->execute();
		$clientListArr = $stmt->fetchAll(PDO::FETCH_ASSOC);
		$pdo->beginTransaction();
		
		foreach ($clientListArr as $clientList):
			$discount =$clientList['price']*(1-$clientList['discount']/100);
			$stmt = $pdo->prepare('INSERT INTO checks (client_id, shop_id, price, discount, total_price, count, service_id) VALUES (:client_id, :shop_id, :price, :discount, :total_price, 1, :service_id)');
			$stmt->bindParam('client_id', $clientList['client_id'], PDO::PARAM_INT);
			$stmt->bindParam('shop_id', $clientList['shop_id'], PDO::PARAM_INT);
			$stmt->bindParam('price', $clientList['price'], PDO::PARAM_INT);
			$stmt->bindParam('discount', $clientList['discount'], PDO::PARAM_INT);
			$stmt->bindParam('total_price',$discount, PDO::PARAM_INT);
			$stmt->bindParam('service_id',$clientList['service_id'], PDO::PARAM_INT);
			$stmt->execute();
		endforeach;
		$pdo->commit();
	} catch (PDOException $e) {
		$pdo->rollBack();
		throw new PDOException($e->getMessage());
	}
	
	
}



try {
	echo 'start ' . date('Y-m-d H:i:s') . "\n";
	payServices($pdo);
	echo 'end ' . date('Y-m-d H:i:s') . "\n";
} catch (Exception $e) {
	echo $e->getMessage() . date('Y-m-d H:i:s') . "\n";
}