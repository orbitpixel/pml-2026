<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h4 mb-0">Plans</h1><a class="btn btn-primary" href="<?= e(url('/admin/plans/create')) ?>">Add plan</a></div>
<form class="row g-2 mb-3" method="get">
  <div class="col-sm-6 col-md-4"><input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search by name" aria-label="Search"></div>
  <div class="col-sm-4 col-md-3"><select name="status" class="form-select" aria-label="Status"><option value="">All statuses</option><option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
  <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead class="table-light"><tr><th>Name</th><th class="text-end">Price</th><th>Duration</th><th>Orders</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
  <?php foreach ($plans as $p): ?>
    <tr><td><?= e($p['name']) ?></td><td class="text-end"><?= e(money($p['price'])) ?></td><td><?= e(duration_label($p['duration_value'], $p['duration_unit'])) ?></td><td><?= (int) $p['order_count'] ?></td><td><?= status_badge($p['status']) ?></td>
    <td class="text-end table-actions">
      <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/admin/plans/' . $p['id'] . '/edit')) ?>">Edit</a>
      <form method="post" action="<?= e(url('/admin/plans/' . $p['id'] . '/toggle')) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary"><?= $p['status'] === 'active' ? 'Deactivate' : 'Activate' ?></button></form>
      <?php if ((int) $p['order_count'] === 0): ?>
      <form method="post" action="<?= e(url('/admin/plans/' . $p['id'] . '/delete')) ?>" onsubmit="return confirm('Delete this plan permanently?')"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger">Delete</button></form>
      <?php endif; ?>
    </td></tr>
  <?php endforeach; ?>
  <?php if (!$plans): ?><tr><td colspan="6" class="text-center text-muted py-4">No plans found.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<div class="mt-3"><?php App\Core\View::partial('pagination', ['pg' => $pg]); ?></div>
