<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$type=$vehicleType; $pageTitle=ucfirst($type).' for rent';
$stmt=$pdo->prepare("SELECT * FROM vehicles WHERE type=? AND status='available' ORDER BY id DESC"); $stmt->execute([$type]); $vehicles=$stmt->fetchAll();
include 'includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">DRIVEEASE COLLECTION</span><h1><?= ucfirst($type) ?> for your next journey.</h1><p>Browse available <?= e($type) ?>s, compare daily rates and reserve ahead.</p></div></section>
<section class="section"><div class="container">
 <?php if(!$vehicles): ?><div class="empty-state"><h2>No vehicles listed yet</h2><p>Please check back soon.</p></div><?php else: ?>
 <div class="vehicle-grid">
 <?php foreach($vehicles as $v): ?><article class="vehicle-card"><img src="<?= e(image_url($v['image'])) ?>" alt="<?= e($v['name']) ?>"><div class="vehicle-info"><div class="vehicle-meta"><span><?= e(ucfirst($v['type'])) ?></span><span><?= e($v['transmission']) ?></span></div><h3><?= e($v['name']) ?></h3><p class="muted"><?= e($v['seats']) ?> <?= $type==='car'?'seats':'cc / class' ?> · <?= e($v['fuel']) ?></p><div class="vehicle-bottom"><strong><?= money($v['price_per_day']) ?><small> / day</small></strong><a href="vehicle.php?id=<?= (int)$v['id'] ?>">View details ↗</a></div></div></article><?php endforeach; ?>
 </div><?php endif; ?>
</div></section>
<?php include 'includes/footer.php'; ?>
