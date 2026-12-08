<article class="web-hosting-page">
  <header class="web-hosting-hero">
    <p class="site-eyebrow"><span></span> PAPER MUG LAB / THE GROWTH SERIES</p>
    <h1>Affordable shared web hosting.</h1>
    <p>Start small and grow with Paper Mug Lab. Compare our current shared hosting plans, billing periods, and included features. Choose a plan to see the order details and applicable taxes before checkout.</p>
    <a class="btn btn-primary" href="#web-hosting-plans">Compare hosting plans</a>
  </header>

  <?php require BASE_PATH . '/app/Views/store/hosting-subscriptions.php'; ?>

  <section class="marketing-plans" aria-labelledby="hosting-comparison-title">
    <div class="marketing-section-heading">
      <div>
        <p class="site-eyebrow">THE GROWTH SERIES / FEATURE COMPARISON</p>
        <h2 id="hosting-comparison-title">Advanced hosting features.</h2>
        <p>Compare backup options, developer tools, security and resource tiers across our shared hosting packages.</p>
      </div>
    </div>
    <div class="table-responsive" tabindex="0" role="region" aria-labelledby="hosting-comparison-title">
      <table class="table table-bordered align-middle">
        <caption class="visually-hidden">Advanced features by shared hosting package</caption>
        <thead>
          <tr>
            <th scope="col">Feature</th>
            <?php foreach (['SPARK', 'IGNITE', 'ELEVATE', 'BEYOND'] as $package): ?>
              <th scope="col"><?= e($package) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ([
              ['Automated backups', 'Weekly', 'Daily', 'Daily', 'Daily'],
              ['Backup retention', '7 days', '7 days', '14 days', '30 days'],
              ['WordPress staging', 'Not included', 'Yes', 'Yes', 'Yes'],
              ['Git deployment', 'Not included', 'Yes', 'Yes', 'Yes'],
              ['Cron jobs', 'Yes', 'Yes', 'Yes', 'Yes'],
              ['Composer support', 'Yes', 'Yes', 'Yes', 'Yes'],
              ['Malware protection', 'Yes', 'Yes', 'Yes', 'Yes'],
              ['CPU allocation', 'Basic', 'Enhanced', 'Advanced', 'Maximum'],
          ] as $values): $feature = array_shift($values); ?>
            <tr>
              <th scope="row"><?= e($feature) ?></th>
              <?php foreach ($values as $value): ?>
                <td><?= e($value) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="web-hosting-help" aria-labelledby="web-hosting-help-title">
    <div class="web-hosting-help-copy">
      <p class="site-eyebrow">NEED A DIFFERENT SETUP?</p>
      <h2 id="web-hosting-help-title">Need pay-as-you-go cloud servers?</h2>
      <p>For applications that need cloud infrastructure, tell us about your workload. We can discuss pay-as-you-go cloud servers, resource requirements and pricing.</p>
    </div>
    <div class="web-hosting-help-card">
      <p class="web-hosting-help-card-title">A few details help us guide you:</p>
      <ul>
        <li>What kind of website you’re building</li>
        <li>Whether you need email or server support</li>
        <li>What you’re looking to get done</li>
      </ul>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Talk to our team <span aria-hidden="true">&rarr;</span></a>
    </div>
  </section>
</article>
