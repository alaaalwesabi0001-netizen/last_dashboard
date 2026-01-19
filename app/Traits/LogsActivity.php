<?php

namespace App\Traits;

use App\Models\ProcessHistory;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Log a process activity
     *
     * @param string $processType (create, update, delete, view, login, logout)
     * @param string $process Description of the process
     * @param int|null $userId User ID (defaults to current user)
     * @return ProcessHistory
     */
    public static function logActivity($processType, $process, $userId = null)
    {
        $userId = $userId ?? Auth::id();
        
        return ProcessHistory::create([
            'user_id' => $userId,
            'process_type' => $processType,
            'process' => $process,
            'stats' => 1,
            'created_at' => now(),
            'updated_at' => null
        ]);
    }

    /**
     * Log create activity
     */
    public static function logCreate($modelName, $modelId = null, $userId = null)
    {
        $process = "تم إضافة {$modelName}";
        if ($modelId) {
            $process .= " (ID: {$modelId})";
        }
        return self::logActivity('create', $process, $userId);
    }

    /**
     * Log update activity
     */
    public static function logUpdate($modelName, $modelId = null, $userId = null)
    {
        $process = "تم تعديل {$modelName}";
        if ($modelId) {
            $process .= " (ID: {$modelId})";
        }
        return self::logActivity('update', $process, $userId);
    }

    /**
     * Log delete activity
     */
    public static function logDelete($modelName, $modelId = null, $userId = null)
    {
        $process = "تم حذف {$modelName}";
        if ($modelId) {
            $process .= " (ID: {$modelId})";
        }
        return self::logActivity('delete', $process, $userId);
    }

    /**
     * Log view activity
     */
    public static function logView($modelName, $modelId = null, $userId = null)
    {
        $process = "تم عرض {$modelName}";
        if ($modelId) {
            $process .= " (ID: {$modelId})";
        }
        return self::logActivity('view', $process, $userId);
    }
}

