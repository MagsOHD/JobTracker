<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Event;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = Application::with(['company', 'interviews', 'events'])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($applications);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'job_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'job_url' => 'nullable|url',
            'required_skills' => 'nullable|array',
            'location' => 'nullable|string|max:255',
            'contract_type' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'status' => 'nullable|string',
            'priority' => 'nullable|string',
            'match_score' => 'nullable|integer|min:0|max:100',
            'source' => 'nullable|string|max:255',
            'applied_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = $request->user()->id;

        $application = Application::create($validated);

        Event::create([
            'application_id' => $application->id,
            'type' => 'application_created',
            'description' => 'Candidature créée',
        ]);

        return response()->json($application->load(['company', 'events']), 201);
    }

    public function show(Request $request, Application $application)
    {
        if ($application->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($application->load(['company', 'interviews', 'events']));
    }

    public function update(Request $request, Application $application)
    {
        if ($application->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'job_title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'job_url' => 'nullable|url',
            'required_skills' => 'nullable|array',
            'location' => 'nullable|string|max:255',
            'contract_type' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'status' => 'nullable|string',
            'priority' => 'nullable|string',
            'match_score' => 'nullable|integer|min:0|max:100',
            'source' => 'nullable|string|max:255',
            'applied_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $application->status;

        $application->update($validated);

        if (isset($validated['status']) && $oldStatus !== $validated['status']) {
            Event::create([
                'application_id' => $application->id,
                'type' => 'status_changed',
                'description' => "Statut changé : {$oldStatus} → {$validated['status']}",
                'metadata' => [
                    'from' => $oldStatus,
                    'to' => $validated['status'],
                ],
            ]);
        }

        return response()->json($application->load(['company', 'events']));
    }

    public function destroy(Request $request, Application $application)
    {
        if ($application->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $application->delete();

        return response()->json(['message' => 'Application deleted successfully']);
    }
}
