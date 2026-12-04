<?php

use App\Enums\TeachingMode;
use App\Livewire\Admin\Teachers\Form;
use App\Livewire\Admin\Teachers\Index;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function (): void {
    Storage::fake('public');
    $this->actingAs(User::factory()->create(['is_admin' => true]));
});

it('starts with the teachers that were already on the Nosotros page', function (): void {
    expect(Teacher::count())->toBe(12);

    $this->get(route('nosotros'))->assertOk()->assertSee('Nora Wang')->assertSee('+11 años');
});

it('lists the teachers for admins only', function (): void {
    $this->get(route('admin.teachers.index'))->assertOk()->assertSee('Melissa Feng');

    auth()->logout();
    $this->actingAs(User::factory()->create(['is_admin' => false]));
    $this->get(route('admin.teachers.index'))->assertForbidden();
});

it('creates a teacher with photo, names, years and class types', function (): void {
    Livewire::test(Form::class)
        ->set('name', 'Laura Prueba')
        ->set('name_zh', '陳老師')
        ->set('years_teaching', 4)
        ->set('teaching_mode', 'online')
        ->set('photo', UploadedFile::fake()->image('laura.jpg', 800, 800))
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.teachers.index'));

    $teacher = Teacher::where('name', 'Laura Prueba')->firstOrFail();

    expect($teacher->teaching_mode)->toBe(TeachingMode::Online)
        ->and($teacher->position)->toBe(12);
    Storage::disk('public')->assertExists($teacher->photo_path);

    $this->get(route('nosotros'))->assertSee('Laura Prueba')->assertSee('+4 años')->assertSee('En línea');
});

it('requires a photo for a new teacher and a valid class type', function (): void {
    Livewire::test(Form::class)
        ->set('name', 'Sin Foto')
        ->set('teaching_mode', 'nope')
        ->call('save')
        ->assertHasErrors(['photo' => 'required', 'teaching_mode']);
});

it('edits a teacher keeping the current photo and replaces an uploaded one', function (): void {
    $teacher = Teacher::query()->first();

    Livewire::test(Form::class, ['teacher' => $teacher])
        ->set('years_teaching', 20)
        ->set('teaching_mode', 'in_person')
        ->call('save')
        ->assertHasNoErrors();

    expect($teacher->refresh()->years_teaching)->toBe(20)->and($teacher->photo_path)->toStartWith('img/');

    Livewire::test(Form::class, ['teacher' => $teacher])->set('photo', UploadedFile::fake()->image('a.jpg'))->call('save');
    $uploaded = $teacher->refresh()->photo_path;
    Storage::disk('public')->assertExists($uploaded);

    Livewire::test(Form::class, ['teacher' => $teacher])->set('photo', UploadedFile::fake()->image('b.jpg'))->call('save');
    Storage::disk('public')->assertMissing($uploaded);
});

it('hides unpublished teachers from the site and shows nothing for missing years', function (): void {
    $hidden = Teacher::factory()->hidden()->create(['name' => 'Oculta Maestra']);
    $noYears = Teacher::factory()->create(['name' => 'Sin Anos', 'years_teaching' => null, 'position' => 99]);

    $this->get(route('nosotros'))->assertDontSee('Oculta Maestra')->assertSee('Sin Anos');
    expect($noYears->yearsLabel())->toBeNull()->and($hidden->is_published)->toBeFalse();
});

it('reorders and deletes teachers', function (): void {
    $first = Teacher::query()->orderBy('position')->first();
    $second = Teacher::query()->orderBy('position')->skip(1)->first();

    Livewire::test(Index::class)->call('move', $first->id, 1);

    expect($first->refresh()->position)->toBe(1)->and($second->refresh()->position)->toBe(0);

    Livewire::test(Index::class)->call('delete', $first->id);
    expect(Teacher::count())->toBe(11);
});

it('shows class types in Chinese on the zh_TW site', function (): void {
    $this->withSession(['locale' => 'zh_TW'])->get(route('nosotros'))->assertSee('實體課');
});
