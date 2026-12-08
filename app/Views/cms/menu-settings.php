<?php
$menus = $menus ?? [];
$selectedMenu = $selectedMenu ?? null;
$pageTitle = 'Menu Info';
$activePage = 'menu-settings';
?>
<section class="cms-page-heading">
    <div>
        <!-- <p class="cms-eyebrow">MENU CONFIGURATION</p> -->
        <h1>Menu Info</h1><p>Update the name, tagline, and currency shown on your digital menu.</p></div>
</section>

<section class="cms-panel cms-form-panel cms-settings-panel">
    <div class="cms-panel-heading"><div><p class="cms-eyebrow"><?= $selectedMenu !== null ? 'GENERAL' : 'GET STARTED' ?></p><h2><?= $selectedMenu !== null ? 'Public menu details' : 'Create your menu' ?></h2></div></div>
    <form class="cms-form-grid cms-settings-form" action="<?= site_url('cms/menu-settings/save') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="menu_id" value="<?= esc((string) ($selectedMenu['id'] ?? '')) ?>">
        <label class="cms-form-wide">Menu name<input name="menu_name" type="text" maxlength="100" value="<?= esc($selectedMenu['menu_name'] ?? '') ?>" required></label>
        <label class="cms-form-wide">Tagline<input name="tag_line" type="text" maxlength="255" value="<?= esc($selectedMenu['tag_line'] ?? '') ?>"></label>
        <label class="cms-form-wide">Menu logo path or URL<input name="menu_logo" type="text" maxlength="255" value="<?= esc($selectedMenu['menu_logo'] ?? '') ?>"></label>
        <label>Currency<select name="menu_currency" required>
            <option value="INR" selected>INR - Indian Rupee (₹)</option>
        </select></label>
        <!-- <p class="cms-settings-hint">INR is currently the only supported currency.</p> -->
        <div class="cms-form-actions"><button class="cms-button cms-button-primary" type="submit"><?= $selectedMenu !== null ? 'Save settings' : 'Create menu' ?></button></div>
    </form>
</section>