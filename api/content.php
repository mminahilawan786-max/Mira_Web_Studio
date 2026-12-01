<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: public, max-age=60');
$configPath=__DIR__.'/../config/config.php';if(!file_exists($configPath)){http_response_code(503);echo json_encode(['error'=>'Not configured']);exit;}
$c=require $configPath;$d=$c['db'];try{$pdo=new PDO('mysql:host='.$d['host'].';dbname='.$d['name'].';charset='.$d['charset'],$d['user'],$d['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$settings=[];foreach($pdo->query('SELECT setting_key,setting_value FROM site_settings') as $row)$settings[$row['setting_key']]=json_decode($row['setting_value'],true);
$projects=$pdo->query('SELECT title,slug,summary,category,technologies,demo_url,repository_url,image_url,featured FROM projects WHERE published=1 ORDER BY featured DESC,id DESC')->fetchAll();foreach($projects as &$p)$p['technologies']=json_decode($p['technologies']??'[]',true)?:[];unset($p);
$services=$pdo->query('SELECT title,description,deliverables FROM services WHERE active=1 ORDER BY display_order,id')->fetchAll();foreach($services as &$s)$s['deliverables']=json_decode($s['deliverables']??'[]',true)?:[];unset($s);
$testimonials=$pdo->query('SELECT client_name,client_role,quote,rating FROM testimonials WHERE approved=1 ORDER BY id DESC')->fetchAll();
$posts=$pdo->query("SELECT title,slug,excerpt,published_at FROM posts WHERE status='published' ORDER BY published_at DESC,id DESC LIMIT 6")->fetchAll();
echo json_encode(['profile'=>$settings,'projects'=>$projects,'services'=>$services,'testimonials'=>$testimonials,'posts'=>$posts],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}catch(Throwable $e){http_response_code(500);echo json_encode(['error'=>'Content temporarily unavailable']);}
