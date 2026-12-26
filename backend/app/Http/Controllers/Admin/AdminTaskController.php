<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\TaskIndexRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Queries\TaskQuery;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminTaskController extends Controller
{
    public function index(TaskIndexRequest $request, TaskQuery $taskQuery): AnonymousResourceCollection
    {
        $query = $taskQuery->apply(Task::query()->with('user'), $request->validated());

        return TaskResource::collection(
            $query->paginate($request->integer('per_page', 15))->withQueryString(),
        );
    }
}
