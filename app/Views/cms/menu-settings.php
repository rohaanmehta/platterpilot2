<?php
$menus = $menus ?? [];
$selectedMenu = $selectedMenu ?? null;
$logoPreviewUrl = '';
if (!empty($selectedMenu['menu_logo'])) {
    $logoPreviewUrl = filter_var($selectedMenu['menu_logo'], FILTER_VALIDATE_URL)
        ? $selectedMenu['menu_logo']
        : base_url(ltrim($selectedMenu['menu_logo'], '/'));
}
$bannerPreviewUrl = '';
if (!empty($selectedMenu['banner_img'])) {
    $bannerPreviewUrl = filter_var($selectedMenu['banner_img'], FILTER_VALIDATE_URL)
        ? $selectedMenu['banner_img']
        : base_url(ltrim($selectedMenu['banner_img'], '/'));
}
$pageTitle = 'Menu Info';
$activePage = 'menu-settings';
?>
<section class="cms-page-heading">
    <div>
        <!-- <p class="cms-eyebrow">MENU CONFIGURATION</p> -->
        <h1>Menu Info</h1>
        <p>Update the name, tagline, and currency shown on your digital menu.</p>
    </div>
</section>

<section class="cms-panel cms-form-panel cms-settings-panel">
    <div class="cms-panel-heading">
        <div style="display:none">
            <p class="cms-eyebrow"><?= $selectedMenu !== null ? 'GENERAL' : 'GET STARTED' ?></p>
            <h2><?= $selectedMenu !== null ? 'Public menu details' : 'Create your menu' ?></h2>
        </div>
    </div>
    <form class="cms-form-grid cms-settings-form" action="<?= site_url('cms/menu-settings/save') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="menu_id" value="<?= esc((string) ($selectedMenu['id'] ?? '')) ?>">
        <label class="cms-form-wide">Menu name<input name="menu_name" type="text" maxlength="100" value="<?= esc($selectedMenu['menu_name'] ?? '') ?>" required></label>
        <label class="cms-form-wide">Tagline<input name="tag_line" type="text" maxlength="255" value="<?= esc($selectedMenu['tag_line'] ?? '') ?>"></label>
        <label class="cms-form-wide">Google review link<input name="google_review_url" type="url" maxlength="2048" value="<?= esc($selectedMenu['google_review_url'] ?? '') ?>" placeholder="https://g.page/r/.../review"><small>Customers rating 4 or 5 stars will be sent to this Google review page.</small></label>

        <label class="cms-form-wide">Menu logo<input name="menu_logo_file" type="file" accept="image/jpeg,image/png,image/webp"><small>JPEG, PNG, or WebP. Maximum file size: 2 MB.</small></label>
        <?php if ($logoPreviewUrl !== '') { ?>
            <div class="cms-logo-preview cms-form-wide"><img src="<?= esc($logoPreviewUrl) ?>" alt="Current menu logo"><span>Current logo</span></div>
        <?php } ?>
        <label>Currency<select name="menu_currency" required>
                <option value="INR" selected>INR - Indian Rupee (₹)</option>
            </select></label>
        <label>Pure vegetarian menu?<select name="is_pure_veg" required>
                <option value="1" <?= (int) ($selectedMenu['is_pure_veg'] ?? 0) === 1 ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= (int) ($selectedMenu['is_pure_veg'] ?? 0) === 0 ? 'selected' : '' ?>>No</option>
            </select></label>
        <!-- <p class="cms-settings-hint">INR is currently the only supported currency.</p> -->
        <div class="cms-form-actions"><button class="cms-button cms-button-primary" type="submit"><?= $selectedMenu !== null ? 'Save settings' : 'Create menu' ?></button></div>
    </form>
</section>

<?php if ($selectedMenu !== null) { ?>
    <section class="cms-panel cms-form-panel cms-settings-panel">
        <div class="cms-panel-heading">
            <div>
                <p class="cms-eyebrow">MENU DISPLAY</p>
                <h2>Best Seller visibility</h2>
            </div>
        </div>
        <form class="cms-form-grid cms-settings-form" action="<?= site_url('cms/menu-settings/bestsellers') ?>" method="post">
            <?= csrf_field() ?>
            <label>Show Best Seller section<select name="bestseller_active" required>
                <option value="1" <?= (int) ($selectedMenu['bestseller_active'] ?? 0) === 1 ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= (int) ($selectedMenu['bestseller_active'] ?? 0) === 0 ? 'selected' : '' ?>>No</option>
            </select></label>
            <div class="cms-form-actions"><button class="cms-button cms-button-primary" type="submit">Save Best Seller settings</button></div>
        </form>
    </section>
<?php } ?>

<?php if ($selectedMenu !== null) { ?>
    <section class="cms-panel cms-form-panel cms-settings-panel">
        <div class="cms-panel-heading">
            <div>
                <p class="cms-eyebrow">MENU DISPLAY</p>
                <h2>Banner</h2>
            </div>
        </div>
        <form class="cms-form-grid cms-settings-form cms-banner-form" action="<?= site_url('cms/menu-settings/banner') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <label>Show banner<select name="banner_active" required>
                <option value="1" <?= (int) ($selectedMenu['banner_active'] ?? 0) === 1 ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= (int) ($selectedMenu['banner_active'] ?? 0) === 0 ? 'selected' : '' ?>>No</option>
            </select></label>
           
            <label class="cms-form-wide">Banner image<input name="banner_image_file" type="file" accept="image/jpeg,image/png,image/webp"><small>JPEG, PNG, or WebP. Maximum file size: 5 MB.</small></label>
             <?php if ($bannerPreviewUrl !== '') { ?>
                <div class="cms-banner-preview cms-form-wide"><img src="<?= esc($bannerPreviewUrl) ?>" alt="Current menu banner"><span>Current banner</span></div>
            <?php } ?>
            <?php for ($index = 1; $index <= 4; $index++) { ?>
                <label class="cms-form-wide">Banner description <?= $index ?><textarea name="banner_desc_<?= $index ?>" rows="2"><?= esc($selectedMenu['banner_desc_' . $index] ?? '') ?></textarea></label>
            <?php } ?>
            <div class="cms-form-actions"><button class="cms-button cms-button-primary" type="submit">Save Banner settings</button></div>
        </form>
    </section>
<?php } ?>