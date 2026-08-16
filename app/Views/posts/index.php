<?php use App\Core\PostWorkflow; ?>
<section class="content-panel">
    <div class="page-heading"><div><span class="eyebrow">CONTENT</span><h1>Bài viết</h1></div><a class="button" href="<?= e(url("$prefix/create")) ?>">+ Viết bài</a></div>
    <?php if($message=flash('success')):?><div class="alert alert-success"><?= e($message) ?></div><?php endif;?>
    <div class="table-wrap"><table><thead><tr><th>Tiêu đề</th><th>Chuyên mục</th><?php if(auth()['role']==='ADMIN'):?><th>Tác giả</th><?php endif;?><th>Trạng thái</th><th>Cập nhật</th><th>Thao tác</th></tr></thead><tbody>
    <?php foreach($posts as $post): $canAuthorAct=PostWorkflow::authorCanEdit($post['status']); ?>
        <tr><td><strong><?= e($post['title']) ?></strong><br><code><?= e($post['slug']) ?></code><?php if($post['status']==='REJECTED'&&!empty($post['rejection_reason'])):?><small class="rejection-reason">Lý do: <?= e($post['rejection_reason']) ?></small><?php endif;?></td><td><?= e($post['category']) ?></td><?php if(auth()['role']==='ADMIN'):?><td><?= e($post['author']) ?></td><?php endif;?><td><span class="status status-<?= strtolower(e($post['status'])) ?>"><?= e($post['status']) ?></span></td><td><?= e(date('d/m/Y H:i',strtotime($post['updated_at']))) ?></td>
        <td class="actions"><?php if(auth()['role']==='ADMIN'||$canAuthorAct):?><a href="<?= e(url("$prefix/{$post['id']}/edit")) ?>">Sửa</a><form method="post" action="<?= e(url("$prefix/{$post['id']}/delete")) ?>" onsubmit="return confirm('Xóa bài viết này?')"><?= csrf_field() ?><button type="submit">Xóa</button></form><?php endif;?><?php if(auth()['role']==='AUTHOR'&&$canAuthorAct):?><form method="post" action="<?= e(url("author/posts/{$post['id']}/submit")) ?>" onsubmit="return confirm('Gửi bài sang biên tập viên duyệt?')"><?= csrf_field() ?><button class="submit-review" type="submit">Gửi duyệt</button></form><?php endif;?></td></tr>
    <?php endforeach;?>
    <?php if(!$posts):?><tr><td colspan="6" class="empty">Chưa có bài viết.</td></tr><?php endif;?></tbody></table></div>
</section>
