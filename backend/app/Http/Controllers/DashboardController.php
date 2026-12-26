<?php

namespace App\Http\Controllers;

use App\Http\Resources\DashboardResource;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): DashboardResource
    {
        $userId = $request->user()->id;
        $counts = Task::query()
            ->where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => (int) $counts->sum(),
            'pending' => (int) $counts->get(Task::STATUS_PENDING, 0),
            'in_progress' => (int) $counts->get(Task::STATUS_IN_PROGRESS, 0),
            'completed' => (int) $counts->get(Task::STATUS_COMPLETED, 0),
            'overdue' => Task::query()
                ->where('user_id', $userId)
                ->whereDate('due_date', '<', now()->toDateString())
                ->where('status', '!=', Task::STATUS_COMPLETED)
                ->count(),
        ];

        $recentTasks = Task::query()
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        return new DashboardResource([
            'stats' => $stats,
            'recent_tasks' => $recentTasks,
        ]);
    }
}
