<section class="content-panel">
    <div class="page-heading"><div><span class="eyebrow">EDITOR</span><h1>Bài chờ duyệt</h1><p><?= e(count($posts)) ?> bài cần xử lý</p></div><a href="<?= e(url('editor/dashboard')) ?>">← Dashboard</a></div>
    <?php if($message=flash('success')):?><div class="alert alert-success"><?= e($message) ?></div><?php endif;?>
    <div class="review-list"><?php foreach($posts as $post):?><article><div><span><?= e($post['category']) ?> · <?= e($post['author']) ?> · <?= e(date('d/m/Y H:i',strtotime($post['updated_at']))) ?></span><h3><?= e($post['title']) ?></h3><p><?= e($post['summary']) ?></p></div><a class="button button-outline" href="<?= e(url("editor/posts/{$post['id']}")) ?>">Preview & duyệt</a></article><?php endforeach;?><?php if(!$posts):?><p class="empty">Hàng đợi đang trống.</p><?php endif;?></div>
</section>
