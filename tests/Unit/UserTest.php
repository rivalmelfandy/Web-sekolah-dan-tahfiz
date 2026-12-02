<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    /**
     * Menguji pemeriksaan role pengguna.
     */
    #[DataProvider('roleDanStatus')]
    public function test_user_mengidentifikasi_role_dengan_benar(
        UserRole $role,
        bool $expectedAdmin,
        bool $expectedUstadz,
        bool $expectedSiswa
    ): void {
        $user = new User([
            'role' => $role->value,
        ]);

        $this->assertSame($role, $user->role);
        $this->assertSame($expectedAdmin, $user->isAdmin());
        $this->assertSame($expectedUstadz, $user->isUstadz());
        $this->assertSame($expectedSiswa, $user->isSiswa());
    }

    public static function roleDanStatus(): array
    {
        return [
            'Pengguna Admin' => [
                UserRole::Admin,
                true,
                false,
                false,
            ],

            'Pengguna Ustadz' => [
                UserRole::Ustadz,
                false,
                true,
                false,
            ],

            'Pengguna Siswa' => [
                UserRole::Siswa,
                false,
                false,
                true,
            ],
        ];
    }
}
