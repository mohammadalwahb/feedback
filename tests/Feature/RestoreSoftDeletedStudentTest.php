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

class RestoreSoftDeletedStudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_readd_a_soft_deleted_student_email(): void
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
            'name_en' => 'CS',
            'name_ku' => 'CS',
            'name_ar' => 'CS',
        ]);
        $semester = Semester::query()->create([
            'name_en' => '2026',
            'name_ku' => '2026',
            'name_ar' => '2026',
        ]);

        $student = Student::query()->create([
            'email' => 'year.student@stud.uoz.edu.krd',
            'english_name' => 'Old Name',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);
        $student->delete();

        $this->assertSoftDeleted($student);
        $this->assertSame(0, Student::query()->count());

        $response = $this->actingAs($admin)->post(route('admin.students.store'), [
            'email' => 'year.student@stud.uoz.edu.krd',
            'english_name' => 'New Year Name',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);

        $response->assertRedirect(route('admin.students.index'));
        $response->assertSessionHas('ok');

        $this->assertSame(1, Student::query()->count());
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'year.student@stud.uoz.edu.krd',
            'english_name' => 'New Year Name',
            'deleted_at' => null,
        ]);
    }

    public function test_admin_cannot_add_an_active_duplicate_student_email(): void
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
            'name_en' => 'CS',
            'name_ku' => 'CS',
            'name_ar' => 'CS',
        ]);
        $semester = Semester::query()->create([
            'name_en' => '2026',
            'name_ku' => '2026',
            'name_ar' => '2026',
        ]);

        Student::query()->create([
            'email' => 'active.student@stud.uoz.edu.krd',
            'english_name' => 'Active Student',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);

        $response = $this->actingAs($admin)->from(route('admin.students.create'))->post(route('admin.students.store'), [
            'email' => 'active.student@stud.uoz.edu.krd',
            'english_name' => 'Duplicate',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'semester_id' => $semester->id,
        ]);

        $response->assertRedirect(route('admin.students.create'));
        $response->assertSessionHasErrors('email');
        $this->assertSame(1, Student::query()->count());
    }
}
