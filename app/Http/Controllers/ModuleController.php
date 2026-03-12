<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

/**
 * @OA\Schema(
 *     schema="Module",
 *     type="object",
 *     required={"name", "slug"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Products"),
 *     @OA\Property(property="slug", type="string", example="products"),
 *     @OA\Property(property="description", type="string", example="Product management module"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 * 
 * @OA\Schema(
 *     schema="ModuleInput",
 *     type="object",
 *     required={"name"},
 *     @OA\Property(property="name", type="string", example="Products"),
 *     @OA\Property(property="slug", type="string", example="products"),
 *     @OA\Property(property="description", type="string", example="Product management module")
 * )
 */
class ModuleController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/modules",
     *     summary="Get all modules",
     *     tags={"Modules"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/Module")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized")
     * )
     */
    public function index(): JsonResponse
    {
        $modules = Module::with('permissions')->get();
        
        return response()->json([
            'success' => true,
            'data' => $modules
        ], 200);
    }

    /**
     * @OA\Post(
     *     path="/api/modules",
     *     summary="Create a new module",
     *     tags={"Modules"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/ModuleInput")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Module created successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Module created successfully"),
     *             @OA\Property(property="data", ref="#/components/schemas/Module")
     *         )
     *     ),
     *     @OA\Response(response=400, description="Bad request"),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $this->validate($request, [
                'name' => 'required|string|max:255|unique:modules,name',
                'slug' => 'nullable|string|max:255|unique:modules,slug',
                'description' => 'nullable|string'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }

        $data = $request->all();
        
        // Auto-generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $module = Module::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Module created successfully',
            'data' => $module
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/modules/{id}",
     *     summary="Get a specific module",
     *     tags={"Modules"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Module")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Module not found")
     * )
     */
    public function show($id): JsonResponse
    {
        $module = Module::with('permissions')->find($id);

        if (!$module) {
            return response()->json([
                'success' => false,
                'message' => 'Module not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $module
        ], 200);
    }

    /**
     * @OA\Put(
     *     path="/api/modules/{id}",
     *     summary="Update a module",
     *     tags={"Modules"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/ModuleInput")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Module updated successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Module updated successfully"),
     *             @OA\Property(property="data", ref="#/components/schemas/Module")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Module not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(Request $request, $id): JsonResponse
    {
        $module = Module::find($id);

        if (!$module) {
            return response()->json([
                'success' => false,
                'message' => 'Module not found'
            ], 404);
        }

        try {
            $this->validate($request, [
                'name' => 'sometimes|required|string|max:255|unique:modules,name,' . $id,
                'slug' => 'sometimes|required|string|max:255|unique:modules,slug,' . $id,
                'description' => 'nullable|string'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }

        $data = $request->only(['name', 'slug', 'description']);
        
        // Auto-generate slug if name changed but slug not provided
        if ($request->has('name') && !$request->has('slug')) {
            $data['slug'] = Str::slug($request->name);
        }

        $module->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Module updated successfully',
            'data' => $module
        ], 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/modules/{id}",
     *     summary="Delete a module",
     *     tags={"Modules"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Module deleted successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Module deleted successfully")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Module not found")
     * )
     */
    public function destroy($id): JsonResponse
    {
        $module = Module::find($id);

        if (!$module) {
            return response()->json([
                'success' => false,
                'message' => 'Module not found'
            ], 404);
        }

        $module->delete();

        return response()->json([
            'success' => true,
            'message' => 'Module deleted successfully'
        ], 200);
    }
}
