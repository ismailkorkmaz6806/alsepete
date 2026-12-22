<?php

namespace App\Enums;

enum SubOrderStatus: string
{
    case ONAY_BEKLIYOR = 'onay_bekliyor';
    case HAZIRLANIYOR = 'hazirlaniyor';
    case KARGOYA_VERILDI = 'kargoya_verildi';
    case TESLIM_EDILDI = 'teslim_edildi';
    case IPTAL = 'iptal';
    case IADE = 'iade';

    public function label(): string
    {
        return match ($this) {
            self::ONAY_BEKLIYOR => 'Onay Bekliyor',
            self::HAZIRLANIYOR => 'Hazırlanıyor',
            self::KARGOYA_VERILDI => 'Kargoya Verildi',
            self::TESLIM_EDILDI => 'Teslim Edildi',
            self::IPTAL => 'İptal Edildi',
            self::IADE => 'İade',
        };
    }

    /**
     * İzin verilen ileri yönlü durum geçişlerini denetler.
     * Örn: Teslim edildi -> Hazırlanıyor veya İptal -> Kargoya verildi engellenir.
     */
    public function canTransitionTo(self $next): bool
    {
        if ($this === $next) {
            return true;
        }

        return in_array($next, match ($this) {
            self::ONAY_BEKLIYOR => [self::HAZIRLANIYOR, self::KARGOYA_VERILDI, self::TESLIM_EDILDI, self::IPTAL],
            self::HAZIRLANIYOR => [self::KARGOYA_VERILDI, self::TESLIM_EDILDI, self::IPTAL],
            self::KARGOYA_VERILDI => [self::TESLIM_EDILDI, self::IADE],
            self::TESLIM_EDILDI => [self::IADE],
            self::IPTAL, self::IADE => [],
        }, true);
    }
}
