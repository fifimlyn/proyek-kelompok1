<?php
class PS4 extends PlayStation // Inheritance
{
    public const TARIF = 7000;
    public function getTipe(): string { return 'PS4'; }
    public function getTarif(): int { return self::TARIF; }
}