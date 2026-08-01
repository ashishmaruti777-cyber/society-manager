<?php
/**
 * Audit logging helper.
 */
class AuditLog
{
    public static function write(string $action, string $entity, ?int $entityId, string $description, ?int $userId = null): void
    {
        Database::insert('audit_logs', [
            'user_id'     => $userId ?? Auth::id(),
            'action'      => $action,
            'entity'      => $entity,
            'entity_id'   => $entityId,
            'description' => $description,
            'ip'          => $_SERVER['REMOTE_ADDR'] ?? '',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
