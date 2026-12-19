<?php
require __DIR__.'/bootstrap.php';
require __DIR__.'/validation.php';
require_post();
try {
    if(($_POST['declare']??'')!=='1')throw new InvalidArgumentException('Declaration required.');
    $data=validated_application($_POST);$files=validated_uploads($_FILES);
} catch(InvalidArgumentException $err){stop($err->getMessage());}
$data['reference']='ADM-'.bin2hex(random_bytes(8));
$pdo=db();$pdo->beginTransaction();
try {
    $columns=array_keys($data);
    $sql='INSERT INTO applications ('.implode(',',$columns).') VALUES ('.implode(',',array_fill(0,count($columns),'?')).')';
    $pdo->prepare($sql)->execute(array_values($data));
    $stmt=$pdo->prepare('INSERT INTO documents(application_id,kind,mime,content) VALUES(?,?,?,?)');
    foreach($files as $kind=>[$mime,$bytes]){$stmt->bindValue(1,$data['reference']);$stmt->bindValue(2,$kind);$stmt->bindValue(3,$mime);$stmt->bindValue(4,$bytes,PDO::PARAM_LOB);$stmt->execute();}
    $pdo->commit();
} catch(Throwable $err){if($pdo->inTransaction())$pdo->rollBack();throw $err;}
session_regenerate_id(true);$_SESSION['application_id']=$data['reference'];redirect('confirmation.php');
