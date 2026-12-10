<?php

namespace Tests\Feature;

use App\Models\Sex;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDriverName() === 'sqlite') {
            // The queries use MySQL's CONCAT(); give the in-memory test database one too.
            DB::connection()->getPdo()->sqliteCreateFunction('CONCAT', fn (...$parts) => implode('', $parts));
        }

        DB::table('sexes')->insert([['sex' => 'Male'], ['sex' => 'Female']]);
    }

    private function makeStudent(string $first = 'Ada', string $last = 'Lovelace', int $sexId = 2): Student
    {
        return Student::create(['first_name' => $first, 'last_name' => $last, 'sex_id' => $sexId]);
    }

    public function test_student_list_page(): void
    {
        $this->makeStudent();

        $this->get('/students/list')->assertOk()->assertSee('Ada Lovelace')->assertSee('Female');
    }

    public function test_insert_save_edit_update_and_delete(): void
    {
        $this->get('/students/insert')->assertOk()->assertSee('Male');

        $this->post('/students/save', [])->assertSessionHasErrors(['first_name', 'last_name', 'sex_id']);

        $this->post('/students/save', ['first_name' => 'Alan', 'last_name' => 'Turing', 'sex_id' => 1])
            ->assertRedirect('/students/list');
        $student = Student::where('first_name', 'Alan')->firstOrFail();

        $this->get('/students/edit/'.$student->id)->assertOk()->assertSee('Turing')
            ->assertSee('/students/update/'.$student->id, false);

        $this->post('/students/update/'.$student->id, ['first_name' => 'Alan M.', 'last_name' => 'Turing', 'sex_id' => 1])
            ->assertRedirect('/students/list');
        $this->assertDatabaseHas('students', ['id' => $student->id, 'first_name' => 'Alan M.']);

        $this->post('/students/update/'.$student->id, ['first_name' => ''])->assertSessionHasErrors('first_name');

        // Deleting must be a POST (CSRF-protected), not a plain link.
        $this->get('/students/delete/'.$student->id)->assertStatus(405);
        $this->assertDatabaseHas('students', ['id' => $student->id]);

        $this->post('/students/delete/'.$student->id)->assertRedirect();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_ajax_crud(): void
    {
        $this->get('/students')->assertOk()->assertSee('Load Data By Ajax');

        $created = $this->ajax('post', '/students/store', ['first_name' => 'Grace', 'last_name' => 'Hopper', 'sex_id' => 2])
            ->assertOk()->assertJson(['full_name' => 'Grace Hopper', 'sex' => 'Female']);
        $id = $created->json('id');

        $this->ajax('get', '/students/read-data')->assertOk()->assertSee('Grace Hopper');

        $this->ajax('get', '/students/edit?id='.$id)->assertOk()->assertJson(['first_name' => 'Grace']);

        $this->ajax('post', '/students/update', ['id' => $id, 'first_name' => 'Grace B.', 'last_name' => 'Hopper', 'sex_id' => 2])
            ->assertOk()->assertJson(['full_name' => 'Grace B. Hopper']);

        $this->ajax('post', '/students/destroy', ['id' => $id])
            ->assertOk()->assertJson(['message' => 'Student Deleted Successfully']);
        $this->assertDatabaseMissing('students', ['id' => $id]);
    }

    public function test_pagination_and_datatable_pages(): void
    {
        foreach (['A', 'B', 'C'] as $name) {
            $this->makeStudent($name, 'Test', 1);
        }

        $this->get('/students/pagination')->assertOk()->assertSee('pagination', false);
        $this->get('/students/page/ajax?page=2')->assertOk()->assertSee('C Test');
        $this->get('/datatable')->assertOk()->assertSee('table_id', false)->assertSee('A Test');
    }

    private function ajax(string $method, string $uri, array $data = [])
    {
        return $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])->json($method, $uri, $data);
    }
}
