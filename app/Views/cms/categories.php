<?php
$menus = $menus ?? [];
$categories = $categories ?? [];
$editing = $editing ?? null;
$pageTitle = 'Categories';
$activePage = 'categories';
$formValues = $editing ?? [];
?>
<section class="cms-page-heading cms-page-heading-row">
    <div><p class="cms-eyebrow">MENU STRUCTURE</p><h1>Categories</h1><p>Group products into clear sections on your menu.</p></div>
    <span class="cms-item-total"><?= count($categories) ?> categories</span>
</section>

<?php if ($menus === []) { ?>
    <section class="cms-empty-state"><span class="cms-empty-icon" aria-hidden="true">▦</span><h2>No menu is linked to this account</h2><p>Categories can be managed once you have a menu assigned to your account.</p></section>
<?php } else { ?>
    <section class="cms-panel cms-form-panel" id="category-form">
        <div class="cms-panel-heading"><div><p class="cms-eyebrow"><?= $editing ? 'UPDATE SECTION' : 'NEW SECTION' ?></p><h2><?= $editing ? 'Edit category' : 'Add a category' ?></h2></div><?php if ($editing) { ?><a class="cms-text-link" href="<?= site_url('cms/categories') ?>">Cancel edit</a><?php } ?></div>
        <form class="cms-form-grid cms-category-form" action="<?= site_url('cms/categories/save') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= esc((string) ($formValues['id'] ?? '')) ?>">
            <label>Category name<input name="menu_categories" type="text" maxlength="100" value="<?= esc($formValues['menu_categories'] ?? '') ?>" required></label>
            <label>Visible<select name="category_visibility" required>
                <option value="1" <?= (string) ($formValues['category_visibility'] ?? '1') === '1' ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= (string) ($formValues['category_visibility'] ?? '1') === '0' ? 'selected' : '' ?>>No</option>
            </select></label>
            <div class="cms-form-actions"><button class="cms-button cms-button-primary" type="submit"><?= $editing ? 'Save changes' : 'Add category' ?></button></div>
        </form>
    </section>

    <section class="cms-panel cms-table-panel">
        <div class="cms-panel-heading"><div><p class="cms-eyebrow">YOUR MENU SECTIONS</p><h2>All categories</h2></div></div>
        <?php if ($categories === []) { ?>
            <p class="cms-table-empty">No categories yet. Add the first one above.</p>
        <?php } else { ?>
            <div class="cms-table-scroll"><table class="cms-table">
                <thead><tr><th>Category</th><th>Visible</th><th>Products</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($categories as $category) { ?>
                        <tr>
                            <td><strong><?= esc($category['menu_categories']) ?></strong></td>
                            <td><span class="cms-status <?= (int) $category['category_visibility'] === 1 ? 'is-visible' : 'is-hidden' ?>"><?= (int) $category['category_visibility'] === 1 ? 'Yes' : 'No' ?></span></td>
                            <td><?= esc((string) $category['product_count']) ?></td>
                            <td><div class="cms-row-actions"><a class="cms-action-link" href="<?= site_url('cms/categories?edit=' . $category['id']) ?>#category-form">Edit</a><form action="<?= site_url('cms/categories/delete/' . $category['id']) ?>" method="post" onsubmit="return confirm('Delete this category? Categories with products cannot be deleted.')"><?= csrf_field() ?><button class="cms-action-link cms-delete-link" type="submit">Delete</button></form></div></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table></div>
        <?php } ?>
    </section>
<?php } ?>