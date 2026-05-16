<?php

namespace App\Http\Controllers;

use App\Services\Widgets\WidgetManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WidgetController extends Controller
{
    protected WidgetManager $widgetManager;

    public function __construct(WidgetManager $widgetManager)
    {
        $this->widgetManager = $widgetManager;
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $widgets = $this->widgetManager->resolveWidgets($user);

        return response()->json([
            'success' => true,
            'data' => $widgets,
            'count' => count($widgets),
        ]);
    }

    public function show(string $widgetKey, Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$this->widgetManager->isWidgetVisible($widgetKey, $user)) {
            return response()->json([
                'success' => false,
                'message' => 'Widget not accessible',
            ], 403);
        }

        $data = $this->widgetManager->getWidgetData($widgetKey, $user);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function byProfile(string $profile, Request $request): JsonResponse
    {
        $user = $request->user();
        $widgets = $this->widgetManager->resolveByProfile($profile, $user);

        return response()->json([
            'success' => true,
            'profile' => $profile,
            'data' => $widgets,
            'count' => count($widgets),
        ]);
    }

    public function byType(string $type, Request $request): JsonResponse
    {
        $user = $request->user();
        $widgets = $this->widgetManager->resolveByType($type, $user);

        return response()->json([
            'success' => true,
            'type' => $type,
            'data' => $widgets,
            'count' => count($widgets),
        ]);
    }

    public function critical(Request $request): JsonResponse
    {
        $user = $request->user();
        $widgets = $this->widgetManager->resolveCritical($user);

        return response()->json([
            'success' => true,
            'data' => $widgets,
            'count' => count($widgets),
        ]);
    }

    public function invalidate(string $widgetKey, Request $request): JsonResponse
    {
        $this->widgetManager->invalidateWidget($widgetKey, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Widget cache invalidated',
        ]);
    }
}
