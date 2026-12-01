<?php
// Contact API endpoint. Configure config/config.php, mail transport and hosting before production.
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
$cfgPath=__DIR__.'/../config/config.php';
if(!file_exists($cfgPath)){http_response_code(503);echo json_encode(['message'=>'Contact API is not configured yet.']);exit;}
$config=require $cfgPath;
$origin=$_SERVER['HTTP_ORIGIN']??'';
if($origin && !empty($config['allowed_origin']) && $origin!==$config['allowed_origin']){http_response_code(403);echo json_encode(['message'=>'Origin not allowed.']);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['message'=>'Method not allowed.']);exit;}
// Basic per-IP throttle; for production use Redis/hosting-level rate limiting and proxy-aware IP handling.
$ip=$_SERVER['REMOTE_ADDR']??'unknown';$bucket=hash('sha256',$ip);$rateDir=sys_get_temp_dir().'/mira-contact-rate';if(!is_dir($rateDir))mkdir($rateDir,0700,true);$rateFile=$rateDir.'/'.$bucket;
$now=time();$rate=@json_decode(@file_get_contents($rateFile),true)?:['time'=>$now,'count'=>0];if($now-$rate['time']>3600)$rate=['time'=>$now,'count'=>0];if($rate['count']>=8){http_response_code(429);echo json_encode(['message'=>'Too many messages. Please try again later.']);exit;}$rate['count']++;@file_put_contents($rateFile,json_encode($rate),LOCK_EX);
$data=json_decode(file_get_contents('php://input'),true);if(!is_array($data)){http_response_code(400);echo json_encode(['message'=>'Invalid request.']);exit;}
$name=trim($data['name']??'');$email=trim($data['email']??'');$type=trim($data['projectType']??'');$budget=trim($data['budget']??'');$message=trim($data['message']??'');$consent=!empty($data['consent']);
if(strlen($name)<2||strlen($name)>100||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>254||strlen($message)<10||strlen($message)>4000||!$consent){http_response_code(422);echo json_encode(['message'=>'Please check your name, email, message and consent.']);exit;}
try{$db=$config['db'];$pdo=new PDO('mysql:host='.$db['host'].';dbname='.$db['name'].';charset='.$db['charset'],$db['user'],$db['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$stmt=$pdo->prepare('INSERT INTO inquiries (name,email,project_type,budget,message,consent,created_at) VALUES (:name,:email,:type,:budget,:message,:consent,NOW())');$stmt->execute(['name'=>$name,'email'=>$email,'type'=>$type,'budget'=>$budget,'message'=>$message,'consent'=>1]);

http_response_code(201);echo json_encode(['message'=>'Thank you! Your inquiry has been received.']);
}catch(Throwable $e){error_log('Mira contact API error: '.$e->getMessage());http_response_code(500);echo json_encode(['message'=>'Unable to submit right now. Please try again later.']);}
