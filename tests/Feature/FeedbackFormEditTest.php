<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Modules\AppointmentUser\app\Models\FeedbackForm;
use Modules\AppointmentUser\Livewire\Admin\FeedBack\FeedbackFormCreate;
use Tests\TestCase;

class FeedbackFormEditTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'feedback_edit_test', 'database.connections.feedback_edit_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        Gate::before(fn (?\Modules\User\Entities\User $user) => true);

        Schema::create('feedback_forms', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('doctor_id')->nullable();
            $table->integer('service_id')->nullable();
            $table->integer('place_id')->nullable();
            $table->boolean('active');
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('feedback_form_questions', function (Blueprint $table) {
            $table->id();
            $table->integer('feedback_form_id');
            $table->string('title');
            $table->string('type');
            $table->text('options')->nullable();
            $table->boolean('required');
            $table->integer('sort');
            $table->timestamps();
        });
        Schema::create('feedback_answers', function (Blueprint $table) {
            $table->id();
            $table->integer('feedback_form_id');
            $table->integer('feedback_form_question_id');
            $table->text('answer');
        });
    }

    private function form(): FeedbackForm
    {
        $form = FeedbackForm::create(['title' => 'Original', 'description' => "First\nSecond", 'active' => true]);
        $form->questions()->create([
            'title' => 'Original question', 'type' => 'text', 'required' => true, 'sort' => 0,
        ]);
        return $form;
    }

    private function editor(FeedbackForm $form): FeedbackFormCreate
    {
        $editor = new FeedbackFormCreate;
        $editor->mount($form->id);
        return $editor;
    }

    public function test_edit_loads_and_updates_existing_form_and_question_ids(): void
    {
        $form = $this->form();
        $questionId = $form->questions()->first()->id;
        $editor = $this->editor($form);
        $this->assertSame("First\nSecond", $editor->form['description']);
        $editor->form['title'] = 'Edited';
        $editor->form['description'] = "Updated\nDescription";
        $editor->questions[0]['title'] = 'Edited question';
        $editor->addQuestion();
        $editor->questions[1]['title'] = 'New question';
        $editor->questions[1]['options'] = "Yes\nNo";
        $editor->moveQuestion(1, -1);
        $editor->save();

        $this->assertSame(1, FeedbackForm::count());
        $this->assertSame('Edited', $form->fresh()->title);
        $this->assertSame("Updated\nDescription", $form->fresh()->description);
        $this->assertDatabaseHas('feedback_form_questions', ['id' => $questionId, 'title' => 'Edited question', 'sort' => 1]);
        $this->assertSame(2, $form->questions()->count());

        $editor = $this->editor($form);
        $editor->removeQuestion(0);
        $editor->save();
        $this->assertSame([$questionId], $form->questions()->pluck('id')->all());
    }

    public function test_answered_form_allows_description_changes_but_rejects_question_changes(): void
    {
        $form = $this->form();
        $editor = $this->editor($form);
        // Simulate an answer arriving after the editor was opened.
        DB::table('feedback_answers')->insert([
            'feedback_form_id' => $form->id,
            'feedback_form_question_id' => $form->questions()->first()->id,
            'answer' => 'Previous answer',
        ]);
        $editor->questions[0]['title'] = 'Changed meaning';
        $editor->save();
        $this->assertTrue($editor->getErrorBag()->has('questions'));
        $this->assertSame('Original question', $form->questions()->first()->title);

        $editor = $this->editor($form);
        $this->assertTrue($editor->hasAnswers);
        $editor->form['description'] = 'New instructions';
        $editor->save();
        $this->assertSame('New instructions', $form->fresh()->description);
        $this->assertDatabaseHas('feedback_answers', ['answer' => 'Previous answer']);
    }

    public function test_question_from_another_form_cannot_be_submitted(): void
    {
        $form = $this->form();
        $other = $this->form();
        $editor = $this->editor($form);
        $editor->questions[0]['id'] = $other->questions()->first()->id;

        $this->expectException(ValidationException::class);
        $editor->save();
    }
}
