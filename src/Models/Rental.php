<?php
// Asosiasi: Rental menghubungkan PlayStation dan Pelanggan
class Rental
{
    public function __construct(
        private PlayStation $unit,
        private Pelanggan $pelanggan,
        private int $jam
    ) {
        if ($jam < 1 || $jam > 24) {
            throw new InvalidArgumentException('Lama sewa harus 1-24 jam.');
        }
    }
    public function getUnit(): PlayStation { return $this->unit; }
    public function getPelanggan(): Pelanggan { return $this->pelanggan; }
    public function getJam(): int { return $this->jam; }
    public function getTotal(): int { return $this->unit->hitungBiaya($this->jam); }
}