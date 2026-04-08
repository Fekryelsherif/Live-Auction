<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Notifications",
 *     description="User Notifications Management"
 * )
 */
class NotificationEndpoints
{

    /**
     * @OA\Get(
     *     path="/api/notifications",
     *     summary="Get all notifications",
     *     tags={"Notifications"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Notification")
     *         )
     *     )
     * )
     */
    public function index() {}

    /**
     * @OA\Get(
     *     path="/api/notifications/unread",
     *     summary="Get unread notifications count",
     *     tags={"Notifications"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Unread count",
     *         @OA\JsonContent(
     *             @OA\Property(property="count", type="integer", example=3)
     *         )
     *     )
     * )
     */
    public function unread() {}

    /**
     * @OA\Post(
     *     path="/api/notifications/{id}/read",
     *     summary="Mark notification as read",
     *     tags={"Notifications"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Marked as read"
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Notification not found"
     *     )
     * )
     */
    public function mark() {}

    /**
     * @OA\Post(
     *     path="/api/notifications/read-all",
     *     summary="Mark all notifications as read",
     *     tags={"Notifications"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="All marked as read"
     *     )
     * )
     */
    public function markAll() {}

    /**
     * @OA\Delete(
     *     path="/api/notifications/{id}",
     *     summary="Delete notification",
     *     tags={"Notifications"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy() {}
}