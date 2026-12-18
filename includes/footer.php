</main>
<footer>
<?php if($path!=='/contact/'): ?>
<div class="wrap row call"><h2>What’s next for <em>your space?</em></h2><?=$cta?></div>
<?php endif ?>
<div class="wrap row bottom"><?=$logo?><div><?php foreach($pages as $href=>$name): ?><a href="<?=$href?>"><?=$name?></a> <?php endforeach ?></div><?=$call?><a href="mailto:<?=esc($email)?>"><?=esc($email)?></a></div>
<div class="wrap copyright">© <?=date('Y')?> J Guillen Painting and Remodeling &nbsp; / &nbsp; El Paso, Texas</div>
</footer>
</body></html>
