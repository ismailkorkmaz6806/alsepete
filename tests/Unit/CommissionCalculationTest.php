<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Seller;
use App\Services\CommissionService;
use Tests\TestCase;

class CommissionCalculationTest extends TestCase
{
    protected CommissionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CommissionService;
    }

    public function test_kategori_komisyon_orani_dogru_uygulanir(): void
    {
        $category = new Category(['name' => 'Elektronik', 'commission_rate' => 12.50]);

        $result = $this->service->calculateLine(1000.00, 2, $category);

        $this->assertEquals(2000.00, $result['gross']);
        $this->assertEquals(12.50, $result['commission_rate']);
        $this->assertEquals(250.00, $result['commission_amount']);
        $this->assertEquals(1750.00, $result['net_amount']);
    }

    public function test_alt_kategori_orani_yoksa_ust_kategori_orani_devreye_girer(): void
    {
        $parent = new Category(['name' => 'Moda', 'commission_rate' => 15.00]);
        $child = new Category(['name' => 'Tişört', 'commission_rate' => 0]);
        $child->setRelation('parent', $parent);

        $result = $this->service->calculateLine(400.00, 1, $child);

        $this->assertEquals(15.00, $result['commission_rate']);
        $this->assertEquals(60.00, $result['commission_amount']);
        $this->assertEquals(340.00, $result['net_amount']);
    }

    public function test_kategori_orani_yoksa_satici_ozel_orani_kullanilir(): void
    {
        $category = new Category(['name' => 'Genel', 'commission_rate' => 0]);
        $category->setRelation('parent', null);
        $seller = new Seller(['store_name' => 'VIP Mağaza', 'commission_rate' => 8.00]);

        $result = $this->service->calculateLine(500.00, 3, $category, $seller);

        $this->assertEquals(1500.00, $result['gross']);
        $this->assertEquals(8.00, $result['commission_rate']);
        $this->assertEquals(120.00, $result['commission_amount']);
        $this->assertEquals(1380.00, $result['net_amount']);
    }

    public function test_hic_oran_tanimli_degilse_varsayilan_yuzde_10_uygulanir(): void
    {
        $result = $this->service->calculateLine(250.00, 2, null, null);

        $this->assertEquals(500.00, $result['gross']);
        $this->assertEquals(CommissionService::DEFAULT_COMMISSION_RATE, $result['commission_rate']);
        $this->assertEquals(50.00, $result['commission_amount']);
        $this->assertEquals(450.00, $result['net_amount']);
    }

    public function test_kusuratli_fiyatlarda_iki_ondalik_hassasiyetle_yuvarlama_yapilir(): void
    {
        $category = new Category(['name' => 'Kozmetik', 'commission_rate' => 14.75]);

        $result = $this->service->calculateLine(199.99, 3, $category);

        // 199.99 * 3 = 599.97; 599.97 * 0.1475 = 88.495575 -> 88.50; net = 511.47
        $this->assertEquals(599.97, $result['gross']);
        $this->assertEquals(88.50, $result['commission_amount']);
        $this->assertEquals(511.47, $result['net_amount']);
    }

    public function test_sifir_veya_negatif_adetlerde_komisyon_sifir_doner(): void
    {
        $category = new Category(['name' => 'Kitap', 'commission_rate' => 12.00]);

        $result = $this->service->calculateLine(100.00, 0, $category);

        $this->assertEquals(0.00, $result['gross']);
        $this->assertEquals(0.00, $result['commission_amount']);
        $this->assertEquals(0.00, $result['net_amount']);
    }
}
