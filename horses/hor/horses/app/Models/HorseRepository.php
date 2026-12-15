<?php

declare(strict_types=1);

namespace Horses\Models;

use PDO;
use RuntimeException;

final class HorseRepository
{
    public function __construct(private PDO $db)
    {
    }

    /** Lock graph rows in consistent order for pedigree writes; small registry. */
    public function graph(bool $lock = false): array
    {
        if ($lock && !$this->db->inTransaction())
            throw new RuntimeException('يلزم تنفيذ العملية ضمن معاملة.');

        $rows = $this->db->query(
            'SELECT id,gender,birth_date,father_horse_id,mother_horse_id,current_sample_id,current_owner_id,stable_id,halter_id,breeder_id,tattoo_number,ueln,tattoo_status,father_sample_number,mother_sample_number,father_reference_type,mother_reference_type FROM horses ORDER BY id' .
            ($lock ? ' FOR UPDATE' : '')
        )->fetchAll(PDO::FETCH_ASSOC);

        $out = [];

        foreach ($rows as $r)
            $out[(int) $r['id']] = $r;

        return $out;
    }

    public function sample(string $number): ?array
    {
        $q = $this->db->prepare(
            'SELECT id,horse_id,sample_number FROM samples WHERE sample_number=?'
        );

        $q->execute([$number]);

        $r = $q->fetch(PDO::FETCH_ASSOC);

        return $r ?: null;
    }

    public function assertStableOwner(int $stable, int $owner): void
    {
        $q = $this->db->prepare(
            'SELECT id FROM owner_stables WHERE id=? AND owner_id=?'
        );

        $q->execute([$stable, $owner]);

        if (!$q->fetchColumn())
            throw new RuntimeException('الإسطبل لا يتبع للمالك المحدد.');
    }
}
