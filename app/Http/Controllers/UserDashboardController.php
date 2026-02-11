<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisaApplication;

class UserDashboardController extends Controller
{
    public function index(Request $request, CmsFrontendController $cms)
    {
        $user = $request->user();

        // Sécurité (normalement déjà garanti par middleware auth)
        if (!$user) {
            return redirect()->route('login');
        }

        $applications = VisaApplication::query()
            ->where('user_id', $user->id)
            ->latest('created_at')
            ->get();

        $mainMenu = $cms->getMainMenu();

        $inProgressStatuses = [
            VisaApplication::STATUS_DRAFT,
            VisaApplication::STATUS_SUBMITTED,
            VisaApplication::STATUS_IN_REVIEW,
        ];

        $stats = [
            'total'      => $applications->count(),
            'en_cours'   => $applications->whereIn('status', $inProgressStatuses)->count(),
            'approuvees' => $applications->where('status', VisaApplication::STATUS_APPROVED)->count(),
            'refusees'   => $applications->where('status', VisaApplication::STATUS_REJECTED)->count(),
        ];

        return view('user.dashboard', [
            'user'         => $user,
            'applications' => $applications,
            'stats'        => $stats,
            'mainMenu'     => $mainMenu,
        ]);
    }
}
