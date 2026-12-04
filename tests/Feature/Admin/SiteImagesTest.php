<?php

use App\Livewire\Admin\SiteImages\Index;
use App\Livewire\Admin\SiteImages\Section;
use App\Models\SiteImage;
use App\Models\User;
use App\Support\SiteImages;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function (): void {
    Storage::fake('public');
    $this->actingAs(User::factory()->create(['is_admin' => true]));
});

it('ships a default photo that exists for every section', function (): void {
    foreach (config('site-images.sections') as $key => $section) {
        foreach ($section['defaults'] as $default) {
            expect(public_path($default[0]))->toBeFile("{$key}: {$default[0]}");
        }

        if ($section['mode'] === 'slots') {
            expect(array_keys($section['defaults']))->toEqual(array_keys($section['slots']));
        } else {
            expect(count($section['defaults']))->toBeBetween($section['min'], $section['max']);
        }
    }
});

it('lists every page and section', function (): void {
    Livewire::test(Index::class)->assertOk()->assertSee('Galería de Niños')->assertSee('Mapa de niveles');

    $this->get(route('admin.site-images.index'))->assertOk();
});

it('shows the shipped photos until a section is edited', function (): void {
    expect(SiteImages::gallery('cursos.ninos'))->toHaveCount(6)->and(SiteImage::count())->toBe(0);

    Livewire::test(Section::class, ['section' => 'cursos.ninos'])->assertSee('máximo 10');

    expect(SiteImage::where('section', 'cursos.ninos')->count())->toBe(6);
});

it('returns 404 for an unknown section', function (): void {
    $this->get(route('admin.site-images.edit', 'nope.nada'))->assertNotFound();
});

it('saves captions in both languages and serves them localized', function (): void {
    $component = Livewire::test(Section::class, ['section' => 'nosotros.interior'])
        ->set('items.0.caption_es', 'Nueva recepción')
        ->set('items.0.caption_zh', '新接待處')
        ->call('saveTexts');

    $component->assertHasNoErrors();

    expect(SiteImages::gallery('nosotros.interior')[0]['caption'])->toBe('Nueva recepción');

    app()->setLocale('zh_TW');
    expect(SiteImages::gallery('nosotros.interior')[0]['caption'])->toBe('新接待處');
});

it('adds photos only up to the section maximum', function (): void {
    $photos = fn (int $n): array => array_map(fn (int $i): UploadedFile => UploadedFile::fake()->image("p{$i}.jpg", 800, 600), range(1, $n));

    $component = Livewire::test(Section::class, ['section' => 'cursos.adultos'])
        ->set('newPhotos', $photos(5));

    expect(SiteImage::where('section', 'cursos.adultos')->count())->toBe(8);

    $component->set('newPhotos', $photos(1));
    expect(SiteImage::where('section', 'cursos.adultos')->count())->toBe(8);
});

it('refuses to remove photos below the section minimum', function (): void {
    $component = Livewire::test(Section::class, ['section' => 'cursos.adultos']);
    $ids = SiteImage::where('section', 'cursos.adultos')->pluck('id');

    $component->call('delete', $ids[0])->call('delete', $ids[1])->call('delete', $ids[2]);

    expect(SiteImage::where('section', 'cursos.adultos')->count())->toBe(2);
});

it('replaces the photo of a fixed slot and deletes the old upload', function (): void {
    $component = Livewire::test(Section::class, ['section' => 'contacto.foto']);
    $image = SiteImage::where('section', 'contacto.foto')->firstOrFail();

    $component->set("replacements.{$image->id}", UploadedFile::fake()->image('nueva.jpg', 1000, 800))->assertHasNoErrors();

    $image->refresh();
    expect($image->isUpload())->toBeTrue();
    Storage::disk('public')->assertExists($image->path);
    expect(SiteImages::slot('contacto.foto', 'foto')['src'])->toContain($image->path);

    $old = $image->path;
    $component->set("replacements.{$image->id}", UploadedFile::fake()->image('otra.jpg', 1000, 800));
    Storage::disk('public')->assertMissing($old);
});

it('restores the original photo after a replacement', function (): void {
    $component = Livewire::test(Section::class, ['section' => 'cursos.adultos']);
    $image = SiteImage::where('section', 'cursos.adultos')->orderBy('position')->firstOrFail();
    $original = $image->path;

    $component->set("replacements.{$image->id}", UploadedFile::fake()->image('nueva.jpg', 900, 700));
    $image->refresh();
    $uploaded = $image->path;
    expect($image->canRestoreOriginal())->toBeTrue();

    $component->call('restoreOriginal', $image->id);

    expect($image->refresh()->path)->toBe($original);
    Storage::disk('public')->assertMissing($uploaded);
});

it('rejects files that are not images', function (): void {
    Livewire::test(Section::class, ['section' => 'cursos.adultos'])
        ->set('newPhotos', [UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf')])
        ->assertHasErrors('newPhotos.0');
});

it('does not let a regular user in', function (): void {
    auth()->logout();
    $this->actingAs(User::factory()->create(['is_admin' => false]));

    $this->get(route('admin.site-images.index'))->assertForbidden();
});

it('renders every public page with the editable photos', function (): void {
    foreach (['home', 'cursos', 'certificaciones', 'becas', 'otros-servicios', 'nosotros', 'contacto'] as $route) {
        $this->get(route($route))->assertOk();
    }
});

it('uses the revised bilingual captions for the summer photos and class galleries', function (): void {
    expect(SiteImages::gallery('otros-servicios.verano')[1]['caption'])->toBe('Juego del Go')
        ->and(SiteImages::gallery('cursos.ninos')[0]['caption'])->toBe('Clase de chino mandarín para niños en el IICC');

    app()->setLocale('zh_TW');

    expect(SiteImages::gallery('otros-servicios.verano')[1]['caption'])->toBe('圍棋體驗')
        ->and(SiteImages::gallery('cursos.ninos')[0]['caption'])->toBe('IICC 兒童華語課');
});

it('tells the admin to make an oversized photo smaller', function (): void {
    Livewire::test(Section::class, ['section' => 'cursos.adultos'])
        ->set('newPhotos', [UploadedFile::fake()->image('enorme.jpg', 800, 600)->size(9000)])
        ->assertHasErrors('newPhotos.0')
        ->assertSee('Hazla más pequeña');
});
