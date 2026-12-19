<?php
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
function courses(){return ['CSE','ISE','ECE','EEE','Civil','Mechanical'];}
require __DIR__.'/../validation.php';
$input=['name'=>'Demo Student','dob'=>'2006-06-15','gender'=>'Male','email'=>'test@example.com','phone'=>'9876543210','address'=>'Demo','course1'=>'CSE','course2'=>'ISE','sslc_marks'=>'550','sslc_total'=>'625','puc_marks'=>'510','puc_total'=>'600'];
$r=validated_application($input);
if($r['sslc_percentage']!==88.0||$r['puc_percentage']!==85.0)throw new RuntimeException('Wrong percentage');
foreach(['sslc_marks'=>'626','sslc_total'=>'0','course2'=>'CSE','email'=>'bad','phone'=>'123','dob'=>'2099-01-01','gender'=>'unknown'] as $k=>$value){
    try{validated_application(array_replace($input,[$k=>$value]));throw new RuntimeException('Accepted invalid '.$k);}
    catch(InvalidArgumentException $e){}
}
echo "PASS: server-side percentage and validation cases.\n";
