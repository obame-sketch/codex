<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tasks\StoreTaskRequest;
use App\Http\Requests\Tasks\TaskIndexRequest;
use App\Http\Requests\Tasks\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Queries\TaskQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function index(TaskIndexRequest $request, TaskQuery $taskQuery): AnonymousResourceCollection
    {
        $query = $taskQuery->apply(
            Task::query()->where('user_id', $request->user()->id),
            $request->validated(),
        );

        return TaskResource::collection(
            $query->paginate($request->integer('per_page', 15))->withQueryString(),
        );
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $request->user()->tasks()->create($request->validated());

        return (new TaskResource($task))->response()->setStatusCode(201);
    }

    public function show(Request $request, Task $task): TaskResource
    {
        return new TaskResource($this->ownedTask($request, $task));
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task = $this->ownedTask($request, $task);
        $task->fill($request->validated())->save();

        return new TaskResource($task->refresh());
    }

    public function destroy(Request $request, Task $task): Response
    {
        $this->ownedTask($request, $task)->delete();

        return response()->noContent();
    }

    private function ownedTask(Request $request, Task $task): Task
    {
        return Task::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($task->getKey());
    }
}
