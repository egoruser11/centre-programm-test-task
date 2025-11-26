<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequests\IndexRequest;
use App\Http\Requests\TaskRequests\StoreRequest;
use App\Http\Requests\TaskRequests\UpdateRequest;
use App\Http\Resources\TaskResource;
use App\Http\Services\TaskService;
use App\Models\Task;
use Illuminate\Http\JsonResponse;

class TaskController
{
    private TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(IndexRequest $request): JsonResponse
    {
        $data = $request->validated();
        $tasks = $this->taskService->index($data);
        return response()->json($tasks);
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $task = $this->taskService->store($data);
        $this->taskService->sendMail($task);
        return response()->json($task);
    }

    public function show($id)
    {
        $task = Task::with(['assigner', 'media'])->findOrFail($id);
        return new TaskResource($task);
    }

    public function update($id , UpdateRequest $request): JsonResponse
    {
        $data = $request->validated();
        $task = $this->taskService->update($data, $id);
        return response()->json($task);
    }

    public function destroy($id)
    {
        Task::destroy($id);
        return response()->json("delete task with id {$id}");
    }
}
