<?php

declare(strict_types=1);

namespace Horses\Models;

use PDO;

final class RateLimit
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function allow(
        string $scope,
        string $identity,
        int $limit,
        int $period
    ): bool {
        $key = hash('sha256', $scope . '|' . $identity);

        $bucket = intdiv(time(), $period) * $period;

        // Atomically reserve a slot; the read can only overcount concurrent attempts, never undercount.
        $s = $this->db->prepare(
            'INSERT INTO auth_rate_limits (rate_key,window_start,attempts) VALUES (?,?,1) ON DUPLICATE KEY UPDATE attempts=LEAST(attempts+1,1000000)'
        );

        $s->execute([$key, $bucket]);

        $s = $this->db->prepare(
            'SELECT attempts FROM auth_rate_limits WHERE rate_key=? AND window_start=?'
        );

        $s->execute([$key, $bucket]);

        $count = $s->fetchColumn();

        return $count !== false && (int) $count <= $limit;
    }
}
