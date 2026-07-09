<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LogHelper
{
    /**
     * Write an audit log entry.
     *
     * @param string $action
     * @param string $module
     * @param int|null $recordId
     * @param string|null $notes
     * @return \App\Models\ActivityLog
     */
    public static function write($action, $module, $recordId = null, $notes = null)
    {
        return ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'module' => $module,
            'record_id' => $recordId,
            'ip_address' => Request::ip(),
            'notes' => $notes,
        ]);
    }
}
