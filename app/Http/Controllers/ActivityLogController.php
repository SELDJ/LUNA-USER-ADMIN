<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->trim();
        $perPage = min(20, max(5, (int) $request->input('per_page', 10)));

        $query = ActivityLog::query()->orderByDesc('created_at');

        if ($search->isNotEmpty()) {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('activity', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate($perPage);

        $data = collect($logs->items())->map(function (ActivityLog $log) {
            return [
                'id'              => $log->id,
                'user_id'         => $log->user_id,
                'username'        => $log->username,
                'activity'        => $log->activity,
                'created_at'      => $log->created_at?->toDateTimeString(),
                'formatted_time'  => $log->created_at?->format('F j, Y, g:i A'),
            ];
        });

        return response()->json([
            'success' => true,
            'data'    => $data,
            'meta'    => [
                'page'        => $logs->currentPage(),
                'per_page'    => $logs->perPage(),
                'total'       => $logs->total(),
                'total_pages' => $logs->lastPage(),
            ],
        ]);
    }

    public function show(ActivityLog $activityLog): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'id'             => $activityLog->id,
                'username'       => $activityLog->username,
                'activity'       => $activityLog->activity,
                'created_at'     => $activityLog->created_at?->toDateTimeString(),
                'formatted_time' => $activityLog->created_at?->format('F j, Y, g:i A'),
            ],
        ]);
    }
}
