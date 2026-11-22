<div class="ecommerce-page">
  <section class="ecommerce-hero">
    <div class="ecommerce-hero-copy">
      <p class="site-eyebrow"><span></span> ECOMMERCE DEVELOPMENT</p>
      <h1>Build a store<br><em>made to sell.</em></h1>
      <p class="ecommerce-hero-description">We develop fast, secure eCommerce websites and applications that turn product discovery into confident purchases and simplify operations behind every order.</p>
      <div class="store-hero-actions">
        <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Discuss an eCommerce project</a>
        <a class="store-text-link" href="#ecommerce-services">Explore eCommerce services <span aria-hidden="true">&darr;</span></a>
      </div>
    </div>
    <aside class="ecommerce-system" aria-label="eCommerce operations overview">
      <div class="ecommerce-system-header"><span>STORE / LIVE</span><small><i></i> ONLINE</small></div>
      <div class="ecommerce-products" aria-hidden="true">
        <div><span></span><strong>Product</strong><small>IN STOCK</small></div>
        <div><span></span><strong>Order</strong><small>PROCESSING</small></div>
        <div><span></span><strong>Customer</strong><small>ACTIVE</small></div>
      </div>
      <div class="ecommerce-system-footer"><span>TODAY’S ORDERS</span><strong>128</strong></div>
    </aside>
  </section>

  <section class="ecommerce-intro">
    <p class="site-eyebrow">COMMERCE, END TO END</p>
    <h2>From product view<br><em>to confirmed order.</em></h2>
    <p>Build a connected shopping experience for customers and practical tools for the teams managing products, orders and fulfillment.</p>
  </section>

  <section class="ecommerce-services" id="ecommerce-services">
    <div class="ecommerce-services-heading">
      <div>
        <p class="site-eyebrow"><span></span> ECOMMERCE DEVELOPMENT SERVICES</p>
        <h2>Everything behind<br>the checkout.</h2>
      </div>
      <p>Custom store experiences and operational systems designed around your catalog, customers and fulfillment process.</p>
    </div>
    <div class="ecommerce-services-grid">
      <?php foreach ([
          ['01', 'STORE', 'Custom Storefronts', 'Responsive product browsing, catalogs, search, filters, collections and conversion-focused product experiences.'],
          ['02', 'CART', 'Cart & Checkout', 'Fast, clear checkout flows with address capture, discounts, tax, delivery choices and payment handoffs.'],
          ['03', 'PAY', 'Payment Integration', 'Connect gateways, refunds, transaction records, secure callbacks and order payment states.'],
          ['04', 'STOCK', 'Inventory Management', 'Track stock, variants, reservations, low-stock states and updates across locations or sales channels.'],
          ['05', 'ORDER', 'Order Management', 'Manage purchases, statuses, fulfillment, cancellations, returns and customer notifications.'],
          ['06', 'SHIP', 'Shipping & Delivery', 'Support rates, shipping providers, labels, tracking, delivery zones and post-purchase updates.'],
          ['07', 'MARKET', 'Marketplace Development', 'Build seller onboarding, listings, commissions, payouts, vendor administration and buyer workflows.'],
          ['08', 'SYSTEM', 'ERP & Platform Integrations', 'Connect your store with accounting, CRM, inventory, fulfillment, marketing and third-party systems.'],
      ] as [$number, $label, $title, $description]): ?>
        <article class="ecommerce-service-card">
          <div class="ecommerce-service-meta"><span><?= e($number) ?></span><span><?= e($label) ?></span></div>
          <h3><?= e($title) ?></h3>
          <p><?= e($description) ?></p>
          <a href="<?= e(url('/lets-discuss')) ?>">Discuss this service</a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="ecommerce-flow">
    <div class="ecommerce-flow-heading">
      <p class="site-eyebrow">CONNECTED COMMERCE</p>
      <h2>Every order.<br><em>Every operation.</em></h2>
    </div>
    <ol>
      <?php foreach ([
          ['Discover', 'Customers find products quickly'],
          ['Purchase', 'Checkout is clear and secure'],
          ['Process', 'Orders reach the right teams'],
          ['Fulfill', 'Shipping and delivery stay visible'],
          ['Improve', 'Sales and behavior inform growth'],
      ] as $index => [$title, $description]): ?>
        <li><span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="ecommerce-closing">
    <div>
      <p class="site-eyebrow">BUILD YOUR STORE</p>
      <h2>Make every purchase<br><em>work better.</em></h2>
    </div>
    <div>
      <p>Tell us what you sell, how fulfillment works and what your customers need from the buying experience.</p>
      <a class="btn btn-primary" href="<?= e(url('/lets-discuss')) ?>">Let’s Discuss</a>
    </div>
  </section>
</div>
