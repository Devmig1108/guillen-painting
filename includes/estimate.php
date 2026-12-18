<?php
require_once __DIR__.'/config.php';
header('Cache-Control: private, no-store');
session_name('JGEstimate');
session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_path'=>'/contact/','use_strict_mode'=>1]);
$keys = json_decode((string)@file_get_contents('/etc/jguillenpainting/estimate.json'),true);
$ready = !empty($keys['site']) && !empty($keys['secret']) && !empty($keys['token']) && function_exists('curl_init');
$services = ['Painting','Remodeling','Painting and remodeling','Other'];
function field(string $key): string {
    return is_string($_POST[$key]??null) ? trim($_POST[$key]) : '';
}
function finishRequest(string $message, bool $ok=false): never {
    $_SESSION['notice']=[$message,$ok];
    header('Location: /contact/#estimate', true, 303);
    exit;
}
function postJson(string $url,array $data,array $headers=[]): array {
    $ch=curl_init($url);
    curl_setopt_array($ch,[
        CURLOPT_HTTPHEADER=>array_merge(['Content-Type: application/json','Accept: application/json'],$headers),
        CURLOPT_POSTFIELDS=>json_encode($data,JSON_THROW_ON_ERROR),
        CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>12
    ]);
    $raw=curl_exec($ch);
    $status=curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
    $response=json_decode((string)$raw,true);
    if($status<200 || $status>=300 || !is_array($response)){
        error_log('[Guillen] '.parse_url($url,PHP_URL_HOST).' HTTP '.$status.' curl '.curl_errno($ch));
        throw new RuntimeException();
    }
    return $response;
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=field('id');
    $start=$_SESSION['forms'][$id]??0;
    unset($_SESSION['forms'][$id]);
    if(!$ready || !$start || time()-$start>3600 || field('website')!==''){
        finishRequest('Please reload the page and try again, or call us directly.');
    }
    if(time()-$start<3) finishRequest('Please take a moment to review your details and try again.');
    $name=field('name');
    $reply=field('email');
    $number=field('phone');
    $service=field('service');
    $details=field('details');
    if(!$name || strlen($name)>320 || preg_match('/[[:cntrl:]]/',$name)
       || !filter_var($reply,FILTER_VALIDATE_EMAIL) || strlen($reply)>254
       || ($number!=='' && (!preg_match('/^[0-9 +().-]{7,30}$/D',$number) || strlen(preg_replace('/[^0-9]/','',$number))<7))
       || !in_array($service,$services,true) || $details==='' || strlen($details)>6000
       || !preg_match('//u',$name.$details)){
        finishRequest('Check your name, email, phone and project details, then try again.');
    }
    $response=field('cf-turnstile-response');
    if($response==='' || strlen($response)>2048) finishRequest('Please complete the security check and try again.');
    try {
        $check=postJson('https://challenges.cloudflare.com/turnstile/v0/siteverify',[
            'secret'=>$keys['secret'],'response'=>$response
        ]);
        if(($check['success']??false)!==true || ($check['hostname']??'')!=='jguillenpainting.com'
           || ($check['action']??'')!=='estimate') {
            finishRequest('The security check expired or failed. Please try again.');
        }
        $token=preg_replace('/^Zoho-enczapikey\s+/i','',trim($keys['token']));
        if(!$token || preg_match('/\s/',$token)) throw new RuntimeException();
        $mail=postJson('https://cpaas.zoho.com/v1.1/email',[
            'from'=>['address'=>'info@jguillenpainting.com','name'=>'J Guillen Painting and Remodeling'],
            'to'=>[['email_address'=>['address'=>$email]]],
            'reply_to'=>[['address'=>$reply]],
            'subject'=>'Website estimate request - '.$service,
            'textbody'=>"Name: $name\nEmail: $reply\nPhone: $number\nService: $service\n\n$details"
        ],['Authorization: Zoho-enczapikey '.$token]);
        if(($mail['data'][0]['code']??'')!=='EM_104') throw new RuntimeException();
    } catch(Throwable $e) {
        error_log('[Guillen] Estimate submission could not be confirmed');
        finishRequest('We couldn’t confirm your request. Please call or email us directly.');
    }
    finishRequest('Thank you! Your estimate request has been sent.',true);
}
[$message,$ok]=$_SESSION['notice']??['',false];
unset($_SESSION['notice']);
$id=bin2hex(random_bytes(24));
$_SESSION['forms'][$id]=time();
$_SESSION['forms']=array_slice($_SESSION['forms'],-8,null,true);
session_write_close();
