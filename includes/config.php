<?php
$domain = 'https://jguillenpainting.com';
$email = 'jguillenpaintingremodel@yahoo.com';
$phone = '(915) 779-7548';
$tel = '+19157797548';
$call = '<a class="call-link" href="tel:'.$tel.'">'.$phone.'</a>';
$pages = ['/' => 'Home', '/painting/' => 'Painting', '/remodeling/' => 'Remodeling', '/projects/' => 'Projects', '/contact/' => 'Contact'];
function esc($s){return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');}
