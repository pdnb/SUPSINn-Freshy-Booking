<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')]
#[Title('คู่มือการใช้งาน')]
class extends Component
{
    //
}
?>

<div>
    <div class="page-head">
        <div>
            <h1>คู่มือการใช้งาน</h1>
            <p class="sub">แยกตามหน้าที่ผู้ใช้งานระบบแอดมิน — ภาพประกอบใช้ข้อมูลจำลอง</p>
        </div>
        <div class="row row-tight">
            <a class="btn btn-secondary" href="{{ route('admin.manual.pdf') }}">
                <x-icon name="arrow-down-tray" size="sm" />
                ดาวน์โหลด PDF
            </a>
        </div>
    </div>

    @include('pages.admin.manual-content')
</div>
