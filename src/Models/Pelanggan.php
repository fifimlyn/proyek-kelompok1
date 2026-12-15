<?php
class Pelanggan
{
    private string $nama;
    private string $noHp;

    public function __construct(string $nama, string $noHp)
    {
        $this->setNama($nama);
        $this->setNoHp($noHp);
    }

    // Setter: validasi data sebelum disimpan ke properti
    public function setNama(string $nama): void
    {
        if (trim($nama) === '') {
            throw new InvalidArgumentException('Nama wajib diisi.');
        }
        $this->nama = trim($nama);
    }

    public function setNoHp(string $noHp): void
    {
        if (!preg_match('/^[0-9]{10,15}$/', $noHp)) {
            throw new InvalidArgumentException('Nomor HP harus 10-15 angka.');
        }
        $this->noHp = $noHp;
    }

    // Getter
    public function getNama(): string { return $this->nama; }
    public function getNoHp(): string { return $this->noHp; }
}
