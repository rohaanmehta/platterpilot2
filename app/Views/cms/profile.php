<?php
$profile = $profile ?? [];
$pageTitle = 'Profile';
$activePage = 'profile';
?>
<section class="cms-page-heading">
    <div><p class="cms-eyebrow">ACCOUNT</p><h1>Profile</h1><p>Your sign-in details and account information.</p></div>
</section>
<section class="cms-panel cms-profile-panel">
    <div class="cms-profile-avatar"><?= esc(mb_strtoupper(mb_substr($profile['name'] ?? 'A', 0, 1, 'UTF-8'), 'UTF-8')) ?></div>
    <dl class="cms-profile-details">
        <div><dt>Name</dt><dd><?= esc($profile['name'] ?? '') ?></dd></div>
        <div><dt>Email</dt><dd><?= esc($profile['email'] ?? '') ?></dd></div>
        <div><dt>Phone</dt><dd><?= esc($profile['number'] ?? 'Not provided') ?></dd></div>
        <div><dt>Access</dt><dd>Administrator</dd></div>
    </dl>
</section>