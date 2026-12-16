<?php
class PelangganRepository implements PelangganRepositoryInterface
{
    public function __construct(private PDO $db) {}

    public function simpan(Pelanggan $p): int
    {
        $this->db->prepare('INSERT INTO pelanggan (nama, no_hp) VALUES (?, ?)')
            ->execute([$p->getNama(), $p->getNoHp()]);
        return (int) $this->db->lastInsertId();
    }
}
