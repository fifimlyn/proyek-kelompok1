<?php
class UnitRepository implements UnitRepositoryInterface
{
    // Open/Closed: tipe baru cukup tambah class dan daftarkan di sini
    private const TIPE = ['PS4' => PS4::class, 'PS5' => PS5::class];

    public function __construct(private PDO $db) {}

    private function buat(array $r): PlayStation
    {
        $class = self::TIPE[$r['tipe']];
        return new $class((int) $r['id'], $r['kode'], $r['status']);
    }

    public function semua(): array
    {
        return array_map([$this, 'buat'], $this->db->query('SELECT * FROM unit ORDER BY kode')->fetchAll());
    }

    public function cari(int $id): ?PlayStation
    {
        $q = $this->db->prepare('SELECT * FROM unit WHERE id = ?');
        $q->execute([$id]);
        $r = $q->fetch();
        return $r ? $this->buat($r) : null;
    }

    public function pesan(int $id): bool
    {
        $q = $this->db->prepare("UPDATE unit SET status='disewa' WHERE id=? AND status='tersedia'");
        $q->execute([$id]);
        return $q->rowCount() === 1;
    }

    public function bebaskan(int $id): void
    {
        $this->db->prepare("UPDATE unit SET status='tersedia' WHERE id=?")->execute([$id]);
    }
}
