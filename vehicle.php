<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$id=(int)($_GET['id']??0); $s=$pdo->prepare("SELECT * FROM vehicles WHERE id=?"); $s->execute([$id]); $v=$s->fetch();
if(!$v){http_response_code(404); exit('Vehicle not found.');}
$pageTitle=$v['name']; include 'includes/header.php';
?>
<section class="section"><div class="container detail-layout">
 <div><img class="detail-image" src="<?= e(image_url($v['image'])) ?>" alt="<?= e($v['name']) ?>"></div>
 <div class="detail-copy"><span class="eyebrow"><?= e(strtoupper($v['type'])) ?> / DRIVEEASE</span><h1><?= e($v['name']) ?></h1><p class="muted"><?= e($v['description']) ?></p>
 <div class="spec-grid"><div><small>TRANSMISSION</small><b><?= e($v['transmission']) ?></b></div><div><small>FUEL</small><b><?= e($v['fuel']) ?></b></div><div><small>CAPACITY</small><b><?= e($v['seats']) ?></b></div><div><small>STATUS</small><b><?= e(ucfirst($v['status'])) ?></b></div></div>
 <div class="detail-price"><strong><?= money($v['price_per_day']) ?></strong><span>per day</span></div>
 <?php if($v['status']==='available'): ?><a class="btn btn-primary full-btn" href="book.php?vehicle_id=<?= (int)$v['id'] ?>">Book this vehicle →</a><?php else: ?><button class="btn btn-dark full-btn" disabled>Currently unavailable</button><?php endif; ?>
 </div>
</div></section>
<?php include 'includes/footer.php'; ?>
