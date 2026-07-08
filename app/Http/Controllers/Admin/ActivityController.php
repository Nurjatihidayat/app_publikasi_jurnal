<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('causer')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.activities.index', compact('activities'));
    }
}
