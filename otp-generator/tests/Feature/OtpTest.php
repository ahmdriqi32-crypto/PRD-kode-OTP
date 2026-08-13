<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtpTest extends TestCase
{
    public function test_halaman_otp_generator_dapat_dibuka()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('OTP GENERATOR');
        $response->assertSee('GENERATE OTP');
        $response->assertSee('COPY');
        $response->assertSee('------');
    }

    public function test_generate_otp_enam_digit()
    {
        $response = $this->postJson('/otp/generate', ['length' => 6]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['otp']);
        $otp = $response->json('otp');
        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp);
    }

    public function test_generate_otp_empat_digit()
    {
        $response = $this->postJson('/otp/generate', ['length' => 4]);

        $response->assertStatus(200);
        $otp = $response->json('otp');
        $this->assertMatchesRegularExpression('/^\d{4}$/', $otp);
    }

    public function test_generate_menolak_panjang_tidak_valid()
    {
        $response = $this->postJson('/otp/generate', ['length' => 5]);

        $response->assertStatus(422);
    }

    public function test_generate_menghasilkan_kode_berbeda()
    {
        $a = $this->postJson('/otp/generate', ['length' => 6])->json('otp');
        $b = $this->postJson('/otp/generate', ['length' => 6])->json('otp');

        $this->assertNotSame($a, $b);
    }
}
