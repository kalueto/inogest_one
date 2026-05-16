<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MenuBadgeService;
use Illuminate\Http\Request;

class MenuBadgeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        if (!$user || !$user->company_id) {
            return response()->json([]);
        }

        $badges = MenuBadgeService::getBadges($user->company_id);

        return response()->json($badges);
    }
}
