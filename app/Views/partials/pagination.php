<?php /** @var App\Core\Paginator $pg */ if ($pg->pages > 1): ?>
<nav aria-label="Pagination"><ul class="pagination pagination-sm justify-content-center mb-0">
  <li class="page-item <?= $pg->page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e(page_url($pg->page - 1)) ?>">Previous</a></li>
  <?php for ($i = max(1, $pg->page - 2); $i <= min($pg->pages, $pg->page + 2); $i++): ?>
    <li class="page-item <?= $i === $pg->page ? 'active' : '' ?>"><a class="page-link" href="<?= e(page_url($i)) ?>"><?= $i ?></a></li>
  <?php endfor; ?>
  <li class="page-item <?= $pg->page >= $pg->pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e(page_url($pg->page + 1)) ?>">Next</a></li>
</ul></nav>
<?php endif; ?>
