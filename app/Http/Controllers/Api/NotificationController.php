<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class NotificationController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/api/v1/notifications",
     *     operationId="getNotifications",
     *     tags={"Notifications"},
     *     summary="Get user notifications",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function index(Request $request)
    {
        return $this->successResponse($request->user()->notifications()->latest()->get());
    }

    /**
     * @OA\Get(
     *     path="/api/v1/notifications/unread",
     *     operationId="getUnreadCount",
     *     tags={"Notifications"},
     *     summary="Get unread notification count",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function unreadCount(Request $request)
    {
        return $this->successResponse(['count' => $request->user()->unreadNotifications()->count()]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/notifications/mark-as-read",
     *     operationId="markNotificationsAsRead",
     *     tags={"Notifications"},
     *     summary="Mark all notifications as read",
     *     security={{ "bearerAuth": {} }},
     *     @OA\Response(response=200, description="Successful operation")
     * )
     */
    public function markAsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();
        return $this->successResponse(null, 'Notifications marked as read');
    }
}
