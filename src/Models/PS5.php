<?php
class PS5 extends PlayStation
{
    public const TARIF = 12000;
    public function getTipe(): string { return 'PS5'; }
    public function getTarif(): int { return self::TARIF; }

    // Polymorphism (overriding): PS5 diskon Rp5.000 untuk sewa 3 jam ke atas
    protected function potongan(int $jam): int
    {
        return $jam >= 3 ? 5000 : 0;
    }
}