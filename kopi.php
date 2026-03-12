<?php

	function yeniMailAl(){
		$ch = curl_init();
		curl_setopt($ch,CURLOPT_URL,"https://api.kopeechka.store/mailbox-get-email?api=2.0&site=wattpad.com&sender=wattpad&regex=&mail_type=yandex.ru&token=f5021e63408595c9fea8b0b611dfc18c");
		curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
		$output=curl_exec($ch);
		curl_close($ch);
		return $output;
	}
	
	
	function icerikAl($id){
		$ch = curl_init();
		curl_setopt($ch,CURLOPT_URL,"https://api.kopeechka.store/mailbox-get-message?full=1&id=".$id."&token=f5021e63408595c9fea8b0b611dfc18c");
		curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
		$output=curl_exec($ch);
		curl_close($ch);
		return $output;
	}
	
	
	if($_GET['tip']=='yeni_mail_al'){
		$kopi = json_decode(yeniMailAl(),1);
		$mail = $kopi['mail'];
		$id = $kopi['id'];
		echo $mail."|".$id;
	}
	
	
	if($_GET['tip']=='yeni_icerik_al'){
		$icerik = icerikAl($_GET['id']);
	}
	
	
