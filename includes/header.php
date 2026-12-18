<?php
require_once __DIR__.'/config.php';
$url=$domain.$path;
$logo='<a href="/" class="logo"><i class="brand-icon"><img src="/images/logo.png" alt=""></i><span>J Guillen<small>Painting &amp; Remodeling</small></span></a>';
$cta='<a class="btn" href="/contact/">Request an estimate <span>↗</span></a>';
$company=['@type'=>'HousePainter','@id'=>$domain.'/#company','name'=>'J Guillen Painting and Remodeling','telephone'=>$tel,'logo'=>$domain.'/images/logo.png','email'=>$email,'url'=>$domain.'/','areaServed'=>'El Paso, TX','image'=>$domain.'/images/kitchen.jpg'];
$graph=[$company,['@type'=>$type,'name'=>$title,'description'=>$desc,'url'=>$url,'about'=>['@id'=>$company['@id']]]];
if(in_array($path,['/painting/','/remodeling/'])) $graph[]=['@type'=>'Service','name'=>$pages[$path],'provider'=>['@id'=>$company['@id']],'areaServed'=>'El Paso, TX','url'=>$url];
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=esc($title)?></title>
<meta name="description" content="<?=esc($desc)?>">
<link rel="canonical" href="<?=esc($url)?>">
<meta property="og:title" content="<?=esc($title)?>">
<meta property="og:description" content="<?=esc($desc)?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?=esc($url)?>">
<meta property="og:image" content="<?=esc($domain.'/images/'.$photo)?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/images/mark.svg"><link rel="stylesheet" href="/css/style.css">
<script type="application/ld+json"><?=json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_SLASHES|JSON_HEX_TAG)?></script>
<script defer src="/js/site.js?v=estimate2"></script></head>
<body>
<header><div class="wrap row">
<?=$logo?>
<nav id="links" aria-label="Main">
<?php foreach($pages as $href=>$name): ?>
<a href="<?=$href?>" <?=$path===$href?'aria-current="page"':''?>><?=$name?></a>
<?php endforeach ?>
</nav>
<?=$path==='/contact/'?'<a class="btn" href="mailto:'.esc($email).'">Email us ↗</a>':$cta?>
<button class="menu" aria-controls="links" aria-expanded="false">Menu ☰</button>
</div></header>
<main>
<section class="hero <?=$path==='/'?'home':''?>">
<img class="cover" src="/images/<?=$photo?>" alt="<?=esc($alt)?>" fetchpriority="high">
<div class="wrap intro">
<div class="label">El Paso, Texas</div>
<h1><?=$heading?></h1>
<p><?=$lead?></p>
<div class="actions">
<?php if($path==='/contact/'): ?>
<a class="btn" href="#estimate">Plan your request ↓</a><a href="mailto:<?=esc($email)?>">Email directly ↗</a><?=$call?>
<?php else: ?>
<?=$cta?><?php if($path!=='/projects/'): ?><a href="/projects/">View projects ↗</a><?php else: ?><a href="#work">Explore gallery ↓</a><?php endif ?>
<?php endif ?>
<?php if($path!=='/contact/'): ?><?=$call?><?php endif ?>
</div></div>
<?php if($path==='/'): ?>
<div class="wrap rail row">
<a href="#services">↓ &nbsp; Our services</a>
<div class="controls"><span id="caption" aria-live="polite">Kitchen remodel</span><b id="counter">01 / 03</b><button aria-label="Previous project">←</button><button aria-label="Next project">→</button></div>
</div>
<?php endif ?>
</section>
