<?php
set_time_limit(0);
date_default_timezone_set('Europe/Istanbul');

// function to parse the http auth header
function http_digest_parse($txt) {
  // protect against missing data
  $needed_parts = array('nonce'=>1, 'nc'=>1, 'cnonce'=>1, 'qop'=>1, 'username'=>1, 'uri'=>1, 'response'=>1);
  $data = array();
  $keys = implode('|', array_keys($needed_parts));

  preg_match_all('@(' . $keys . ')=(?:([\'"])([^\2]+?)\2|([^\s,]+))@', $txt, $matches, PREG_SET_ORDER);

  foreach ($matches as $m) {
    $data[$m[1]] = $m[3] ? $m[3] : $m[4];
    unset($needed_parts[$m[1]]);
  }

  return $needed_parts ? false : $data;
}

function adminLogin() {
  $realm = 'Restricted aread';

  $users = ADMINS;

  if (empty($_SERVER['PHP_AUTH_DIGEST'])) {
    header('HTTP/1.1 401 Unauthorized');
    header('WWW-Authenticate: Digest realm="'.$realm.'",qop="auth",nonce="'.uniqid().'",opaque="'.md5($realm).'"');
    die('Text to send if user hits Cancel button');
  }

  // analyze the PHP_AUTH_DIGEST variable
  if (!($data = http_digest_parse($_SERVER['PHP_AUTH_DIGEST'])) || !isset($users[$data['username']])) {
    header('WWW-Authenticate: Digest realm="'.$realm.'",qop="auth",nonce="'.uniqid().'",opaque="'.md5($realm).'"');
    die('Wrong Credentials!1');

  }
  // generate the valid response
  $A1 = md5($data['username'] . ':' . $realm . ':' . $users[$data['username']]);
  $A2 = md5($_SERVER['REQUEST_METHOD'].':'.$data['uri']);
  $valid_response = md5($A1.':'.$data['nonce'].':'.$data['nc'].':'.$data['cnonce'].':'.$data['qop'].':'.$A2);

  if ($data['response'] != $valid_response) {
    header('WWW-Authenticate: Digest realm="'.$realm.'",qop="auth",nonce="'.uniqid().'",opaque="'.md5($realm).'"');
    die('Wrong Credentials!2');
  }
}

function db_connect() {
	try {
		$db = new PDO('mysql:host=localhost;dbname='.DB['name'].';charset=utf8', DB['userName'], DB['password']);
		$db->query('SET CHARACTER SET utf8');
		return $db;
	} catch(PDOException $e) {
		exit($e->getMessage());
	}
}

function get_unix_time() {
	$date = new DateTime(null, new DateTimeZone('Europe/Istanbul'));
	return $date->getTimestamp() + $date->getOffset();
}

function slugify($text, $divider = '-') {
  // replace non letter or digits by divider
  $text = preg_replace('~[^\pL\d]+~u', $divider, $text);
  // transliterate
  $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
  // remove unwanted characters
  $text = preg_replace('~[^-\w]+~', '', $text);
  // trim
  $text = trim($text, $divider);
  // remove duplicate divider
  $text = preg_replace('~-+~', $divider, $text);
  // lowercase
  $text = strtolower($text);
  if (empty($text)) {
    return 'n-a';
  }
  return $text;
}

function checkNumber($i) {
	if($i < 10) { $i = '0'.$i; }
	return $i;
}

function createPassword() {
	$kucuk = 'abcdefghijklmnoprstuvyzxqw';
	$buyuk = 'ABCDEFGHJKLMNOPRSTUVYZXQW';
	$rakam = '0123456789';
  $parola = '_';
  $parola.= substr(str_shuffle($kucuk), 0, 3);
  $parola.= substr(str_shuffle($buyuk), 0, 3);
  $parola.= substr(str_shuffle($rakam), 0, 3);
  return str_shuffle($parola);
}

function rString($length = 10) {
  $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
  $charactersLength = strlen($characters);
  $randomString = '';
  for ($i = 0; $i < $length; $i++) {
    $randomString .= $characters[rand(0, $charactersLength - 1)];
  }
  return $randomString;
}

function rNumber($length = 10) {
  $characters = '0123456789';
  $charactersLength = strlen($characters);
  $randomString = '';
  for ($i = 0; $i < $length; $i++) {
    $randomString .= $characters[rand(0, $charactersLength - 1)];
  }
  return $randomString;
}

