<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Queue;
use App\Models\User;
use App\Models\WashProcess;
use Illuminate\Support\Facades\DB;

class QueueService
{
    /**
     * Mengambil daftar antrean aktif hari ini dengan sorting prioritas & waktu
     */
    public function getActiveQueues()
    {
        return Queue::with([
            'booking.customer',
            'booking.package',
            'booking.service',
            'booking.addons',
            'vehicle.category',
            'washProcess.washer',
        ])
        ->where('queue_date', now()->toDateString())
        ->whereIn('status', ['WAITING', 'CALLED', 'WASHING', 'FINISHING'])
        ->orderBy('is_priority', 'desc')
        ->orderBy('created_at', 'asc')
        ->get();
    }

    /**
     * Memanggil antrean (Kasir / Petugas memanggil kendaraan)
     */
    public function callQueue(Queue $queue): bool
    {
        return DB::transaction(function () use ($queue) {
            $queue->update([
                'status' => 'CALLED',
                'called_at' => now(),
            ]);

            $queue->booking->update(['status' => 'CALLED']);

            AuditLog::log(
                'CALL',
                'QUEUE',
                "Antrean {$queue->queue_number} ({$queue->vehicle->plate_number}) dipanggil menuju bay cuci."
            );

            return true;
        });
    }

    /**
     * Petugas mengambil tugas & mulai mencuci
     */
    public function startWashing(Queue $queue, User $washer): WashProcess
    {
        return DB::transaction(function () use ($queue, $washer) {
            $queue->update(['status' => 'WASHING']);
            $queue->booking->update(['status' => 'WASHING']);

            $washProcess = WashProcess::updateOrCreate(
                ['queue_id' => $queue->id],
                [
                    'booking_id' => $queue->booking_id,
                    'washer_user_id' => $washer->id,
                    'status' => 'WASHING',
                    'started_at' => now(),
                ]
            );

            AuditLog::log(
                'START_WASH',
                'OPERATIONAL',
                "Petugas {$washer->name} mulai mencuci antrean {$queue->queue_number} ({$queue->vehicle->plate_number})."
            );

            return $washProcess;
        });
    }

    /**
     * Petugas beralih ke tahap finishing (pengeringan, vacuum, semir ban)
     */
    public function moveToFinishing(Queue $queue): WashProcess
    {
        return DB::transaction(function () use ($queue) {
            $queue->update(['status' => 'FINISHING']);
            $queue->booking->update(['status' => 'FINISHING']);

            $washProcess = $queue->washProcess;
            if ($washProcess) {
                $washProcess->update([
                    'status' => 'FINISHING',
                    'finishing_at' => now(),
                ]);
            }

            AuditLog::log(
                'FINISHING',
                'OPERATIONAL',
                "Antrean {$queue->queue_number} ({$queue->vehicle->plate_number}) masuk tahap Finishing."
            );

            return $washProcess;
        });
    }

    /**
     * Petugas menyelesaikan seluruh proses pencucian
     */
    public function completeWashing(Queue $queue): WashProcess
    {
        return DB::transaction(function () use ($queue) {
            $queue->update(['status' => 'COMPLETED']);
            $queue->booking->update(['status' => 'COMPLETED']);

            $washProcess = $queue->washProcess;
            if ($washProcess) {
                $washProcess->update([
                    'status' => 'COMPLETED',
                    'completed_at' => now(),
                ]);
            }

            AuditLog::log(
                'COMPLETE_WASH',
                'OPERATIONAL',
                "Antrean {$queue->queue_number} ({$queue->vehicle->plate_number}) SELESAI DICUCI dan siap ke Kasir."
            );

            return $washProcess;
        });
    }
}
