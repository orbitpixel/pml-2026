<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Logger;
use App\Services\InsightLikes;
use App\Services\InsightsRepository;

final class InsightLikesController extends Controller
{
    public function update(string $slug): void
    {
        $json = str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
        header('Cache-Control: private, no-store');
        if (InsightsRepository::findBySlug($slug) === null) {
            if ($json) { $this->respond(404, ['error' => 'Insight not found.']); return; }
            abort(404);
        }
        $desired = $_POST['liked'] ?? null;
        if ($desired !== '1' && $desired !== '0') {
            if ($json) { $this->respond(422, ['error' => 'Invalid reaction.']); return; }
            http_response_code(422);
            echo 'Invalid reaction.';
            return;
        }

        try {
            $state = InsightLikes::set($slug, $desired === '1');
        } catch (\PDOException $e) {
            Logger::warning('Could not save insight reaction');
            if ($json) { $this->respond(503, ['error' => 'Likes are temporarily unavailable. Please try again.']); return; }
            flash('warning', 'Likes are temporarily unavailable. Please try again.');
            header('Location: ' . url('/insights/' . rawurlencode($slug)), true, 303);
            return;
        }

        if ($json) {
            $this->respond(200, $state);
            return;
        }
        header('Location: ' . url('/insights/' . rawurlencode($slug)), true, 303);
    }

    private function respond(int $status, array $data): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_THROW_ON_ERROR);
    }
}
