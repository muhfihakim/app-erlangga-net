<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Radacct extends Model
{
    public const ACTIVE_HEARTBEAT_MINUTES = 15;

    protected $connection = 'radius';
    protected $table = 'radacct';
    protected $primaryKey = 'radacctid';
    public $timestamps = false;

    protected $fillable = [
        'acctsessionid',
        'acctuniqueid',
        'username',
        'realm',
        'nasipaddress',
        'nasportid',
        'nasporttype',
        'acctstarttime',
        'acctupdatetime',
        'acctstoptime',
        'acctinterval',
        'acctsessiontime',
        'acctauthentic',
        'connectinfo_start',
        'connectinfo_stop',
        'acctinputoctets',
        'acctoutputoctets',
        'calledstationid',
        'callingstationid',
        'acctterminatecause',
        'servicetype',
        'framedprotocol',
        'framedipaddress',
    ];

    protected $casts = [
        'acctstarttime' => 'datetime',
        'acctupdatetime' => 'datetime',
        'acctstoptime' => 'datetime',
        'acctsessiontime' => 'integer',
        'acctinputoctets' => 'integer',
        'acctoutputoctets' => 'integer',
    ];

    /**
     * Scope sesi yang benar-benar aktif (belum stop & masih mengirim interim-update / baru mulai).
     */
    public function scopeGenuinelyOnline($query, int $staleMinutes = self::ACTIVE_HEARTBEAT_MINUTES)
    {
        $cutoff = now()->subMinutes($staleMinutes);

        return $query->whereNull('acctstoptime')
            ->where(function ($q) use ($cutoff) {
                $q->where('acctupdatetime', '>=', $cutoff)
                    ->orWhere(function ($sub) use ($cutoff) {
                        $sub->whereNull('acctupdatetime')
                            ->where('acctstarttime', '>=', $cutoff);
                    });
            });
    }

    /**
     * Tutup sesi ghost/stale di radacct yang acctstoptime-nya tertinggal NULL.
     */
    public static function closeStaleSessions(?array $activeMikrotikUsernames = null, int $staleMinutes = self::ACTIVE_HEARTBEAT_MINUTES): int
    {
        $closed = 0;
        $cutoff = now()->subMinutes($staleMinutes);

        // 1. Tutup seluruh sesi yang tidak mendapat interim-update melewati batas toleransi
        $staleRows = static::whereNull('acctstoptime')
            ->where(function ($q) use ($cutoff) {
                $q->where('acctupdatetime', '<', $cutoff)
                    ->orWhere(function ($sub) use ($cutoff) {
                        $sub->whereNull('acctupdatetime')
                            ->where('acctstarttime', '<', $cutoff);
                    })
                    ->orWhere(function ($sub) {
                        $sub->whereNull('acctupdatetime')
                            ->whereNull('acctstarttime');
                    });
            })
            ->get(['radacctid', 'acctupdatetime', 'acctstarttime']);

        foreach ($staleRows as $row) {
            $stopTime = $row->acctupdatetime ?? $row->acctstarttime ?? now();
            $closed += static::where('radacctid', $row->radacctid)->update([
                'acctstoptime' => $stopTime,
                'acctterminatecause' => 'Lost-Service',
            ]);
        }

        // 2. Pada topologi single-router, sesi unclosed yang tidak ada di MikroTik aktif > 2 menit juga langsung ditutup
        if ($activeMikrotikUsernames !== null && Nas::count() <= 1) {
            $graceCutoff = now()->subMinutes(2);
            $ghostQuery = static::whereNull('acctstoptime')
                ->where(function ($q) use ($graceCutoff) {
                    $q->where('acctupdatetime', '<', $graceCutoff)
                        ->orWhere(function ($sub) use ($graceCutoff) {
                            $sub->whereNull('acctupdatetime')
                                ->where('acctstarttime', '<', $graceCutoff);
                        });
                });

            if (!empty($activeMikrotikUsernames)) {
                $ghostQuery->whereNotIn('username', $activeMikrotikUsernames);
            }

            foreach ($ghostQuery->get(['radacctid', 'acctupdatetime', 'acctstarttime']) as $row) {
                $stopTime = $row->acctupdatetime ?? $row->acctstarttime ?? now();
                $closed += static::where('radacctid', $row->radacctid)->update([
                    'acctstoptime' => $stopTime,
                    'acctterminatecause' => 'Lost-Service',
                ]);
            }
        }

        return $closed;
    }

    /**
     * Cek apakah sesi saat ini benar-benar sedang online/aktif.
     */
    public function getIsOnlineAttribute(): bool
    {
        if (!is_null($this->acctstoptime)) {
            return false;
        }

        $lastSeen = $this->acctupdatetime ?? $this->acctstarttime;
        if (!$lastSeen) {
            return false;
        }

        return $lastSeen->gte(now()->subMinutes(self::ACTIVE_HEARTBEAT_MINUTES));
    }

    /**
     * Format durasi waktu sesi menjadi format ramah manusia.
     */
    public function getFormattedSessionTimeAttribute(): string
    {
        $seconds = (int) $this->acctsessiontime;
        if ($seconds <= 0) {
            return '0 detik';
        }

        $days = floor($seconds / 86400);
        $hours = floor(($seconds % 86400) / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        $parts = [];
        if ($days > 0) $parts[] = $days . 'h';
        if ($hours > 0) $parts[] = $hours . 'j';
        if ($minutes > 0) $parts[] = $minutes . 'm';
        if (empty($parts) || ($days == 0 && count($parts) < 2)) {
            $parts[] = $secs . 'd';
        }

        return implode(' ', $parts);
    }

    /**
     * Format bytes menjadi KB / MB / GB.
     */
    public static function formatBytes(?int $bytes, int $precision = 2): string
    {
        $bytes = max(0, (float) $bytes);
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = $bytes > 0 ? floor(log($bytes, 1024)) : 0;
        $power = min($power, count($units) - 1);

        return number_format($bytes / (1024 ** $power), $precision, ',', '.') . ' ' . $units[$power];
    }
}
