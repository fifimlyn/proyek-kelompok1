<?php
// Interface Segregation: tiap interface kecil dan spesifik
interface TransactionManagerInterface { public function jalankan(callable $aksi): mixed; }

interface UnitRepositoryInterface {
    public function semua(): array;
    public function cari(int $id): ?PlayStation;
    public function pesan(int $id): bool;
    public function bebaskan(int $id): void;
}

interface PelangganRepositoryInterface { public function simpan(Pelanggan $p): int; }

interface RentalRepositoryInterface {
    public function simpan(Rental $r, int $pelangganId): void;
    public function aktif(): array;
    public function selesaikan(int $id): ?int; // mengembalikan id unit
}
