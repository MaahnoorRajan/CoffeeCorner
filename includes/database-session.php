<?php
declare(strict_types=1);

// Function instances cannot share PHP's default file-based sessions.
final class DatabaseSessionHandler implements SessionHandlerInterface, SessionUpdateTimestampHandlerInterface {
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false {
        $query = db()->prepare('SELECT payload FROM web_sessions WHERE session_id=? AND expires_at>UTC_TIMESTAMP()');
        $query->execute([$id]);
        $payload = $query->fetchColumn();
        return $payload === false ? '' : (string)$payload;
    }

    public function validateId(string $id): bool {
        $query = db()->prepare('SELECT 1 FROM web_sessions WHERE session_id=? AND expires_at>UTC_TIMESTAMP()');
        $query->execute([$id]);
        return $query->fetchColumn() !== false;
    }

    public function write(string $id, string $data): bool {
        $lifetime = (int)ini_get('session.gc_maxlifetime');
        $query = db()->prepare('INSERT INTO web_sessions (session_id,payload,expires_at) '
            . 'VALUES (?,?,DATE_ADD(UTC_TIMESTAMP(), INTERVAL ? SECOND)) '
            . 'ON DUPLICATE KEY UPDATE payload=VALUES(payload),expires_at=VALUES(expires_at)');
        return $query->execute([$id, $data, $lifetime]);
    }

    public function destroy(string $id): bool {
        $query = db()->prepare('DELETE FROM web_sessions WHERE session_id=?');
        return $query->execute([$id]);
    }

    public function updateTimestamp(string $id, string $data): bool {
        $lifetime = (int)ini_get('session.gc_maxlifetime');
        $query = db()->prepare('UPDATE web_sessions SET expires_at=DATE_ADD(UTC_TIMESTAMP(), INTERVAL ? SECOND) '
            . 'WHERE session_id=?');
        return $query->execute([$lifetime, $id]);
    }

    public function gc(int $max_lifetime): int|false {
        $query = db()->prepare('DELETE FROM web_sessions WHERE expires_at<=UTC_TIMESTAMP()');
        $query->execute();
        return $query->rowCount();
    }
}
