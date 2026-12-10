<?php $serviceInsights = \App\Services\InsightsRepository::forService($insightServicePath); ?>
<?php if ($serviceInsights): ?>
  <section class="mt-4 mb-4" aria-label="Helpful insights">
    <h2 class="h5">Helpful insights</h2>
    <ul class="mb-0">
      <?php foreach ($serviceInsights as $serviceInsight): ?>
        <li><a class="text-decoration-underline" href="<?= e(url('/insights/' . rawurlencode($serviceInsight['slug']))) ?>"><?= e($serviceInsight['title']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>
