<?php
class RentalService
{
    public function __construct(
        private TransactionManagerInterface $trx,
        private UnitRepositoryInterface $unit,
        private PelangganRepositoryInterface $pelanggan,
        private RentalRepositoryInterface $rental
    ) {}

    public function sewa(int $unitId, string $nama, string $noHp, int $jam): int
    {
        return $this->trx->jalankan(function () use ($unitId, $nama, $noHp, $jam) {
            $unit = $this->unit->cari($unitId);
            if (!$unit || !$this->unit->pesan($unitId)) {
                throw new UnitTidakTersediaException();
            }
            $rental = new Rental($unit, new Pelanggan(trim($nama), trim($noHp)), $jam);
            $this->rental->simpan($rental, $this->pelanggan->simpan($rental->getPelanggan()));
            return $rental->getTotal();
        });
    }

    public function kembalikan(int $rentalId): void
    {
        $this->trx->jalankan(function () use ($rentalId) {
            $unitId = $this->rental->selesaikan($rentalId);
            if ($unitId === null) throw new RuntimeException('Rental tidak ditemukan.');
            $this->unit->bebaskan($unitId);
        });
    }
}
