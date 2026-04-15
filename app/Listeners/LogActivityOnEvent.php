<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * مستمع الأحداث (Listener) - تسجيل النشاطات
 * يقوم بتسجيل النشاطات (Activity Logs) بشكل تلقائي عند وقوع أحداث معينة بالنظام.
 * يستخرج النموذج المرتبط بالحدث (طالب، حضور، درجة...) ويسجل تفاصيل الحركة بقاعدة البيانات.
 */
class LogActivityOnEvent implements ShouldQueue
{
    public function handle(object $event): void
    {
        // Generic activity logging for any event that has a model
        $model = null;
        $action = class_basename($event);

        // Try to extract model from common event property names
        foreach (['student', 'attendance', 'grade', 'homework', 'leaveRequest'] as $prop) {
            if (property_exists($event, $prop) && $event->$prop) {
                $model = $event->$prop;
                break;
            }
        }

        if ($model) {
            ActivityLog::create([
                'user_id' => auth()->id() ?? 1,
                'action' => strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $action)),
                'details' => "{$action} event fired for " . class_basename($model) . " #{$model->id}",
                'target_type' => get_class($model),
                'target_id' => $model->id,
            ]);
        }
    }
}
