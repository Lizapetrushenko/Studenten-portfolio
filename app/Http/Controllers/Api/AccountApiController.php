<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountApiController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $roleData = match ($user->role) {
            'student' => $this->studentData($user),
            'teacher' => $this->teacherData($user),
            default => [],
        };

        return response()->json([
            'data' => [
                'id' => $user->id,
                'name' => $user->displayName(),
                'email' => $user->email,
                'role' => $user->role,
                'role_data' => $roleData,
            ],
        ]);
    }

    private function studentData(User $student): array
    {
        $student->load([
            'groups.educationProgram',
            'portfolios.evidence',
        ]);

        $portfolio = $student->portfolios->first();

        return [
            'student_number' => $student->student_number,
            'first_name' => $student->first_name,
            'last_name' => $student->last_name,
            'preferred_name' => $student->preferred_name,
            'study_type' => $student->study_type,
            'leerweg' => $student->leerweg,
            'education' => $student->education,
            'groups' => $student->groups->map(fn ($group) => [
                'id' => $group->id,
                'name' => $group->name,
                'status' => $group->lifecycle_status,
                'education_program' => $group->educationProgram?->name,
            ])->values(),
            'portfolio' => $portfolio ? [
                'id' => $portfolio->id,
                'title' => $portfolio->title,
                'bio' => $portfolio->bio,
                'study' => $portfolio->study,
                'evidence' => $portfolio->evidence->map(fn ($evidence) => [
                    'id' => $evidence->id,
                    'title' => $evidence->title,
                    'description' => $evidence->description,
                    'category' => $evidence->category,
                    'url' => $evidence->url,
                    'work_process' => $evidence->work_process,
                    'item_number' => $evidence->item_number,
                    'status' => $evidence->status,
                    'note' => $evidence->note,
                    'feedback' => $evidence->feedback,
                    'submitted_where' => $evidence->submitted_where,
                    'created_at' => $evidence->created_at,
                ])->values(),
            ] : null,
        ];
    }

    private function teacherData(User $teacher): array
    {
        $groups = $teacher->teachingGroups()
            ->with(['educationProgram', 'students'])
            ->orderBy('name')
            ->get();

        return [
            'teaching_groups' => $groups->map(fn ($group) => [
                'id' => $group->id,
                'name' => $group->name,
                'status' => $group->lifecycle_status,
                'education_program' => $group->educationProgram?->name,
                'students' => $group->students
                    ->where('role', 'student')
                    ->map(fn ($student) => [
                        'id' => $student->id,
                        'name' => $student->displayName(),
                        'email' => $student->email,
                        'student_number' => $student->student_number,
                        'study_type' => $student->study_type,
                        'education' => $student->education,
                    ])->values(),
            ])->values(),
        ];
    }
}