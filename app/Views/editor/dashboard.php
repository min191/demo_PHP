<section class="editor-dashboard">
    <div class="page-heading"><div><span class="eyebrow">EDITOR</span><h1>Trung tâm biên tập</h1><p>Kiểm tra và xử lý các bài viết đang chờ duyệt.</p></div><a class="button" href="<?= e(url('editor/posts/pending')) ?>">Mở hàng đợi</a></div>
    <?php if($message=flash('success')):?><div class="alert alert-success"><?= e($message) ?></div><?php endif;?>
    <article class="editor-queue-card"><span>Bài đang chờ duyệt</span><strong><?= e($pendingCount) ?></strong><small>Ưu tiên bài gửi sớm nhất</small></article>
    <section class="content-panel"><div class="page-heading"><h2>Cần xử lý</h2><a href="<?= e(url('editor/posts/pending')) ?>">Xem tất cả →</a></div><div class="review-list"><?php foreach($pendingPosts as $post):?><article><div><span><?= e($post['category']) ?> · <?= e($post['author']) ?></span><h3><?= e($post['title']) ?></h3><p><?= e($post['summary']) ?></p></div><a class="button button-outline" href="<?= e(url("editor/posts/{$post['id']}")) ?>">Xem bài</a></article><?php endforeach;?><?php if(!$pendingPosts):?><p class="empty">Không có bài viết nào đang chờ duyệt.</p><?php endif;?></div></section>
</section>