function eMail($act, $ePosta = false, $limit = 0) {
	// https://api.internal.temp-mail.io/api/v3/domains
  switch($act) {
    case 'new':
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, 'https://api.internal.temp-mail.io/api/v3/email/new');
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, '{"min_name_length":10,"max_name_length":10}');
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'content-type: application/json;charset=UTF-8'
      ));
      $result = json_decode(curl_exec($ch), 1);
      curl_close($ch);
      $regex = preg_match('/coooooool.com|coffeetimer24.com|paperpapyrus.com|drowblock.com|klovenode.com|superblohey.com|happy2023year.com|greencafe24.com|ishcatfish.com|waterisgone.com|klovenode.com"/', $result['email']);
      if($regex) {
       // console.log('eMail() => Engellenmiş e-posta uzantısı!');
        return eMail($act);
      } else {
        return $result['email'];
      }
    break;
    case 'messages':
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, 'https://api.internal.temp-mail.io/api/v3/email/'.$ePosta.'/messages');
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
      $result = json_decode(curl_exec($ch), 1);
      curl_close($ch);
      if(isset($result[0]['body_html'])) {
        foreach($result as $message) {
          preg_match('/code%3D(.*?)&/', $message['body_html'], $kontrol);
          if($kontrol) {
            $onayKodu = $kontrol[1];
          } else {
            $onayKodu = false;
          }
        }
        return $onayKodu;
      } else {
        $limit++;
        if($limit == 10) {
          return false;
        } else {
          sleep(3);
          return eMail('messages', $ePosta, $limit);
        }
      }
    break;
  }
}

