<section class="content-panel">
    <div class="page-heading"><div><span class="eyebrow">ADMIN</span><h1><?= e($label) ?></h1></div><a class="button" href="<?= e(url("admin/$resource/create")) ?>">+ Thêm <?= e(mb_strtolower($label)) ?></a></div>
    <?php if($message=flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if($message=flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
    <div class="table-wrap"><table><thead><tr><th>ID</th><th>Tên</th><th>Slug</th><?php if($resource==='categories'): ?><th>Trạng thái</th><?php else: ?><th>Số bài</th><?php endif; ?><th>Thao tác</th></tr></thead><tbody>
    <?php foreach($items as $item): ?><tr><td><?= e($item['id']) ?></td><td><strong><?= e($item['name']) ?></strong></td><td><code><?= e($item['slug']) ?></code></td><td><?php if($resource==='categories'): ?><span class="status status-<?= strtolower(e($item['status'])) ?>"><?= e($item['status']) ?></span><?php else: ?><?= e($item['post_count']) ?><?php endif; ?></td><td class="actions"><a href="<?= e(url("admin/$resource/{$item['id']}/edit")) ?>">Sửa</a><form method="post" action="<?= e(url("admin/$resource/{$item['id']}/delete")) ?>" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')"><?= csrf_field() ?><button type="submit">Xóa</button></form></td></tr><?php endforeach; ?>
    <?php if(!$items): ?><tr><td colspan="5" class="empty">Chưa có dữ liệu.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
