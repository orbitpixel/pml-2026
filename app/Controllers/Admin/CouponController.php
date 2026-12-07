<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\{Auth, Controller, Validator};
use App\Models\Coupon;
use App\Services\ActivityLog;

final class CouponController extends Controller
{
    public function index(): void
    {
        $this->view('admin/coupons', ['title' => 'Coupons', 'nav' => 'coupons', 'coupons' => Coupon::all()], 'admin');
    }

    public function store(): void
    {
        $code = strtoupper($this->post('code'));
        $type = $this->post('discount_type');
        $value = $this->post('discount_value');
        $errors = [];
        if (!preg_match('/\A[A-Z0-9][A-Z0-9_-]{2,31}\z/', $code)) { $errors['code'] = 'Use 3 to 32 letters, numbers, hyphens, or underscores.'; }
        if (!in_array($type, ['percentage', 'fixed'], true)) { $errors['discount_type'] = 'Choose a discount type.'; }
        if (!Validator::money($value)) { $errors['discount_value'] = 'Enter a positive amount with up to 2 decimals.'; }
        elseif ($type === 'percentage' && (float) $value > 99.99) { $errors['discount_value'] = 'Percentage must be 99.99 or less.'; }
        if (!$errors && Coupon::exists($code)) { $errors['code'] = 'That coupon code already exists.'; }
        if ($errors) { set_errors($errors); $this->remember(); redirect('/admin/coupons'); }

        $id = Coupon::create($code, $type, number_format((float) $value, 2, '.', ''));
        if (!$id) { set_errors(['code' => 'That coupon code already exists.']); $this->remember(); redirect('/admin/coupons'); }
        ActivityLog::log(Auth::id(), "coupon {$code} created");
        flash('success', 'Coupon created.');
        redirect('/admin/coupons');
    }

    public function toggle(string $id): void
    {
        $coupon = Coupon::find((int) $id) ?? abort(404);
        $status = $coupon['status'] === 'active' ? 'inactive' : 'active';
        Coupon::setStatus((int) $coupon['id'], $status);
        ActivityLog::log(Auth::id(), "coupon {$coupon['code']} {$status}");
        flash('success', 'Coupon ' . ($status === 'active' ? 'activated' : 'deactivated') . '.');
        redirect('/admin/coupons');
    }

    public function delete(string $id): void
    {
        $coupon = Coupon::find((int) $id) ?? abort(404);
        if (!Coupon::delete((int) $coupon['id'])) { abort(500, 'The coupon could not be deleted. Please try again.'); }
        ActivityLog::log(Auth::id(), "coupon {$coupon['code']} deleted");
        flash('success', 'Coupon deleted. Existing orders and invoices remain unchanged.');
        redirect('/admin/coupons');
    }
}
