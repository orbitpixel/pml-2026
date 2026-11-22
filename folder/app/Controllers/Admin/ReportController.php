<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Order;

final class ReportController extends Controller
{
    public function revenue(): void
    {
        $ok = static fn($d) => is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) !== false;
        $from = $ok($_GET['from'] ?? null) ? $_GET['from'] : date('Y-m-01');
        $to = $ok($_GET['to'] ?? null) ? $_GET['to'] : date('Y-m-d');
        $rows = Order::revenueRows($from, $to);

        if (($_GET['export'] ?? '') === 'csv') {
            $this->downloadCsv("revenue_{$from}_to_{$to}.csv",
                ['Order no', 'Date', 'Type', 'Customer', 'Plan', 'Invoice', 'Place of supply', 'GST type', 'Subtotal', 'Tax', 'Total'],
                array_map(fn($r) => [$r['order_no'], $r['created_at'], $r['type'], $r['user_name'], $r['plan_name'], $r['invoice_no'], $r['place_of_supply'], $r['gst_type'], $r['subtotal'], $r['tax_amount'], $r['amount']], $rows));
        }
        $tot = ['subtotal' => 0.0, 'tax' => 0.0, 'total' => 0.0];
        foreach ($rows as $r) { $tot['subtotal'] += (float) $r['subtotal']; $tot['tax'] += (float) $r['tax_amount']; $tot['total'] += (float) $r['amount']; }
        $this->view('admin/reports', ['title' => 'Revenue report', 'nav' => 'reports', 'rows' => $rows, 'from' => $from, 'to' => $to, 'tot' => $tot], 'admin');
    }
}
