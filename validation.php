<?php
function validated_application(array $input): array {
    $data=[];
    foreach(['name'=>100,'dob'=>10,'gender'=>30,'email'=>254,'phone'=>10,'address'=>500,'course1'=>20,'course2'=>20] as $key=>$limit){
        $v=$input[$key]??'';if(!is_string($v)||trim($v)===''||strlen($v)>$limit||!preg_match('//u',$v))throw new InvalidArgumentException('Invalid '.$key.'.');$data[$key]=trim($v);
    }
    if(!filter_var($data['email'],FILTER_VALIDATE_EMAIL)||!preg_match('/^[0-9]{10}$/D',$data['phone']))throw new InvalidArgumentException('Invalid contact details.');
    $d=DateTime::createFromFormat('!Y-m-d',$data['dob']);
    if(!$d||$d->format('Y-m-d')!==$data['dob']||$d>new DateTime('today')||$data['dob']<'1900-01-01')throw new InvalidArgumentException('Invalid birth date.');
    if(!in_array($data['gender'],['Male','Female','Other','Prefer not to say'],true))throw new InvalidArgumentException('Invalid gender.');
    if(!in_array($data['course1'],courses(),true)||!in_array($data['course2'],courses(),true)||$data['course1']===$data['course2'])throw new InvalidArgumentException('Choose two different courses.');
    foreach(['sslc','puc'] as $key){
        $m=filter_var($input[$key.'_marks']??null,FILTER_VALIDATE_INT);$t=filter_var($input[$key.'_total']??null,FILTER_VALIDATE_INT);
        if($m===false||$t===false||$m<0||$t<1||$t>10000||$m>$t)throw new InvalidArgumentException('Invalid academic marks.');
        $data[$key.'_marks']=$m;$data[$key.'_total']=$t;$data[$key.'_percentage']=round($m*100/$t,2);
    }
    foreach(['objective','skills','languages','interests'] as $key){
        $v=$input[$key]??'';if(!is_string($v)||strlen($v)>500||!preg_match('//u',$v))throw new InvalidArgumentException('Invalid '.$key.'.');$data[$key]=trim($v);
    }
    return $data;
}
function validated_uploads(array $uploads): array {
    $files=[];$finfo=new finfo(FILEINFO_MIME_TYPE);
    foreach(['photo','sslc_doc','puc_doc'] as $key){
        $f=$uploads[$key]??null;
        if(!is_array($f)||($f['error']??null)!==UPLOAD_ERR_OK||!is_string($f['tmp_name']??null)||!is_uploaded_file($f['tmp_name'])||$f['size']<1||$f['size']>2097152)throw new InvalidArgumentException('Invalid upload: '.$key.'. Maximum 2 MB each.');
        $mime=$finfo->file($f['tmp_name']);
        if(!in_array($mime,['image/jpeg','image/png','application/pdf'],true)||($key==='photo'&&$mime==='application/pdf'))throw new InvalidArgumentException('Unsupported file type.');
        if($mime!=='application/pdf'&&!getimagesize($f['tmp_name']))throw new InvalidArgumentException('Invalid image.');
        $bytes=file_get_contents($f['tmp_name']);if($bytes===false)throw new InvalidArgumentException('Unable to read document.');
        $files[$key]=[$mime,$bytes];
    }
    return $files;
}
