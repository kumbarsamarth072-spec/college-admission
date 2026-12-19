<?php
// This helper is not a standalone route.
if(!isset($id,$kind)||!function_exists('db')){http_response_code(404);exit;}
if(!is_string($id)||!preg_match('/^ADM-[a-f0-9]{16}$/D',$id)||!in_array($kind,['photo','sslc_doc','puc_doc'],true)){http_response_code(404);exit;}
$q=db()->prepare('SELECT mime,content FROM documents WHERE application_id=? AND kind=?');$q->execute([$id,$kind]);$doc=$q->fetch();
if(!$doc){http_response_code(404);exit;}
$ext=['image/jpeg'=>'jpg','image/png'=>'png','application/pdf'=>'pdf'][$doc['mime']]??null;
if(!$ext){http_response_code(404);exit;}
header('Content-Type: '.$doc['mime']);
header('Content-Disposition: '.($ext==='pdf'?'attachment':'inline').'; filename="'.$kind.'.'.$ext.'"');
header("Content-Security-Policy: default-src 'none'; sandbox");
header('Content-Length: '.strlen($doc['content']));
echo $doc['content'];exit;
