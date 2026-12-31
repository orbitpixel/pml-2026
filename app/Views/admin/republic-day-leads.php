<header class="admin-page-heading"><div><h1>Republic Day leads</h1><p>2027 campaign · <?= (int) $count ?> enquiries</p></div></header>
<?php if ($unavailable): ?><p class="alert alert-warning">Lead storage is unavailable. Apply the campaign migration and check the database connection.</p><?php else: ?>
<section class="admin-panel">
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Submitted</th><th>Contact</th><th>Business</th><th>Service</th><th>Requirements</th><th>Source</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['submitted_at']) ?></td><td><strong><?= e($r['name']) ?></strong><br><?= e($r['email']) ?><br><?= e($r['phone']) ?></td><td><?= e($r['company']) ?></td><td><?= e($r['service']) ?></td><td style="white-space:pre-wrap;min-width:180px;overflow-wrap:anywhere"><?= e($r['details']) ?></td><td><?= e($r['utm_source'] ?: 'Direct / unknown') ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">No enquiries on this page.</td></tr><?php endif; ?></tbody></table></div>
<nav class="d-flex gap-3" aria-label="Lead pagination"><?php if ($page > 1): ?><a href="?page=<?= $page-1 ?>">Previous</a><?php endif; ?> <span>Page <?= $page ?></span> <?php if ($page*50 < $count): ?><a href="?page=<?= $page+1 ?>">Next</a><?php endif; ?></nav>
</section><?php endif; ?>
