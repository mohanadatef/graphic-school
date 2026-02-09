<?php

namespace Modules\Operations\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use Illuminate\Support\Facades\DB;
use Modules\Operations\Dashboard\Http\Requests\DashboardFilterRequest;
use Modules\Operations\Dashboard\Services\DashboardService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function __invoke(DashboardFilterRequest $request)
    {
        try {
            $data = $this->dashboardService->getDashboardData($request->validated());
            
            return ApiResponse::success(
                $data,
                'Dashboard data retrieved successfully'
            );
        } catch (\Illuminate\Database\QueryException $e) {
            // Re-throw to let Handler process it
            throw $e;
        } catch (\Exception $e) {
            Log::error('Error in DashboardController: ' . $e->getMessage());
            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Error loading dashboard data',
                config('app.debug') ? ['exception' => get_class($e), 'file' => $e->getFile(), 'line' => $e->getLine()] : [],
                500
            );
        }
    }

    public function getAllStudents()
    {
        try {
            $all_students = DB::table('users')
                ->where('role_id', 3)
                ->get();

            return ApiResponse::success(
                $all_students,
                'Students retrieved successfully'
            );

        } catch (\Illuminate\Database\QueryException $e) {
            // Database-related errors (connection lost, DB down, etc.)
            Log::error('Database error in getAllStudents: ' . $e->getMessage());

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Database error occurred',
                config('app.debug') ? ['exception' => get_class($e)] : [],
                500
            );

        } catch (\Exception $e) {
            // Any other unexpected error
            Log::error('Unexpected error in getAllStudents: ' . $e->getMessage());

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Failed to load students',
                config('app.debug') ? [
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ] : [],
                500
            );
        }
    }

    public function getAllInstructors()
    {
        try {
            $all_instructors = DB::table('users')
                ->where('role_id', 2)
                ->get();

            return ApiResponse::success(
                $all_instructors,
                'Instructors retrieved successfully'
            );

        } catch (\Illuminate\Database\QueryException $e) {
            // Database-related errors (connection lost, DB down, etc.)
            Log::error('Database error in getAllInstructors: ' . $e->getMessage());

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Database error occurred',
                config('app.debug') ? ['exception' => get_class($e)] : [],
                500
            );

        } catch (\Exception $e) {
            // Any other unexpected error
            Log::error('Unexpected error in getAllInstructors: ' . $e->getMessage());

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Failed to load instructors',
                config('app.debug') ? [
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ] : [],
                500
            );
        }
    }

    public function getAllAdmins()
    {
        try {
            $all_admins = DB::table('users')
                ->where('role_id', 1)
                ->get();

            return ApiResponse::success(
                $all_admins,
                'Admins retrieved successfully'
            );

        } catch (\Illuminate\Database\QueryException $e) {
            // Database-related errors (connection lost, DB down, etc.)
            Log::error('Database error in getAllAdmins: ' . $e->getMessage());

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Database error occurred',
                config('app.debug') ? ['exception' => get_class($e)] : [],
                500
            );

        } catch (\Exception $e) {
            // Any other unexpected error
            Log::error('Unexpected error in getAllAdmins: ' . $e->getMessage());

            return ApiResponse::error(
                config('app.debug') ? $e->getMessage() : 'Failed to load admins',
                config('app.debug') ? [
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ] : [],
                500
            );
        }
    }



}

