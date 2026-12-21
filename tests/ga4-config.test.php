<?php
declare(strict_types=1);
require __DIR__ . '/../app/Core/Env.php';
$keys = ['APP_PROFILE', 'APP_ENV', 'APP_URL', 'GA_MEASUREMENT_ID', 'APP_ENV_LOCAL', 'APP_ENV_PRODUCTION',
    'APP_URL_LOCAL', 'APP_URL_PRODUCTION', 'GA_MEASUREMENT_ID_LOCAL', 'GA_MEASUREMENT_ID_PRODUCTION'];
function checkConfig(array $vars, string $want): void
{
    global $keys;
    foreach ($keys as $key) {
        unset($_ENV[$key]);
        putenv($key);
    }
    foreach ($vars as $key => $value) { putenv($key . '=' . $value); }
    $config = require __DIR__ . '/../config/app.php';
    if ($config['analytics_id'] !== $want) {
        throw new RuntimeException('Unexpected GA4 setting: ' . $config['analytics_id']);
    }
}
checkConfig(['APP_PROFILE'=>'production','APP_URL_PRODUCTION'=>'https://papermuglab.com'], 'G-1L6296CN7E');
checkConfig(['APP_PROFILE'=>'production','APP_URL_PRODUCTION'=>'https://www.papermuglab.com','GA_MEASUREMENT_ID_PRODUCTION'=>''], 'G-1L6296CN7E');
checkConfig(['APP_PROFILE'=>'production','GA_MEASUREMENT_ID_PRODUCTION'=>'G-OVERRIDE'], 'G-OVERRIDE');
checkConfig(['APP_PROFILE'=>'production','GA_MEASUREMENT_ID_PRODUCTION'=>'off'], 'off');
checkConfig(['APP_PROFILE'=>'local','APP_ENV_LOCAL'=>'local','APP_URL_LOCAL'=>'http://localhost'], '');
checkConfig(['APP_PROFILE'=>'local','APP_URL_LOCAL'=>'https://papermuglab.com'], '');
checkConfig(['APP_PROFILE'=>'production','APP_URL_PRODUCTION'=>'https://staging.example.com'], '');
checkConfig(['APP_PROFILE'=>'local','GA_MEASUREMENT_ID_LOCAL'=>'G-TEST'], 'G-TEST');
echo "GA4 production default, overrides, disablement and local/staging isolation passed.\n";
