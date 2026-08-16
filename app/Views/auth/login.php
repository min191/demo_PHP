<?php $formErrors=errors();$old=old_input(); ?>
<div class="auth-layout"><section class="auth-card">
    <a class="auth-brand" href="<?= e(url()) ?>"><b>H</b><span><strong>HNMU NEWS</strong><small>TIN TỨC 24/7</small></span></a>
    <div class="auth-intro"><h1>Đăng nhập</h1><p>Nhập tài khoản của bạn để truy cập hệ thống</p></div>
    <?php if($message=flash('error')):?><div class="alert alert-danger"><?= e($message) ?></div><?php endif;?>
    <form method="post" action="<?= e(url('login')) ?>" novalidate><?= csrf_field() ?>
        <div class="form-group"><label for="email">Địa chỉ Email</label><input id="email" name="email" type="email" value="<?= e($old['email']??'') ?>" placeholder="example@hnmu.edu.vn" autocomplete="email" required><?php if(isset($formErrors['email'])):?><small class="field-error"><?= e($formErrors['email']) ?></small><?php endif;?></div>
        <div class="form-group"><label for="password">Mật khẩu</label><input id="password" name="password" type="password" placeholder="••••••••" autocomplete="current-password" required><?php if(isset($formErrors['password'])):?><small class="field-error"><?= e($formErrors['password']) ?></small><?php endif;?></div>
        <div class="auth-options"><label><input type="checkbox" name="remember" value="1"> Ghi nhớ</label><a href="mailto:admin@hnmu.edu.vn">Quên mật khẩu?</a></div>
        <button class="button submit-button" type="submit">Đăng nhập</button>
    </form>
    <a class="auth-back" href="<?= e(url()) ?>">← Quay lại <strong>trang chủ</strong></a>
</section><aside class="auth-help"><span>TRANG ĐĂNG NHẬP AN TOÀN</span><h2>Hệ thống quản lý HNMU News</h2><p>Sử dụng tài khoản được cấp để viết bài, kiểm duyệt và quản trị nội dung.</p><ul><li>Thông tin đăng nhập được bảo vệ.</li><li>Phân quyền theo vai trò Admin, Editor và Author.</li><li>Liên hệ quản trị viên nếu tài khoản bị khóa.</li></ul></aside></div>
