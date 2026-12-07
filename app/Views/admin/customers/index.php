<h1 class="h4 mb-3">Customers</h1>
<form class="row g-2 mb-3" method="get"><div class="col-sm-6 col-md-4"><input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search name, email or phone" aria-label="Search"></div><div class="col-auto"><button class="btn btn-outline-secondary">Search</button></div></form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Joined</th><th></th></tr></thead><tbody>
  <?php foreach ($users as $u): ?>
    <tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['phone']) ?></td><td><?= status_badge($u['status']) ?></td><td><?= e(fdate($u['created_at'])) ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/admin/customers/' . $u['id'])) ?>">View</a></td></tr>
  <?php endforeach; ?>
  <?php if (!$users): ?><tr><td colspan="6" class="text-center text-muted py-4">No customers found.</td></tr><?php endif; ?>
  </tbody></table></div></div>
<div class="mt-3"><?php App\Core\View::partial('pagination', ['pg' => $pg]); ?></div>
