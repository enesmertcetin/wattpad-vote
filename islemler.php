<?php
require 'ayarlar.php';
require 'fonksiyonlar.php';

adminLogin();

if($_GET['act']) {
  switch($_GET['act']) {
    case 'hesapOlusturma':
      echo wattpad('hesapOlusturma');
    break;
    case 'takipEtmeKontrol':
      if(isset($_GET['friendUserName']) && ctype_alnum($_GET['friendUserName'])) {
        // db bağlantısı aç
        $db = db_connect();
        // kayıt kontrol
        $toplamHesap = $db->query('SELECT COUNT(id) as toplamHesap FROM accounts WHERE userName NOT IN (SELECT userName FROM following WHERE friendUserName = "'.$_GET['friendUserName'].'")')->fetch(PDO::FETCH_ASSOC);
        if($toplamHesap) {
          $response['status'] = 'success';
          $response['toplamHesap'] = $toplamHesap['toplamHesap'];
        } else {
          $response['status'] = 'error';
        }
        echo json_encode($response);
      }
    break;
    case 'takipEtme':
      if(isset($_GET['friendUserName']) && ctype_alnum($_GET['friendUserName'])) {
        // db bağlantısı aç
        $db = db_connect();
        // kayıt kontrol
        $hesap = $db->query('SELECT * FROM accounts WHERE userName NOT IN (SELECT userName FROM following WHERE friendUserName = "'.$_GET['friendUserName'].'")')->fetch(PDO::FETCH_ASSOC);
        if($hesap) {
          $hesap['friendUserName'] = $_GET['friendUserName'];
          $response = wattpad('takipEtme', $hesap);
        } else {
          $response['status'] = 'end';
        }
        echo json_encode($response);
        //print_r($sorgu->fetchAll());
      }
    break;
    case 'oyVermeKontrol':
      if(isset($_GET['oyVerilecekId']) && ctype_digit($_GET['oyVerilecekId'])) {
        // db bağlantısı aç
        $db = db_connect();
        // kayıt kontrol
        $toplamHesap = $db->query('SELECT COUNT(id) as toplamHesap FROM accounts WHERE userName NOT IN (SELECT userName FROM votes WHERE partid = "'.$_GET['oyVerilecekId'].'")')->fetch(PDO::FETCH_ASSOC);
        if($toplamHesap) {
          $response['status'] = 'success';
          $response['toplamHesap'] = $toplamHesap['toplamHesap'];
        } else {
          $response['status'] = 'error';
        }
        echo json_encode($response);
      }
    break;
    case 'oyVerme':
      if(isset($_GET['oyVerilecekId']) && ctype_digit($_GET['oyVerilecekId'])) {
        // db bağlantısı aç
        $db = db_connect();
        // kayıt kontrol
        $hesap = $db->query('SELECT * FROM accounts WHERE userName NOT IN (SELECT userName FROM votes WHERE partid = "'.$_GET['oyVerilecekId'].'")')->fetch(PDO::FETCH_ASSOC);
        if($hesap) {
          $hesap['oyVerilecekId'] = $_GET['oyVerilecekId'];
          $response = wattpad('oyVerme', $hesap);
        } else {
          $response['status'] = 'end';

		  
        }
        echo json_encode($response);
      }
    break;
  }
}
?>