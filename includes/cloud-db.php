<?php
declare(strict_types=1);

// Enzonic's TLS proxy works with MySQLi on Windows; keep the app's small PDO-style API.
final class CloudDb {
    private mysqli $connection;

    public function __construct(array $config) {
        $db = mysqli_init();
        $db->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
        $db->ssl_set(null, null, null, null, null);
        @$db->real_connect($config['host'], $config['user'], $config['password'],
            $config['database'], (int)($config['port'] ?? 3306), null, MYSQLI_CLIENT_SSL);
        $this->connection = $db;
    }

    public function prepare(string $sql): CloudStatement {
        try {
            return new CloudStatement($this->connection->prepare($sql));
        } catch (mysqli_sql_exception $error) {
            throw self::pdoError($error);
        }
    }

    public function beginTransaction(): bool { return $this->connection->begin_transaction(); }
    public function commit(): bool { return $this->connection->commit(); }
    public function rollBack(): bool { return $this->connection->rollback(); }
    public function lastInsertId(): string { return (string)$this->connection->insert_id; }

    public static function pdoError(mysqli_sql_exception $error): PDOException {
        $wrapped = new PDOException($error->getMessage(), (int)$error->getCode(), $error);
        $wrapped->errorInfo = [$error->getSqlState(), $error->getCode(), $error->getMessage()];
        return $wrapped;
    }
}

final class CloudStatement implements IteratorAggregate {
    private ?mysqli_result $result = null;
    private int $affectedRows = 0;

    public function __construct(private mysqli_stmt $statement) {}

    public function execute(array $values = []): bool {
        try {
            if ($values) {
                $bindings = array_values($values);
                $this->statement->bind_param(str_repeat('s', count($bindings)), ...$bindings);
            }
            $this->statement->execute();
            $this->affectedRows = $this->statement->affected_rows;
            $result = $this->statement->get_result();
            $this->result = $result === false ? null : $result;
            return true;
        } catch (mysqli_sql_exception $error) {
            throw CloudDb::pdoError($error);
        }
    }

    public function fetch(): array|false { return $this->result?->fetch_assoc() ?? false; }
    public function fetchAll(): array { return $this->result?->fetch_all(MYSQLI_ASSOC) ?? []; }
    public function fetchColumn(int $column = 0): mixed {
        $row = $this->result?->fetch_row();
        return $row === null ? false : ($row[$column] ?? false);
    }
    public function rowCount(): int { return $this->affectedRows; }
    public function getIterator(): Traversable {
        while (($row = $this->fetch()) !== false) yield $row;
    }
}
