<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProject;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects= Project ::all();
        return response()->json($projects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProject  $request)
    {
      $data=$request->validated();
      $data['user_creator']=auth()->id();
      $project = Project::create($data);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show( $project)
    {
        $selectedProject = Project::find($project);

        if (!$selectedProject) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        return response()->json($selectedProject);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProject $request,  $project)
    {
          $selectedProject = Project::find($project);

        if (! $selectedProject) {
            return response()->json(['message' => 'Project not found'], 404);
        }

         $selectedProject->update($request->validated());

        return response()->json([
            'message' => 'Project updated successfully',
            'project' =>  $selectedProject
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $project)
    {
          $deletedProject = Project::find($project);

        if (! $deletedProject) {
            return response()->json(['message' => 'Project not found'], 404);
        }

         $deletedProject->delete();

        return response()->json(['message' => 'Project deleted successfully']);
    }

   


}
