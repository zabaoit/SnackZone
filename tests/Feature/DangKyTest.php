<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** User: đăng ký thành viên. */
class DangKyTest extends TestCase
{
    public function test_dang_ky_tao_tai_khoan_khach_hang(): void
    {
        $res = $this->post('/dang-ky', [
            'full_name' => 'Lê Văn Test',
            'email' => 'dangky-test@test.local',
            'password' => 'Matkhau123',
            'password_confirmation' => 'Matkhau123',
        ]);

        $res->assertRedirect(route('home'));
        $user = User::where('email', 'dangky-test@test.local')->first();
        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('Matkhau123', $user->password), 'Mật khẩu phải được mã hoá');
        $this->assertAuthenticatedAs($user);
    }

    public function test_khong_dang_ky_duoc_email_da_ton_tai(): void
    {
        $cu = $this->taoUser();

        $res = $this->post('/dang-ky', [
            'full_name' => 'Trùng email',
            'email' => $cu->email,
            'password' => 'Matkhau123',
            'password_confirmation' => 'Matkhau123',
        ]);

        $res->assertSessionHasErrors('email');
        $this->assertSame(1, User::where('email', $cu->email)->count());
    }
}
