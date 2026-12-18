<?php
$path = "/projects/";
$title = "Painting & Remodeling Projects in El Paso | J Guillen";
$desc = "Explore J Guillen’s El Paso projects, from patterned entry steps and kitchen cabinets to exterior painting and commercial door installation.";
$photo = "steps.webp";
$alt = "Patterned blue and terracotta tile risers leading to a front porch";
$heading = "Selected <em>projects</em>";
$lead = "See the work up close, from a patterned front entry to the installation of a commercial door.";
$type = "CollectionPage";
require dirname(__DIR__).'/includes/header.php';
?>
<dialog><button aria-label="Close gallery">×</button><img alt=""><div class="row"><button aria-label="Previous photo">←</button><span></span><button aria-label="Next photo">→</button></div></dialog>

<section id="work"><div class="wrap"><div class="label">Project gallery</div><h2>On site in El Paso</h2><div class="grid gallery">

<article><a href="/images/exterior.webp" aria-label="View full photo of Exterior painting"><img src="/images/exterior.webp" alt="Painter on a ladder working on a large metal door" loading="lazy"></a><h3>Exterior door preparation</h3><p>A close look at the surface partway through refinishing. The upper panels still show the old finish.</p><a href="/painting/">Explore painting →</a></article>

<article><a href="/images/cabinets.webp" aria-label="View full photo of Kitchen finishes"><img src="/images/cabinets.webp" alt="Burgundy cabinets above two ranges and a white tile backsplash" loading="lazy"></a><h3>Shared kitchen</h3><p>Dark cabinet fronts frame two cooking stations. White counters and a matching backsplash keep the workspace bright.</p><a href="/remodeling/">Explore remodeling →</a></article>

<article><a href="/images/steps.webp" aria-label="View full photo of Entryway tile"><img src="/images/steps.webp" alt="Patterned blue and terracotta tile risers leading to a front porch" loading="lazy"></a><h3>Front steps</h3><p>Repeating tile patterns connect two flights of stairs across a wide landing.</p><a href="/remodeling/">Explore remodeling →</a></article>

<article><a href="/images/commercial.webp" aria-label="View full photo of Commercial renovation"><img src="/images/commercial.webp" alt="Crew guiding a large door into a commercial opening with a lift" loading="lazy"></a><h3>Commercial door installation</h3><p>A lift supports the door while the crew lines it up with the opening. This photo shows the installation in progress.</p><a href="/remodeling/">Explore remodeling →</a></article>

<article><a href="/images/planter.webp" aria-label="View full photo of Courtyard masonry"><img src="/images/planter.webp" alt="Circular stone planter capped with red brick around a flowering tree" loading="lazy"></a><h3>Brick and stone planter</h3><p>A ring of brick follows the curve of the stonework and separates the planting bed from the lawn.</p><a href="/remodeling/">Explore remodeling →</a></article></div></div></section>

<?php require dirname(__DIR__).'/includes/footer.php'; ?>
