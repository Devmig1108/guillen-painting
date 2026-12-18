<?php
$path = "/contact/";
$title = "Request an Estimate in El Paso, TX | J Guillen";
$desc = "Contact J Guillen Painting and Remodeling in El Paso, TX. Email your project details, photos and preferred timing for a painting or remodeling estimate.";
$photo = "commercial.webp";
$alt = "Crew guiding a large door into a commercial opening with a lift";
$heading = "Request an<br><em>estimate</em>";
$lead = "Tell us about the space, your timing and what you’d like to change.";
$type = "ContactPage";
require dirname(__DIR__).'/includes/header.php';
?>
<section id="estimate"><div class="wrap split"><div><div class="label">Get in touch</div><h2>Plan your request</h2><p>This form opens a draft in your email app. Attach photos there and send it to us.</p><a href="mailto:<?=esc($email)?>"><?=esc($email)?></a></div>
<form action="mailto:<?=esc($email)?>" method="post" enctype="text/plain">
<label>Your name<input name="Name" autocomplete="name" required maxlength="80"></label>
<label>Project type<select name="Service"><option>Painting</option><option>Remodeling</option><option>Painting and remodeling</option><option>Other</option></select></label>
<label>Project details<textarea name="Details" required maxlength="900" rows="4" placeholder="Location, rooms, timeline…"></textarea></label>
<button class="btn">Open email draft ↗</button></form></div></section>

<section id="services"><div class="wrap"><div class="label">Project details</div><h2>What to include in your email</h2><div class="grid">

<article><h3>Your property</h3><p>Share your El Paso neighborhood or ZIP code and whether the work is for a home, office or other commercial property.</p></article>

<article><h3>The work you need</h3><p>List the rooms or exterior surfaces involved. Include approximate measurements if you have them.</p></article>

<article><h3>A few photos</h3><p>Attach one wide view of the area and a close-up of any damage, unusual detail or finish you want to match.</p></article>

<article><h3>Timing and contact</h3><p>Include your name, preferred way to reach you and any move-in date or business hours we should plan around.</p></article></div></div></section>
<
<?php require dirname(__DIR__).'/includes/footer.php'; ?>
