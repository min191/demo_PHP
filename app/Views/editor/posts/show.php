<?php $formErrors=errors();$old=old_input(); ?>
<div class="review-layout">
    <article class="article-preview">
        <a href="<?= e(url('editor/posts/pending')) ?>">← Quay lại hàng đợi</a>
        <div class="article-meta"><span class="badge"><?= e($post['category']) ?></span><span>Tác giả: <?= e($post['author']) ?></span><span>Gửi lúc: <?= e(date('d/m/Y H:i',strtotime($post['updated_at']))) ?></span></div>
        <h1><?= e($post['title']) ?></h1><p class="article-summary"><?= e($post['summary']) ?></p>
        <?php if($post['thumbnail']):?><img class="review-thumbnail" src="<?= e(url('public/uploads/'.$post['thumbnail'])) ?>" alt="<?= e($post['title']) ?>"><?php endif;?>
        <div class="article-content"><?= nl2br(e(plain_text_content($post['content']))) ?></div>
        <?php if($post['tags']):?><div class="article-tags"><?php foreach($post['tags'] as $tag):?><span>#<?= e($tag) ?></span><?php endforeach;?></div><?php endif;?>
    </article>
    <aside class="review-actions">
        <span class="status status-pending">PENDING</span><h2>Quyết định biên tập</h2><p>Đọc kỹ nội dung trước khi xuất bản hoặc từ chối.</p>
        <form method="post" action="<?= e(url("editor/posts/{$post['id']}/approve")) ?>" onsubmit="return confirm('Xuất bản bài viết này?')"><?= csrf_field() ?><button class="button approve-button" type="submit">Duyệt & xuất bản</button></form>
        <hr><form method="post" action="<?= e(url("editor/posts/{$post['id']}/reject")) ?>"><?= csrf_field() ?><div class="form-group"><label for="rejection_reason">Lý do từ chối <span>*</span></label><textarea id="rejection_reason" name="rejection_reason" rows="5" maxlength="500" required><?= e($old['rejection_reason']??'') ?></textarea><?php if(isset($formErrors['rejection_reason'])):?><small class="field-error"><?= e($formErrors['rejection_reason']) ?></small><?php endif;?></div><button class="reject-button" type="submit">Từ chối bài</button></form>
    </aside>
</div>
