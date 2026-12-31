<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\{Controller, Database as DB, Logger};

final class RepublicDayLeadController extends Controller
{
    public function index(): void
    {
        header('Cache-Control: private, no-store');
        $page = min(max(1, $this->page()), 100000);
        $unavailable = false;
        $rows = []; $count = 0;
        try {
            $count = (int) DB::value('SELECT COUNT(*) FROM republic_day_leads WHERE campaign=?', ['spark_republic_day_2027']);
            $rows = DB::all('SELECT id,name,email,phone,company,service,details,utm_source,utm_medium,submitted_at FROM republic_day_leads WHERE campaign=? ORDER BY id DESC LIMIT 50 OFFSET ?', ['spark_republic_day_2027', ($page - 1) * 50]);
        } catch (\PDOException $e) {
            Logger::warning('Republic Day lead list unavailable');
            $unavailable = true;
        }
        $this->view('admin/republic-day-leads', ['title'=>'Republic Day leads','nav'=>'republic-day-leads','rows'=>$rows,'count'=>$count,'page'=>$page,'unavailable'=>$unavailable], 'admin');
    }
}
