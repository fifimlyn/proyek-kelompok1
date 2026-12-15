<?php
class RentalRepository implements RentalRepositoryInterface
{
    public function __construct(private PDO $db) {}

    public function simpan(Rental $r, int $pelangganId): void
    {
        $this->db->prepare('INSERT INTO rental (unit_id, pelanggan_id, jam, total) VALUES (?, ?, ?, ?)')
            ->execute([$r->getUnit()->getId(), $pelangganId, $r->getJam(), $r->getTotal()]);
    }

    public function aktif(): array
    {
        return $this->db->query("SELECT r.id, u.kode, p.nama, r.jam, r.total FROM rental r
            JOIN unit u ON u.id = r.unit_id JOIN pelanggan p ON p.id = r.pelanggan_id
            WHERE r.status = 'aktif' ORDER BY r.waktu_mulai")->fetchAll();
    }

    public function selesaikan(int $id): ?int
    {
        $q = $this->db->prepare("SELECT unit_id FROM rental WHERE id=? AND status='aktif'");
        $q->execute([$id]);
        $unitId = $q->fetchColumn();
        if ($unitId === false) return null;
        $this->db->prepare("UPDATE rental SET status='selesai' WHERE id=?")->execute([$id]);
        return (int) $unitId;
    }
}
