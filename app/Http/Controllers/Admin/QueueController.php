<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Queue;
use App\Services\QueueService;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    protected QueueService $queueService;

    public function __construct(QueueService $queueService)
    {
        $this->queueService = $queueService;
    }

    public function index(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $status = $request->input('status');

        $query = Queue::with([
            'vehicle.category',
            'booking.customer',
            'booking.package',
            'booking.service',
            'booking.addons',
            'washProcess.washer',
        ])
        ->where('queue_date', $date);

        if ($status) {
            $query->where('status', $status);
        }

        $queues = $query->orderBy('is_priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.queue.index', compact('queues', 'date', 'status'));
    }

    public function call(Queue $queue)
    {
        $this->queueService->callQueue($queue);
        return back()->with('success', "Nomor antrean {$queue->queue_number} ({$queue->vehicle->plate_number}) berhasil dipanggil!");
    }

    public function togglePriority(Queue $queue)
    {
        $queue->is_priority = !$queue->is_priority;
        $queue->save();

        AuditLog::log(
            'UPDATE_PRIORITY',
            'QUEUE',
            "Status prioritas antrean {$queue->queue_number} diubah menjadi: " . ($queue->is_priority ? 'PRIORITAS' : 'REGULER')
        );

        return back()->with('success', "Prioritas antrean {$queue->queue_number} berhasil diperbarui.");
    }
}
