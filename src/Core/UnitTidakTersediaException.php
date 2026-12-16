<?php
class UnitTidakTersediaException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Unit tidak tersedia. Pilih unit lain.');
    }
}
