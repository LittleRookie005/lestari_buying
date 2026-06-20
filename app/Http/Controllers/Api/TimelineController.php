<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\StatusTracker;
use Illuminate\Http\Request;

/**
 * TimelineController — endpoint untuk modal timeline di dashboard
 * 
 * Route: Route::get('/api/timeline/{module}/{id}', [TimelineController::class, 'show']);
 */
class TimelineController extends Controller
{
    public function show($module, $id)
    {
        $module = strtoupper($module);

        $allowed = ['PI','SO','PIF','RFQ','QTN','PO','INV','SJ'];
        if (!in_array($module, $allowed)) {
            return response()->json(['success' => false, 'message' => 'Invalid module'], 400);
        }

        $timeline = StatusTracker::getTimeline($module, $id);

        if (empty($timeline)) {
            return response()->json(['success' => false, 'message' => 'No data found']);
        }

        // Title & subtitle dari item pertama
        $first = $timeline[0] ?? null;
        $title    = $first ? ($first['label'] . ' — ' . ($first['code'] ?? $id)) : __('labels.document_timeline');
        $subtitle = $first && $first['date']
            ? __('labels.created_by') . ': ' . \Carbon\Carbon::parse($first['date'])->format('d M Y')
            : '';

        return response()->json([
            'success'  => true,
            'title'    => $title,
            'subtitle' => $subtitle,
            'timeline' => $timeline,
        ]);
    }
}