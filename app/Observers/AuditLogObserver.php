<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use App\Models\AuditLog;

class AuditLogObserver
{
    public function created(Model $model)
    {
        $this->log('created', $model);
    }

    public function updated(Model $model)
    {
        $this->log('updated', $model);
    }

    public function deleted(Model $model)
    {
        $this->log('deleted', $model);
    }

    protected function log(string $action, Model $model)
    {
        if (!auth()->check()) {
            return;
        }

        $oldValues = [];
        $newValues = [];

        if ($action === 'updated') {
            $changes = $model->getChanges();
            foreach ($changes as $key => $value) {
                if ($key !== 'updated_at') {
                    $oldValues[$key] = $model->getOriginal($key);
                    $newValues[$key] = $value;
                }
            }
        } elseif ($action === 'created') {
            $newValues = $model->getAttributes();
        } elseif ($action === 'deleted') {
            $oldValues = $model->getAttributes();
        }

        // Avoid logging if there are no meaningful changes (e.g., only updated_at changed)
        if ($action === 'updated' && empty($oldValues) && empty($newValues)) {
            return;
        }

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => class_basename($model),
            'model_id' => $model->getKey(),
            'old_values' => empty($oldValues) ? null : $oldValues,
            'new_values' => empty($newValues) ? null : $newValues,
        ]);
    }
}
