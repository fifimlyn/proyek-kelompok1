<?php
// Abstraksi + enkapsulasi: class induk semua unit
abstract class PlayStation
{
    use FormatRupiah;

    public function __construct(
        private int $id,
        private string $kode,
        private string $status
    ) {}

    public function getId(): int { return $this->id; }
    public function getKode(): string { return $this->kode; }
    public function tersedia(): bool { return $this->status === 'tersedia'; }

    abstract public function getTipe(): string;
    abstract public function getTarif(): int;

    public function hitungBiaya(int $jam): int
    {
        return $this->getTarif() * $jam - $this->potongan($jam);
    }

    // protected: hanya bisa dipakai class ini dan turunannya
    protected function potongan(int $jam): int
    {
        return 0;
    }
}
