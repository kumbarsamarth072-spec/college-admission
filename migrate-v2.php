<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/db.php';
require __DIR__.'/validation.php';
function courses(){return ['CSE','ISE','ECE','EEE','Civil','Mechanical'];}
$root=$argv[1]??'';
if(!is_dir($root)){fwrite(STDERR,"Usage: php migrate-v2.php path-to-college-admission-private\n");exit(1);}
$pdo=db();$count=0;$skip=0;$fail=0;
foreach(glob(rtrim($root,'/\\').DIRECTORY_SEPARATOR.'ADM-*',GLOB_ONLYDIR)?:[] as $dir){
    $id=basename($dir);if(!preg_match('/^ADM-[a-f0-9]{16}$/D',$id)){++$fail;continue;}
    try{
        $q=$pdo->prepare('SELECT reference FROM applications WHERE reference=?');$q->execute([$id]);if($q->fetch()){++$skip;continue;}
        $data=validated_application(json_decode(file_get_contents($dir.'/application.json'),true,512,JSON_THROW_ON_ERROR));$data['reference']=$id;
        $files=[];$finfo=new finfo(FILEINFO_MIME_TYPE);
        foreach(['photo','sslc_doc','puc_doc'] as $kind){
            $matches=glob($dir.'/'.$kind.'.*');if(count($matches)!==1||!is_file($matches[0])||filesize($matches[0])<1||filesize($matches[0])>2097152)throw new RuntimeException('Invalid legacy file');
            $mime=$finfo->file($matches[0]);if(!in_array($mime,['image/jpeg','image/png','application/pdf'],true)||($kind==='photo'&&$mime==='application/pdf'))throw new RuntimeException('Invalid legacy MIME');
            $bytes=file_get_contents($matches[0]);if($bytes===false)throw new RuntimeException('Unreadable legacy file');
            $files[$kind]=[$mime,$bytes];
        }
        $pdo->beginTransaction();$keys=array_keys($data);
        $pdo->prepare('INSERT INTO applications('.implode(',',$keys).') VALUES('.implode(',',array_fill(0,count($keys),'?')).')')->execute(array_values($data));
        $stmt=$pdo->prepare('INSERT INTO documents(application_id,kind,mime,content) VALUES(?,?,?,?)');
        foreach($files as $kind=>[$mime,$bytes]){$stmt->bindValue(1,$id);$stmt->bindValue(2,$kind);$stmt->bindValue(3,$mime);$stmt->bindValue(4,$bytes,PDO::PARAM_LOB);$stmt->execute();}
        $pdo->commit();++$count;
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();fwrite(STDERR,"Skipped invalid/unreadable record: ".$id."\n");++$fail;}
}
echo "Imported: $count; already present: $skip; failed: $fail\n";exit($fail?1:0);
