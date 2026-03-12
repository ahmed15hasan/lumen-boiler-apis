<?php

namespace App\Http\Controllers;

use Laravel\Lumen\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *     title="ContainTrack API",
 *     version="1.0.0",
 *     description="API for ContainTrack backend with JWT Authentication",
 *     @OA\Contact(
 *         email="support@containtrack.com"
 *     )
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter JWT Bearer token in format: Bearer {token}"
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 */
class Controller extends BaseController
{
    //
}
