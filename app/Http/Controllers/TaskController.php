<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResource
    {
        return TaskResource::collection(Task::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(TaskRequest $request): TaskResource
    {
        $title = $request->input('title');
        $description = $request->input('description');
        $status = $request->input('status');

        $task = Task::query()->create([
            'title' => $title,
            'description' => $description,
            'status' => $status
        ]);

        return TaskResource::make($task);
    }

    /**
     * Display the specified resource.
     */
    public function read(string $id): TaskResource
    {
        $task = Task::query()->where('id', '=', $id)->firstOrFail();

        return TaskResource::make($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskRequest $request, string $id): TaskResource
    {
        $title = $request->input('title');
        $description = $request->input('description');
        $status = $request->input('status');

        Task::query()->where('id', '=', $id)->update([
            'title' => $title,
            'description' => $description,
            'status' => $status
        ]);

        return TaskResource::make(Task::query()->where('id', '=', $id)->findOrFail($id));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(string $id): JsonResource
    {
        Task::query()->where('id', '=', $id)->delete();

        return $this->index();
    }
}
