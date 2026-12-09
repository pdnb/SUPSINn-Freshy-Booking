<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are sent to the admin login', function () {
    $this->get(route('admin.manual'))->assertRedirect(route('login'));
});

test('users without admin access are sent to the pending page', function () {
    $this->actingAs(User::factory()->pending()->create())
        ->get(route('admin.manual'))
        ->assertRedirect(route('admin.pending'));
});

test('admins can read the manual with every chapter and a sidebar link', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.manual'))
        ->assertOk()
        ->assertSee('คู่มือการใช้งาน')
        ->assertSee(route('admin.manual'), false)
        ->assertSee('บทนำและการเริ่มต้นใช้งาน')
        ->assertSee('หน้าที่ผู้ตรวจสอบออเดอร์')
        ->assertSee('หน้าที่ผู้แพ็คและจัดส่ง')
        ->assertSee('หน้าที่ผู้ดูแลสินค้าและสต็อก')
        ->assertSee('หน้าที่ผู้ดูแลระบบ')
        ->assertSee('ผู้ใช้ที่รออนุญาต')
        ->assertSee('ภาคผนวก ก');
});

test('every manual image exists in public', function () {
    $partial = file_get_contents(resource_path('views/pages/admin/manual-content.blade.php'));

    preg_match_all("#asset\('images/manual/([^']+)'\)#", $partial, $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach (array_unique($matches[1]) as $file) {
        expect(public_path('images/manual/'.$file))->toBeFile();
    }
});

test('admins can download the manual as a pdf', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.manual'))
        ->assertSee(route('admin.manual.pdf'), false);

    $response = $this->actingAs(User::factory()->create())->get(route('admin.manual.pdf'));

    $response->assertOk();
    expect($response->headers->get('Content-Disposition'))->toContain('attachment')->toContain(rawurlencode('คู่มือการใช้งานระบบแอดมิน-SRU-Shop.pdf'));
    expect($response->headers->get('Content-Type'))->toBe('application/pdf');
});

test('the manual pdf is not available to guests or pending users', function () {
    $this->get(route('admin.manual.pdf'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->pending()->create())
        ->get(route('admin.manual.pdf'))
        ->assertRedirect(route('admin.pending'));
});