function wattpad($act, $account = false) {
  switch($act) {
    // HESAP OLUŞTURMA
    case 'hesapOlusturma':
      $eMail = eMail('new');
      if($eMail !== false) {
        $account['eMail'] = $eMail;
        require 'fullNames.php';
        $account['firstName'] = $females[rand(0, 283)];
        $account['lastName'] = $surnames[rand(0, 1561)];
        $account['userName'] = substr(slugify($account['firstName'].rNumber(6)), 0, 19); // 6 ve 20 karakter uzunluğunda olabilir!
        $account['password'] = createPassword();
        $account['birthdayArray'] = [
          'day' => checkNumber(rand(1, 28)),
          'month' => checkNumber(rand(1, 12)),
          'year' => rand(1980, 1995)
        ];
        $account['birthday'] = $account['birthdayArray']['day'].'.'.$account['birthdayArray']['month'].'.'.$account['birthdayArray']['year'];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://www.wattpad.com/signup?nextUrl=/home');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        // PROKSİ
        curl_setopt($ch, CURLOPT_PROXY, 'http://'.PROXY['host'].':'.PROXY['port']);
        curl_setopt($ch, CURLOPT_PROXYUSERPWD, PROXY['userName'].':'.PROXY['password']);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
          'signup-from' => 'new_landing_signup',
          'form-type' => '',
          'username' => $account['userName'],
          'email' => $account['eMail'],
          'new_password' => $account['password'],
          'confirm_password' => $account['password'],
          'month' => $account['birthdayArray']['month'],
          'day' => $account['birthdayArray']['day'],
          'year' => $account['birthdayArray']['year']
        )));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
          'content-type: application/x-www-form-urlencoded',
          //'accept-language: tr'
        ));
        $data = curl_exec($ch);
        preg_match('/token=(.*?);/', $data, $cookieToken);
        if($cookieToken) {
          if(strpos($data, 'redirectUrl') !== false) {
            preg_match('/{"redirectUrl":"(.*?)"}/', $data, $eslesmeler);
            if($eslesmeler) {
              $account['redirectUrl'] = $eslesmeler[1];
              // HESABI ONAYLA
              $onayKodu = eMail('messages', $account['eMail']);
              if($onayKodu !== false) {
                curl_setopt($ch, CURLOPT_POST, 0);
                curl_setopt($ch, CURLOPT_HEADER, 1);
                curl_setopt($ch, CURLOPT_URL, 'https://www.wattpad.com/user_activation?username='.$account['userName'].'&code='.$onayKodu.'&utm_source=email-reactivation');
                $data = curl_exec($ch);
                if(strpos($data, 'location: user_activation/success') !== false) {
                  $account['status'] = 'success';
                  $account['message'] = 'Hesap etkinleştirildi.';
                  // PROFİL BİLGİLERİNİ GİR
                  curl_setopt($ch, CURLOPT_HEADER, 0);
                  curl_setopt($ch, CURLOPT_COOKIE, 'token='.$cookieToken[1]);
                  curl_setopt($ch, CURLOPT_URL, 'https://www.wattpad.com/api/v3/users/'.$account['userName']);
                  curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                  curl_setopt($ch, CURLOPT_HTTPHEADER, array('content-type: application/json'));
                  curl_setopt($ch, CURLOPT_POSTFIELDS, '{"name":"'.$account['firstName'].' '.$account['lastName'].'","gender":"F","language":3,"show_name":1,"appear_offline":0,"beta_enabled":false}');
                  $data = curl_exec($ch);
                  curl_close($ch);
                  // db bağlantısı aç
                  $db = db_connect();
                  // db kayıt
                  $query = $db->prepare('INSERT INTO accounts SET firstName = :firstName, lastName = :lastName, birthday = :birthday, userName = :userName, eMail = :eMail, password = :password, cookieToken = :cookieToken, createdTime = :createdTime');
                  $result = $query->execute(array(
                    'firstName'   => $account['firstName'],
                    'lastName'    => $account['lastName'],
                    'birthday'    => $account['birthday'],
                    'userName'    => $account['userName'],
                    'eMail'       => $account['eMail'],
                    'password'    => $account['password'],
                    'cookieToken' => $cookieToken[1],
                    'createdTime' => get_unix_time()
                  ));
                  if($result) {
                    $account['status'] = 'success';
                    $account['message'] = 'Hesap oluşturuldu ve kayıt edildi.';
                  } else {
                    $account['status'] = 'error';
                    $account['message'] = 'Kayıt işleminde hata oluştu!';
                  }
                } else {
                  $account['status'] = 'error';
                  $account['message'] = 'Hesap etkinleştirilemedi!';
                }
              } else {
                $account['status'] = 'error';
                $account['message'] = 'Onay kodu bulunamadı!';
              }
            } else {
              $account['status'] = 'error';
              $account['message'] = 'redirectUrl bulunamadı!';
            }
          } else {
            $account['status'] = 'error';
            $account['message'] = 'redirectUrl bulunamadı!';
          }
        } else {
          $account['status'] = 'error';
          $account['message'] = 'Token bulunamadı!';
        }
      } else {
        $account['status'] = 'error';
        $account['message'] = 'E-posta oluşturulamadı!';
      }
      return json_encode($account);
    break;
    // TAKİP ETME
    case 'takipEtme':
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, 'https://www.wattpad.com/api/v3/users/'.$account['userName'].'/following?users='.$account['friendUserName']);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
      curl_setopt($ch, CURLOPT_COOKIE, 'token='.$account['cookieToken']);
      curl_setopt($ch, CURLOPT_POST, 1);
	  // PROKSİ
	  //curl_setopt($ch, CURLOPT_PROXY, 'http://'.PROXY['host'].':'.PROXY['port']);
	  //curl_setopt($ch, CURLOPT_PROXYUSERPWD, PROXY['userName'].':'.PROXY['password']);
      $data = curl_exec($ch);
      curl_close($ch);
      $dataJson = json_decode($data, true);
	  //print_r($dataJson);
	  switch($dataJson['message']) {
		  case 'OK':
			$response['status'] = 'success';
			// db bağlantısı aç
			$db = db_connect();
			// db kayıt
			$query = $db->prepare('INSERT INTO following SET friendUserName = :friendUserName, userName = :userName');
			$result = $query->execute(array(
			  'friendUserName' => $account['friendUserName'],
			  'userName'       => $account['userName']
			));
			if($result) {
			  $response['status'] = 'success';
			  $response['message'] = 'Takip kaydı yapıldı.';
			} else {
			  $response['status'] = 'error';
			  $response['message'] = 'Takip kaydı yapılamadı!';
			}
		  break;
		  case 'This action requires you to complete the sign-up process. Please check your email to activate your account.':
			// db bağlantısı aç
			$db = db_connect();
			$sil = $db->query('DELETE FROM accounts WHERE userName="'.$account['userName'].'" LIMIT 1');

			if($sil->rowCount() > 0) {
			  $response['status'] = 'error';
			  $response['message'] = 'Hesap silindi!';
			} else {
			  $response['status'] = 'error';
			  $response['message'] = 'Hesap silinirken hata oluştu!';
			}
		  break;
		  default:
			  $response['status'] = 'error';
			  $response['message'] = $dataJson['message'];
		  break;
	  }
      return $response;
    break;
    // OY VERME
    case 'oyVerme':
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, 'https://www.wattpad.com/api/v3/stories/0/parts/'.$account['oyVerilecekId'].'/votes');
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
      curl_setopt($ch, CURLOPT_COOKIE, 'token='.$account['cookieToken']);
      curl_setopt($ch, CURLOPT_POST, 1);
      // PROKSİ
      //curl_setopt($ch, CURLOPT_PROXY, 'http://'.PROXY['host'].':'.PROXY['port']);
      //curl_setopt($ch, CURLOPT_PROXYUSERPWD, PROXY['userName'].':'.PROXY['password']);
      $data = curl_exec($ch);
      curl_close($ch);
      $dataJson = json_decode($data, true);
      if(isset($dataJson['votes'])) {
        $response['status'] = 'success';
        // db bağlantısı aç
        $db = db_connect();
        // db kayıt
        $query = $db->prepare('INSERT INTO votes SET partid = :partid, userName = :userName');
        $result = $query->execute(array(
          'partid'   => $account['oyVerilecekId'],
          'userName' => $account['userName']
        ));
        if($result) {
          $response['status'] = 'success';
          $response['message'] = 'Oy kaydı yapıldı.';
        } else {
          $response['status'] = 'error';
          $response['message'] = 'Oy kaydı yapılamadı!';
        }
      } else {
        $response['status'] = 'error';
		$db = db_connect();
		$sil = $db->query('DELETE FROM accounts WHERE userName="'.$account['userName'].'" LIMIT 1');

      }
      return $response;
    break;
  }
}

// db bağlantısı varsa kapat
if(isset($db)) { $db = null; }
?>