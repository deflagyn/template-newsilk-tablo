<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.newsilk_tablo
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

$app = Factory::getApplication();
$doc = $app->getDocument();
$templateParams = $app->getTemplate(true)->params;
$option = $app->input->getCmd('option', '');

$menu = $app->getMenu();
$active = $menu->getActive();
$default = $menu->getDefault($this->language);
$isHome = $active && $default && (int) $active->id === (int) $default->id;

$brand = $templateParams->get('brand', 'NEW SILK ROAD BRICS+');
$showFooter = (bool) $templateParams->get('showFooter', 1);
$templateBase = rtrim($this->baseurl, '/') . '/templates/' . $this->template;

HTMLHelper::_('bootstrap.loadCss', false, $doc->direction);

$wa = $doc->getWebAssetManager();
$wa->useStyle('template.newsilk_tablo.base')
    ->useScript('template.newsilk_tablo.base');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
    <jdoc:include type="metas" />
    <jdoc:include type="styles" />
    <jdoc:include type="scripts" />
</head>
<body class="site <?php echo $isHome ? 'is-home' : 'is-inner'; ?> <?php echo htmlspecialchars($option, ENT_QUOTES, 'UTF-8'); ?>" data-template-base="<?php echo htmlspecialchars($templateBase, ENT_QUOTES, 'UTF-8'); ?>">
<div class="ns-app-bg" aria-hidden="true"></div>
<header class="ns-header">
    <div class="container ns-header__inner">
        <div class="ns-brand"><?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?></div>
        <button class="ns-menu-toggle" type="button" aria-expanded="false" aria-controls="ns-main-menu">
            <span></span><span></span><span></span>
            <span class="visually-hidden">Toggle navigation</span>
        </button>
        <nav id="ns-main-menu" class="ns-nav" aria-label="Main navigation">
            <jdoc:include type="modules" name="menu" style="none" />
        </nav>
    </div>
    <div class="container">
        <jdoc:include type="modules" name="topbar" style="none" />
    </div>
</header>

<main class="ns-main">
    <?php if ($isHome) : ?>
        <section class="container ns-hero">
            <div class="ns-kicker">GLOBAL BRICS+ TRADE INFRASTRUCTURE</div>
            <div class="ns-hero__grid">
                <div class="ns-hero__content">
                    <jdoc:include type="modules" name="banner" style="none" />
                    <jdoc:include type="message" />
                    <jdoc:include type="component" />
                </div>
                <aside class="ns-hero__aside">
                    <jdoc:include type="modules" name="sidebar-right" style="card" />
                </aside>
            </div>
            <section class="ns-console" aria-label="Corridor Operations ConsoleLive">
                <div class="ns-console__head">
                    <h2>Corridor Operations ConsoleLive</h2>
                    <span class="ns-console__pulse">LIVE</span>
                </div>
                <div class="ns-console__ticker" id="ns-console-ticker"></div>
                <div class="ns-console__grid">
                    <div class="ns-board">
                        <div class="ns-board__title">Fleet Board</div>
                        <table>
                            <thead>
                                <tr><th>ID</th><th>Route</th><th>Status</th><th>ETA</th><th>Δ</th></tr>
                            </thead>
                            <tbody id="ns-flow-board"></tbody>
                        </table>
                    </div>
                    <div class="ns-board">
                        <div class="ns-board__title">Cargo board</div>
                        <table>
                            <thead>
                                <tr><th>Ref</th><th>Cargo</th><th>Priority</th><th>Terminal</th><th>Update</th></tr>
                            </thead>
                            <tbody id="ns-cargo-board"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <div class="ns-feature-cards">
                <jdoc:include type="modules" name="bottom-a" style="card" />
                <jdoc:include type="modules" name="bottom-b" style="card" />
            </div>
        </section>
    <?php else : ?>
        <section class="container ns-inner-layout">
            <aside class="ns-inner-layout__left">
                <jdoc:include type="modules" name="sidebar-left" style="card" />
            </aside>
            <div class="ns-inner-layout__content">
                <jdoc:include type="message" />
                <jdoc:include type="component" />
            </div>
            <aside class="ns-inner-layout__right">
                <jdoc:include type="modules" name="sidebar-right" style="card" />
            </aside>
        </section>
    <?php endif; ?>
</main>

<?php if ($showFooter) : ?>
<footer class="ns-footer">
    <div class="container">
        <jdoc:include type="modules" name="footer" style="none" />
    </div>
</footer>
<?php endif; ?>
</body>
</html>
