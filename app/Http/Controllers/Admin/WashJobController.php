<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
use App\Services\QueueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WashJobController extends Controller
{
    protected QueueService $queueService;

    public function __construct(QueueService $queueService)
    {
        $this->queueService = $queueService;
    }

    public function index()
    {
        $today = now()->toDateString();
        $user = Auth::user();

        $waitingQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'booking.addons'])
            ->where('queue_date', $today)
            ->whereIn('status', ['WAITING', 'CALLED'])
            ->orderBy('is_priority', 'desc')
            ->orderBy('created_at', 'asc')
            ->get();

        $inWashQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'booking.addons', 'washProcess.washer'])
            ->where('queue_date', $today)
            ->where('status', 'WASHING')
            ->get();

        $finishingQueues = Queue::with(['vehicle.category', 'booking.customer', 'booking.package', 'booking.service', 'booking.addons', 'washProcess.washer'])
            ->where('queue_date', $today)
            ->where('status', 'FINISHING')
            ->get();

        $completedToday = Queue::with(['vehicle.category', 'booking.customer', 'washProcess'])
            ->where('queue_date', $today)
            ->whereIn('status', ['COMPLETED', 'PAID'])
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('admin.wash-jobs.index', compact(
            'waitingQueues',
            'inWashQueues',
            'finishingQueues',
            'completedToday'
        ));
    }

    public function startWash(Queue $queue)
    {
        $this->queueService->startWashing($queue, Auth::user());
        return back()->with('success', "Pencucian kendaraan {$queue->vehicle->plate_number} dimulai oleh " . Auth::user()->name);
    }

    public function moveToFinishing(Queue $queue)
    {
        $this->queueService->moveToFinishing($queue);
        return back()->with('success', "Kendaraan {$queue->vehicle->plate_number} masuk ke tahap Finishing (Pengeringan & Detailing).");
    }

    public function completeWash(Queue $queue)
    {
        $this->queueService->completeWashing($queue);
        return back()->with('success', "Pencucian kendaraan {$queue->vehicle->plate_number} SELESAI dan siap untuk pembayaran di Kasir.");
    }
}
