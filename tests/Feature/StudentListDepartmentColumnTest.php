<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\College;
use App\Models\Department;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentListDepartmentColumnTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_page_shows_department_column(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@uoz.edu.krd',
            'role' => UserRole::Admin,
        ]);

        $college = College::query()->create([
            'name_en' => 'Engineering',
            'name_ku' => 'Engineering',
            'name_ar' => 'Engineering',
        ]);
        $department = Department::query()->create([
            'college_id' => $college->id,
            'name_en' => 'Computer Science',
            'name_ku' => 'Computer Science',
            'name_ar' => 'Computer Science',
        ]);
        $semester = Semester::query()->create([
            'name_en' => '2026',
            'name_ku' => '2026',
            'name_ar' => '2026',
        ]);
        Student::query()->create([
            'email' => 'listed.student@stud.uoz.edu.krd',
            'english_name' => 'Listed Student',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.students.index'));

        $response->assertOk();
        $response->assertSee(__('fields.department'), false);
        $response->assertSee('Computer Science', false);
        $response->assertDontSee(__('admin.delete_all_students'), false);
        $response->assertDontSee(route('admin.students.delete-all'), false);
        $response->assertSee('text-red-600', false);
        $response->assertSee(__('admin.delete'), false);
    }
}
