<?php
/**
 * Database layer using PDO with prepared statements.
 */
class Database
{
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../Config/config.php';
            $db = $config['db'];
            $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset={$db['charset']}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            self::$instance = new PDO($dsn, $db['user'], $db['pass'], $options);
        }
        return self::$instance;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function insert(string $table, array $data): int
    {
        $data = self::normalize($data);
        $cols = array_keys($data);
        $quoted = array_map(fn($c) => "`$c`", $cols);
        $placeholders = array_map(fn($c) => ":$c", $cols);
        $sql = "INSERT INTO `$table` (" . implode(',', $quoted) . ") VALUES (" . implode(',', $placeholders) . ")";
        self::query($sql, $data);
        return (int) self::getConnection()->lastInsertId();
    }

    public static function update(string $table, array $data, array $where): int
    {
        $data = self::normalize($data);
        $where = self::normalize($where);
        $set = implode(', ', array_map(fn($c) => "`$c` = :$c", array_keys($data)));
        $cond = implode(' AND ', array_map(function ($c) use ($where) {
            return $where[$c] === null ? "`$c` IS NULL" : "`$c` = :w_$c";
        }, array_keys($where)));
        $sql = "UPDATE `$table` SET $set WHERE $cond";
        $params = $data;
        foreach ($where as $k => $v) {
            if ($v !== null) {
                $params["w_$k"] = $v;
            }
        }
        return self::query($sql, $params)->rowCount();
    }

    private static function normalize(array $data): array
    {
        foreach ($data as $k => $v) {
            if (is_string($v) && $v === '') {
                $data[$k] = null;
            }
        }
        return $data;
    }

    public static function softDelete(string $table, array $where): int
    {
        return self::update($table, ['deleted_at' => date('Y-m-d H:i:s')], $where);
    }
}
