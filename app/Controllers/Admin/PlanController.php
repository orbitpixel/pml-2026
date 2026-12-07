<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\{Controller, Paginator};
use App\Models\Plan;
use App\Services\ActivityLog;
use App\Core\Auth;

final class PlanController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($_GET['q'] ?? '')); $status = (string) ($_GET['status'] ?? '');
        $pg = new Paginator(Plan::count($q, $status), $this->page(), 10);
        $this->view('admin/plans/index', ['title' => 'Plans', 'nav' => 'plans', 'plans' => Plan::search($q, $status, $pg->perPage, $pg->offset), 'pg' => $pg, 'q' => $q, 'status' => $status], 'admin');
    }

    public function create(): void
    {
        $this->view('admin/plans/form', ['title' => 'Add plan', 'nav' => 'plans', 'plan' => null], 'admin');
    }

    public function store(): void
    {
        [$d, $err] = $this->validated();
        if ($err) { set_errors($err); $this->remember(); redirect('/admin/plans/create'); }
        $id = Plan::create($d);
        ActivityLog::log(Auth::id(), "plan #{$id} created");
        flash('success', 'Plan created.');
        redirect('/admin/plans');
    }

    public function edit(string $id): void
    {
        $plan = Plan::find((int) $id) ?? abort(404);
        $this->view('admin/plans/form', ['title' => 'Edit plan', 'nav' => 'plans', 'plan' => $plan], 'admin');
    }

    public function update(string $id): void
    {
        $plan = Plan::find((int) $id) ?? abort(404);
        [$d, $err] = $this->validated();
        if ($err) { set_errors($err); $this->remember(); redirect('/admin/plans/' . $plan['id'] . '/edit'); }
        Plan::update((int) $plan['id'], $d);     // price changes affect future purchases only: old orders hold their own snapshot
        ActivityLog::log(Auth::id(), "plan #{$plan['id']} updated");
        flash('success', 'Plan updated. Price changes apply to future purchases only.');
        redirect('/admin/plans');
    }

    public function toggle(string $id): void
    {
        $plan = Plan::find((int) $id) ?? abort(404);
        Plan::setStatus((int) $plan['id'], $plan['status'] === 'active' ? 'inactive' : 'active');
        flash('success', 'Plan ' . ($plan['status'] === 'active' ? 'deactivated' : 'activated') . '.');
        redirect('/admin/plans');
    }

    public function delete(string $id): void
    {
        $plan = Plan::find((int) $id) ?? abort(404);
        if (Plan::hasPurchases((int) $plan['id'])) { flash('danger', 'This plan has purchases and cannot be deleted. Deactivate it instead.'); redirect('/admin/plans'); }
        Plan::delete((int) $plan['id']);
        ActivityLog::log(Auth::id(), "plan #{$plan['id']} deleted");
        flash('success', 'Plan deleted.');
        redirect('/admin/plans');
    }

    private function validated(): array
    {
        $d = ['name' => $this->post('name'), 'description' => $this->post('description'), 'features' => trim((string) ($_POST['features'] ?? '')),
              'price' => $this->post('price'), 'duration_value' => $this->post('duration_value'), 'duration_unit' => $this->post('duration_unit'), 'status' => $this->post('status', 'active')];
        $err = [];
        if ($d['name'] === '' || mb_strlen($d['name']) > 100) { $err['name'] = 'Name is required (max 100 characters).'; }
        if (mb_strlen($d['description']) > 255) { $err['description'] = 'Description must be 255 characters or fewer.'; }
        if (mb_strlen($d['features']) > 5000) { $err['features'] = 'Features text is too long.'; }
        if (!\App\Core\Validator::money($d['price'])) { $err['price'] = 'Enter a price greater than 0 with at most 2 decimals.'; }
        if (!ctype_digit($d['duration_value']) || (int) $d['duration_value'] < 1 || (int) $d['duration_value'] > 1000) { $err['duration_value'] = 'Duration must be a whole number greater than 0.'; }
        if (!in_array($d['duration_unit'], ['day', 'month', 'year'], true)) { $err['duration_unit'] = 'Choose days, months or years.'; }
        if (!in_array($d['status'], ['active', 'inactive'], true)) { $err['status'] = 'Invalid status.'; }
        return [$d, $err];
    }
}
