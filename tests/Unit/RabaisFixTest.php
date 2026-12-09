<?php

namespace Tests\Unit;

use App\Models\Coupon;
use PHPUnit\Framework\TestCase;

class RabaisFixTest extends TestCase
{
    /**
     * A basic unit test example.
     */

    public function test_rabais_fix(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = 25;
        $sousTotal = 100;

        $resultat = $coupon->calculerRabais($sousTotal);

        $this->assertEquals(25, $resultat);
    }

    public function test_rbais_superieur_au_sous_total(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = 150;
        $sousTotal = 100;

        $resultat = $coupon->calculerRabais($sousTotal);

        $this->assertEquals(100, $resultat);
    }

    public function test_rabais_valeur_negative(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = -10;
        $sousTotal = 100;

        $this->expectException(\InvalidArgumentException::class);

        $coupon->calculerRabais($sousTotal);
    }

    public function test_rabais_valeur_string(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = "abc";
        $sousTotal = 100;

        $this->expectException(\InvalidArgumentException::class);

        $coupon->calculerRabais($sousTotal);
    }

    public function test_rabais_BLB(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = -0.01;
        $sousTotal = 100;

        $this->expectException(\InvalidArgumentException::class);

        $coupon->calculerRabais($sousTotal);

    }

    public function test_rabais_LB(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = 0;
        $sousTotal = 100;

        $resultat = $coupon->calculerRabais($sousTotal);

        $this->assertEquals(0, $resultat);

    }

    public function test_rabais_UB(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = 100;
        $sousTotal = 100;

        $resultat = $coupon->calculerRabais($sousTotal);

        $this->assertEquals(100, $resultat);

    }

    public function test_rabais_AUB(): void
    {
        $coupon = new Coupon();
        $coupon->rabais_fix = 100.01;
        $sousTotal = 100;

        $resultat = $coupon->calculerRabais($sousTotal);

        $this->assertEquals(100, $resultat);

    }
}
