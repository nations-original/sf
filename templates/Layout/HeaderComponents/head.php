<?php declare( strict_types=1 );

namespace PHP_SF\Templates\Layout\HeaderComponents;

use PHP_SF\System\Classes\Abstracts\AbstractView;
use PHP_SF\System\Router;

// @formatter:off
final class head extends AbstractView { public function show(): void { ?>
  <!--@formatter:on-->

  <!DOCTYPE html>
<html lang="<?= htmlspecialchars( DEFAULT_LOCALE, ENT_QUOTES, 'UTF-8' ) ?>">
  <head>
    <link rel="stylesheet" href="<?= htmlspecialchars( manifest_asset('app.css'), ENT_QUOTES, 'UTF-8' ) ?>">
    <?php if ( manifest_has('vendor.js') ): ?>
    <script type="text/javascript" src="<?= htmlspecialchars( manifest_asset('vendor.js'), ENT_QUOTES, 'UTF-8' ) ?>"></script>
    <?php endif; ?>
    <script type="text/javascript" src="<?= htmlspecialchars( manifest_asset('app.js'), ENT_QUOTES, 'UTF-8' ) ?>"></script>
    <script type="text/javascript" src="<?= asset('js/jquery-3.6.0.min.js') ?>"></script>
    <script type="text/javascript" src="<?= asset('js/bootstrap.min.js') ?>"></script>

    <title><?= htmlspecialchars( APPLICATION_NAME, ENT_QUOTES, 'UTF-8' ) ?></title>
    <!--    <link rel="shortcut icon" href="--><?php //= asset('images/favicon.gif') ?><!--">-->

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=3.0">

  </head>

<body class="container">
<span style="position: absolute; right: 0; top: 0; color: #fff; font-weight: bolder; padding: 7px;">v. <?= htmlspecialchars( (string) env( 'DEVELOPMENT_STAGE' ), ENT_QUOTES, 'UTF-8' ) ?></span>

<?php // JS string context: HTML entities are not decoded inside <script>, so the route name is JS-encoded, not HTML-escaped. ?>
<script>
  app.router.setCurrentRouteName(<?= json_encode( (string) Router::$currentRoute->name, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) ?>);
</script>

<!--@formatter:off-->
<?php } }
