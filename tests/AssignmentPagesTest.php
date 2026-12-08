<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

final class AssignmentPagesTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testDashboardDisplaysStudentAndProfileLink(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('Dashboard');
        $result->assertSee('Irsyad Nurifan');
        $result->assertSeeInOrder('href="profil"', 'Profil Mahasiswa');
        $result->assertSee('assets/img/logo-kampus.png');
        $result->assertSee('Logo Institut Widya Pratama');
        $result->assertSee('Proyek PBW 2');
        $result->assertSee('Lihat detail');
        $result->assertSee('layout/main.php');
    }

    public function testCleanProfileRouteDisplaysStudentDetails(): void
    {
        $result = $this->get('/profil');

        $result->assertOK();
        $result->assertSee('Profil Mahasiswa');
        $result->assertSee('Irsyad Nurifan');
        $result->assertSee('25.230.0020');
        $result->assertSee('Sistem Informasi');
        $result->assertSee('foto-profil.jpeg');
        $result->assertSee('Tentang Saya');
        $result->assertSee('Salin NIM');
    }
}
