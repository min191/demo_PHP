<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\User;

final class AdminUserController extends Controller
{
    private const ROLES = ['ADMIN', 'EDITOR', 'AUTHOR'];
    private const STATUSES = ['ACTIVE', 'BLOCKED'];
    public function index(): void
    {
        $search = trim((string) ($_GET['q'] ?? ''));
        $role = (string) ($_GET['role'] ?? '');
        $status = (string) ($_GET['status'] ?? '');
        if (!in_array($role, self::ROLES, true))
            $role = '';
        if (!in_array($status, self::STATUSES, true))
            $status = '';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $this->view('admin.users.index', ['title' => 'Quản lý người dùng', 'paginator' => (new User())->paginate($page, 10, $search, $role, $status), 'filters' => ['q' => $search, 'role' => $role, 'status' => $status]]);
    }
    public function create(): void
    {
        $this->form();
    }
    public function edit(string $id): void
    {
        $user = (new User())->find((int) $id);
        if (!$user)
            $this->notFound();
        $this->form($user);
    }
    public function store(): never
    {
        $this->save();
    }
    public function update(string $id): never
    {
        $user = (new User())->find((int) $id);
        if (!$user)
            $this->notFound();
        $this->save((int) $id, $user);
    }
    public function destroy(string $id): never
    {
        $target = (new User())->find((int) $id);
        if (!$target)
            $this->notFound();
        if ((int) $target['id'] === Auth::id()) {
            flash('error', 'Bạn không thể xóa chính mình.');
            $this->redirect('admin/users');
        }
        $model = new User();
        if ($target['role'] === 'ADMIN' && $model->adminCount() <= 1) {
            flash('error', 'Không thể xóa Admin cuối cùng.');
            $this->redirect('admin/users');
        }
        if ($model->hasPosts((int) $id)) {
            flash('error', 'Không thể xóa người dùng đang sở hữu bài viết. Hãy khóa tài khoản thay thế.');
            $this->redirect('admin/users');
        }
        $model->delete((int) $id);
        flash('success', 'Đã xóa người dùng.');
        $this->redirect('admin/users');
    }
    private function form(?array $user = null): void
    {
        $this->view('admin.users.form', ['title' => ($user ? 'Sửa' : 'Thêm') . ' người dùng', 'user' => $user, 'roles' => self::ROLES, 'statuses' => self::STATUSES]);
    }
    private function save(?int $id = null, ?array $existing = null): never
    {
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $role = (string) ($_POST['role'] ?? 'AUTHOR');
        $status = (string) ($_POST['status'] ?? 'ACTIVE');
        $v = (new Validator())->required('full_name', $name, 'Họ tên không được để trống.')->max('full_name', $name, 100, 'Họ tên tối đa 100 ký tự.')->required('email', $email, 'Email không được để trống.')->email('email', $email, 'Email không đúng định dạng.')->max('email', $email, 150, 'Email tối đa 150 ký tự.')->in('role', $role, self::ROLES, 'Vai trò không hợp lệ.')->in('status', $status, self::STATUSES, 'Trạng thái không hợp lệ.');
        if (!$id)
            $v->required('password', $password, 'Mật khẩu không được để trống.');
        if ($password !== '')
            $v->min('password', $password, 6, 'Mật khẩu tối thiểu 6 ký tự.');
        $errors = $v->errors();
        $model = new User();
        if ($model->emailExists($email, $id))
            $errors['email'] = 'Email đã được sử dụng.';
        if ($id == Auth::id() && $status === 'BLOCKED')
            $errors['status'] = 'Bạn không thể tự khóa tài khoản.';
        if ($existing && $existing['role'] === 'ADMIN' && $role !== 'ADMIN' && $model->adminCount() <= 1)
            $errors['role'] = 'Hệ thống phải còn ít nhất một Admin.';
        if ($errors) {
            with_form_errors($errors, $_POST);
            $this->redirect('admin/users/' . ($id ? "$id/edit" : 'create'));
        }
        $data = ['full_name' => $name, 'email' => $email, 'role' => $role, 'status' => $status, 'password' => $password !== '' ? password_hash($password, PASSWORD_DEFAULT) : null];
        $id ? $model->update($id, $data) : $model->create($data);
        flash('success', $id ? 'Đã cập nhật người dùng.' : 'Đã tạo người dùng.');
        $this->redirect('admin/users');
    }
    private function notFound(): never
    {
        render_error(404, 'Không tìm thấy người dùng');
        exit;
    }
}
