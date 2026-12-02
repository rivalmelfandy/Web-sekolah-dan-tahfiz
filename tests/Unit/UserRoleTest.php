<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    /**
     * Menguji nilai setiap role.
     */
    #[DataProvider('roleDanNilai')]
    public function test_nilai_role_sesuai(
        UserRole $role,
        string $expected
    ): void {
        $this->assertSame($expected, $role->value);
    }

    public static function roleDanNilai(): array
    {
        return [
            'Role Admin' => [UserRole::Admin, 'admin'],
            'Role Ustadz' => [UserRole::Ustadz, 'ustadz'],
            'Role Siswa' => [UserRole::Siswa, 'siswa'],
        ];
    }

    /**
     * Menguji label setiap role.
     */
    #[DataProvider('roleDanLabel')]
    public function test_label_role_sesuai(
        UserRole $role,
        string $expected
    ): void {
        $this->assertSame($expected, $role->label());
    }

    public static function roleDanLabel(): array
    {
        return [
            'Label Admin' => [
                UserRole::Admin,
                'Administrator',
            ],
            'Label Ustadz' => [
                UserRole::Ustadz,
                'Ustadz/Ustadzah',
            ],
            'Label Siswa' => [
                UserRole::Siswa,
                'Siswa',
            ],
        ];
    }

    /**
     * Menguji jumlah role yang tersedia.
     */
    public function test_jumlah_role_adalah_tiga(): void
    {
        $this->assertCount(3, UserRole::cases());
    }
}
