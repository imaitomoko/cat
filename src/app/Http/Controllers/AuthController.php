<?php

namespace App\Http\Controllers;

use App\Models\NewsList;
use App\Models\UserLesson; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $news = NewsList::where('post_date', '<=', $today) // 掲載開始日が今日以前
                        ->where('end_date', '>=', $today)  // 掲載終了日が今日以降
                        ->orderBy('post_date', 'asc')
                        ->get();

        $user = Auth::user();

        $targetClasses = [
            'Fish',
            'Panda',
            'Dolphin',
            'G1',
            'G2',
            'G3',
            'G4',
            'G5',
            'G6',
            'L1',
            'L2',
            'L3',
            'L4',
            'L5',
            'L6',
            'JL2',
            'JL3',
            'JL4',
            'JL5',
            'JL6',
        ];

        $showReportMenu = UserLesson::where('user_id', $user->id)
            ->whereHas('lesson.schoolClass', function ($query) use ($targetClasses) {
                $query->whereIn('class_name', $targetClasses);
            })
            ->exists();

        return view('index', compact('news', 'user', 'showReportMenu'));
    }
    //
}
