<?php $formErrors=errors();$old=old_input();$values=$old?:($item??[]); ?>
<section class="content-panel form-panel">
    <div class="page-heading"><div><span class="eyebrow">ADMIN</span><h1><?= e($title) ?></h1></div><a href="<?= e(url("admin/$resource")) ?>">← Quay lại</a></div>
    <form method="post" action="<?= e(url($item?"admin/$resource/{$item['id']}/update":"admin/$resource")) ?>"><?= csrf_field() ?>
        <div class="form-group"><label for="name">Tên <span>*</span></label><input id="name" name="name" value="<?= e($values['name']??'') ?>" required><?php if(isset($formErrors['name'])):?><small class="field-error"><?= e($formErrors['name']) ?></small><?php endif;?></div>
        <div class="form-group"><label for="slug">Slug</label><input id="slug" name="slug" value="<?= e($values['slug']??'') ?>" placeholder="Tự sinh nếu bỏ trống"><?php if(isset($formErrors['slug'])):?><small class="field-error"><?= e($formErrors['slug']) ?></small><?php endif;?></div>
        <?php if($resource==='categories'): ?><div class="form-group"><label for="description">Mô tả</label><textarea id="description" name="description" rows="4"><?= e($values['description']??'') ?></textarea></div><div class="form-group"><label for="status">Trạng thái</label><select id="status" name="status"><option value="ACTIVE"<?= selected($values['status']??'ACTIVE','ACTIVE') ?>>ACTIVE</option><option value="INACTIVE"<?= selected($values['status']??'','INACTIVE') ?>>INACTIVE</option></select></div><?php endif; ?>
        <button class="button submit-button" type="submit">Lưu <?= e(mb_strtolower($label)) ?></button>
    </form>
</section>
