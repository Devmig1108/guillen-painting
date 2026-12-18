<?php
$path = "/contact/";
$title = "Request an Estimate in El Paso, TX | J Guillen";
$desc = "Contact J Guillen Painting and Remodeling in El Paso, TX. Share your project details and preferred timing for a painting or remodeling estimate.";
$photo = "commercial.webp";
$alt = "Crew guiding a large door into a commercial opening with a lift";
$heading = "Request an<br><em>estimate</em>";
$lead = "Tell us about the space, your timing and what you’d like to change.";
$type = "ContactPage";
require dirname(__DIR__).'/includes/estimate.php';
require dirname(__DIR__).'/includes/header.php';
?>
<section id="estimate"><div class="wrap split">
<div><div class="label">Get in touch</div>
<h2>Tell us about your project</h2>
<p>Share your plans and preferred timing. To include photos, email them directly.</p>
<?=$call?><br><a href="mailto:<?=esc($email)?>"><?=esc($email)?></a></div>
<div style="min-width:0">
<?php if($message): ?>
<p role="<?= $ok?'status':'alert' ?>" style="padding:16px;background:white;border-left:4px solid <?= $ok?'#04603e':'#942a19' ?>"><?=esc($message)?></p>
<?php endif ?>
<?php if($ready && !$ok): ?>
<form action="/contact/#estimate" method="post">
<input type="hidden" name="id" value="<?=$id?>">
<div hidden style="display:none" aria-hidden="true"><input name="website" autocomplete="off" tabindex="-1"></div>
<label>Your name<input name="name" autocomplete="name" required maxlength="80"></label>
<label>Email address<input type="email" name="email" autocomplete="email" required maxlength="254"></label>
<label>Phone (optional)<input type="tel" name="phone" autocomplete="tel" maxlength="30"></label>
<label>Project type<select name="service">
<?php foreach($services as $service): ?><option><?=esc($service)?></option><?php endforeach ?>
</select></label>
<label>Project details<textarea name="details" required maxlength="1500" rows="5" placeholder="Neighborhood, rooms, timing…"></textarea></label>
<div class="cf-turnstile" data-sitekey="<?=esc($keys['site'])?>" data-action="estimate" data-size="flexible" data-theme="light"></div>
<script async defer src="https://challenges.cloudflare.com/turnstile/v0/api.js"></script>
<button class="btn" type="submit">Request an estimate ↗</button>
</form>
<?php elseif(!$ready): ?>
<p>Please call or email us for an estimate.</p>
<?php endif ?>
</div></div></section>
<section id="services"><div class="wrap"><div class="label">Project details</div><h2>What to include in your request</h2><div class="grid">

<article><h3>Your property</h3><p>Share your El Paso neighborhood or ZIP code and whether the work is for a home, office or other commercial property.</p></article>

<article><h3>The work you need</h3><p>List the rooms or exterior surfaces involved. Include approximate measurements if you have them.</p></article>

<article><h3>A few photos</h3><p>Email one wide view of the area and a close-up of any damage, unusual detail or finish you want to match.</p></article>

<article><h3>Timing and contact</h3><p>Include your name, preferred way to reach you and any move-in date or business hours we should plan around.</p></article></div></div></section>
<?php require dirname(__DIR__).'/includes/footer.php'; ?>
