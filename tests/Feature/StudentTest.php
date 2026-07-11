<?php

use App\Models\Student;
use App\Models\User;

uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

test('authenticated users can view the student portal', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/students')
        ->assertOk()
        ->assertSee('Student Portal');
});

test('students can be filtered by search', function () {
    $user = User::factory()->create();

    Student::create([
        'student_number' => '1001',
        'first_name' => 'Alice',
        'last_name' => 'Johnson',
        'course' => 'Computer Science',
        'year_level' => 2,
        'email' => 'alice@example.com',
    ]);

    Student::create([
        'student_number' => '1002',
        'first_name' => 'Bob',
        'last_name' => 'Smith',
        'course' => 'Information Technology',
        'year_level' => 3,
        'email' => 'bob@example.com',
    ]);

    $this->actingAs($user)
        ->get('/students?search=alice')
        ->assertOk()
        ->assertSee('Alice')
        ->assertDontSee('Bob');
});

test('creating a student stores an activity log entry', function () {
    $user = User::factory()->create(['role' => 'admin']);

    $this->actingAs($user)
        ->post('/students', [
            'student_number' => '1003',
            'first_name' => 'Carol',
            'last_name' => 'Davis',
            'course' => 'Business Administration',
            'year_level' => 1,
            'email' => 'carol@example.com',
        ])
        ->assertRedirect('/students');

    $this->assertDatabaseHas('activity_logs', [
        'event' => 'created',
        'subject_type' => Student::class,
    ]);
});

test('admins can access student management screens', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get('/students/create')
        ->assertOk();
});

test('students cannot access student management screens', function () {
    $student = User::factory()->create(['role' => 'student']);

    $this->actingAs($student)
        ->get('/students/create')
        ->assertForbidden();
});
