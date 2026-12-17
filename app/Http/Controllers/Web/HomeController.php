<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\Commodity;
use App\Models\ExtensionWorker;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Village;
use App\Services\KementanNewsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(KementanNewsService $news): View
    {
        return view('web.home', [
            'district' => Profile::district(),
            'activities' => Activity::published()->with(['category', 'photos'])
                ->orderByDesc('activity_date')->orderByDesc('id')->take(3)->get(),
            'commodities' => Commodity::active()->orderByRaw('image is null')->latest('id')->take(12)->get(),
            'photos' => ActivityPhoto::whereHas('activity', fn ($q) => $q->published())->latest('id')->take(6)->get(),
            'posts' => Post::published()->latest('published_at')->latest('id')->take(3)->get(),
            'news' => $news->latest(3),
            'stats' => [
                'desa' => Village::count(),
                'kegiatan' => Activity::published()->count(),
                'penyuluh' => ExtensionWorker::count(),
            ],
        ]);
    }
}
