<?php
$menus = $menus ?? [];
$categories = $categories ?? [];
$products = $products ?? [];
$editing = $editing ?? null;
$pageTitle = 'Products';
$activePage = 'products';
$formValues = $editing ?? [];
$productImagePreviewUrl = '';
if (!empty($formValues['product_image'])) {
    $productImagePreviewUrl = preg_match('#^https?://#i', $formValues['product_image'])
        ? $formValues['product_image']
        : base_url(ltrim($formValues['product_image'], '/'));
}
?>
<section class="cms-page-heading cms-page-heading-row">
    <div>
        <p class="cms-eyebrow">MENU CONTENT</p>
        <h1>Products</h1>
        <p>Add and maintain dishes across your menus.</p>
    </div>
    <span class="cms-item-total"><?= count($products) ?> products</span>
</section>

<?php if ($menus === []) { ?>
    <section class="cms-empty-state"><span class="cms-empty-icon" aria-hidden="true">▤</span>
        <h2>No menu is linked to this account</h2>
        <p>Products can be managed once you have a menu assigned to your account.</p>
    </section>
<?php } else { ?>
    <section class="cms-panel cms-form-panel" id="product-form">
        <div class="cms-panel-heading">
            <div>
                <p class="cms-eyebrow"><?= $editing ? 'UPDATE ITEM' : 'NEW ITEM' ?></p>
                <h2><?= $editing ? 'Edit product' : 'Add a product' ?></h2>
            </div><?php if ($editing) { ?><a class="cms-text-link" href="<?= site_url('cms/products') ?>">Cancel edit</a><?php } ?>
        </div>
        <form class="cms-form-grid" action="<?= site_url('cms/products/save') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= esc((string) ($formValues['id'] ?? '')) ?>">
            <label class="cms-form-wide">Product name<input name="product_name" type="text" maxlength="150" value="<?= esc($formValues['product_name'] ?? '') ?>" required></label>
            <label>Category<select name="category_id" required data-category-select>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= esc((string) $category['id']) ?>" data-menu-id="<?= esc((string) $category['menu_id']) ?>" <?= (string) ($formValues['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= esc($category['menu_categories']) ?></option>
                    <?php } ?>
                </select></label>
            <label>Price<input name="product_price" type="text" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?= esc((string) ($formValues['product_price'] ?? '')) ?>" required></label>
            <label class="cms-form-wide">Description<textarea name="product_description" rows="3"><?= esc($formValues['product_description'] ?? '') ?></textarea></label>
            <?php if ($productImagePreviewUrl !== '') { ?>
                <div class="cms-product-image-preview cms-form-wide"><img src="<?= esc($productImagePreviewUrl) ?>" alt="Current product image"><span>Current image</span></div>
            <?php } ?>
            <label class="cms-form-wide">Product image<input name="product_image_file" type="file" accept="image/jpeg,image/png,image/webp"><small>JPEG, PNG, or WebP. Maximum file size: 2 MB.</small></label>
            <label>Visible on menu<select name="is_visible" required>
                    <option value="1" <?= !$editing || (int) ($formValues['is_visible'] ?? 1) === 1 ? 'selected' : '' ?>>Yes</option>
                    <option value="0" <?= $editing && (int) ($formValues['is_visible'] ?? 1) === 0 ? 'selected' : '' ?>>No</option>
                </select></label>
            <label>Meal type<select name="meal_type" required>
                <option value="0" <?= (int) ($formValues['is_nonveg'] ?? 0) === 0 ? 'selected' : '' ?>>Veg</option>
                <option value="1" <?= (int) ($formValues['is_nonveg'] ?? 0) === 1 ? 'selected' : '' ?>>Non-veg</option>
                <option value="2" <?= (int) ($formValues['is_nonveg'] ?? 0) === 2 ? 'selected' : '' ?>>Both</option>
            </select></label>
            <div class="cms-check-group">
                <label class="cms-checkbox"><input type="checkbox" name="best_seller" value="1" <?= !empty($formValues) && (int) ($formValues['best_seller'] ?? 0) === 1 ? 'checked' : '' ?>> Include in Best Seller section</label>
            </div>
            <div class="cms-form-actions"><button class="cms-button cms-button-primary" type="submit"><?= $editing ? 'Save changes' : 'Add product' ?></button></div>
        </form>
    </section>

    <section class="cms-panel cms-table-panel">
        <div class="cms-panel-heading">
            <div>
                <p class="cms-eyebrow">YOUR MENU ITEMS</p>
                <h2>All products</h2>
            </div>
        </div>
        <?php if ($products === []) { ?>
            <p class="cms-table-empty">No products yet. Add the first one above.</p>
        <?php } else { ?>
            <div class="cms-table-scroll">
                <table class="cms-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Menu</th>
                            <th>Price</th>
                            <th>Meal type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product) { ?>
                            <tr>
                                <td><strong><?= esc($product['product_name']) ?></strong><?php if ((int) $product['best_seller'] === 1) { ?><small class="cms-row-tag">Bestseller</small><?php } ?></td>
                                <td><?= esc($product['category_name'] ?? 'Uncategorized') ?></td>
                                <td><?= esc($product['menu_name']) ?></td>
                                <td><?= esc((string) $product['product_price']) ?></td>
                                <td><?= (int) $product['is_nonveg'] === 2 ? 'Both' : ((int) $product['is_nonveg'] === 1 ? 'Non-veg' : 'Veg') ?></td>
                                <td><span class="cms-status <?= (int) $product['is_visible'] === 1 ? 'is-visible' : 'is-hidden' ?>"><?= (int) $product['is_visible'] === 1 ? 'Visible' : 'Hidden' ?></span></td>
                                <td>
                                    <div class="cms-row-actions"><a class="cms-action-link" href="<?= site_url('cms/products?edit=' . $product['id']) ?>#product-form">Edit</a>
                                        <form action="<?= site_url('cms/products/delete/' . $product['id']) ?>" method="post" onsubmit="return confirm('Delete this product?')"><?= csrf_field() ?><button class="cms-action-link cms-delete-link" type="submit">Delete</button></form>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </section>
<?php } ?>