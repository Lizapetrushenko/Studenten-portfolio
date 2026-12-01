<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokenAuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_index_lists_all_available_endpoints(): void
    {
        $this->get('/api')
            ->assertOk()
            ->assertJsonCount(4, 'data')
            ->assertJsonPath('data.0.path', '/api/token-login')
            ->assertJsonPath('data.3.path', '/api/work-processes');
    }

    public function test_token_login_returns_json_validation_errors_without_accept_header(): void
    {
        $this->post('/api/token-login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['username', 'password']);
    }

    public function test_token_login_token_authenticates_the_user_for_protected_api_routes(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $tokenResponse = $this->post('/api/token-login', [
            'username' => $user->email,
            'password' => 'password',
        ]);

        $tokenResponse->assertOk()->assertJsonStructure(['token', 'verloopt_over']);

        $this->withToken($tokenResponse->json('token'))
            ->get('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.role', 'student');
    }

    public function test_student_account_response_contains_student_and_portfolio_data(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'student_number' => 'S-1001',
            'study_type' => 'BOL',
        ]);
        $portfolio = $student->portfolios()->create(['title' => 'Mijn portfolio', 'study' => 'BOL']);
        $portfolio->evidence()->create([
            'title' => 'Projectbewijs',
            'status' => 'ingeleverd',
            'work_process' => '1',
            'category' => 'Project',
        ]);

        $this->withToken($this->tokenFor($student))
            ->get('/api/me')
            ->assertOk()
            ->assertJsonPath('data.role_data.student_number', 'S-1001')
            ->assertJsonPath('data.role_data.study_type', 'BOL')
            ->assertJsonPath('data.role_data.portfolio.title', 'Mijn portfolio')
            ->assertJsonPath('data.role_data.portfolio.evidence.0.title', 'Projectbewijs');
    }

    public function test_teacher_account_response_only_contains_students_from_own_groups(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $otherTeacher = User::factory()->create(['role' => 'teacher']);
        $group = $teacher->teachingGroups()->create(['name' => 'Eigen klas']);
        $otherGroup = $otherTeacher->teachingGroups()->create(['name' => 'Andere klas']);
        $student = User::factory()->create(['role' => 'student', 'student_number' => 'S-2001']);
        $otherStudent = User::factory()->create(['role' => 'student', 'student_number' => 'S-2002']);
        $group->students()->attach($student->id);
        $otherGroup->students()->attach($otherStudent->id);

        $this->withToken($this->tokenFor($teacher))
            ->get('/api/me')
            ->assertOk()
            ->assertJsonPath('data.role', 'teacher')
            ->assertJsonPath('data.role_data.teaching_groups.0.name', 'Eigen klas')
            ->assertJsonPath('data.role_data.teaching_groups.0.students.0.student_number', 'S-2001')
            ->assertJsonMissing(['student_number' => 'S-2002']);
    }

    private function tokenFor(User $user): string
    {
        return $this->postJson('/api/token-login', [
            'username' => $user->email,
            'password' => 'password',
        ])->assertOk()->json('token');
    }
}