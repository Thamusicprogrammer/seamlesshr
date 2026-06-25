<?php
/**
 * ============================================================
 *  includes/db.php
 *  Database connection & query abstraction (PDO singleton)
 * ============================================================
 */

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    http_response_code(403); exit('Direct access forbidden.');
}

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;
    private int $queryCount = 0;

    // ── Constructor ─────────────────────────────────────────────────────────
    private function __construct()
    {
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_PERSISTENT         => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci,
                                             time_zone = '+01:00'",  // WAT — West Africa Time
        ];

        try {
            $this->pdo = new PDO(DB_DSN, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log full error, show generic message to user
            self::logError('DB_CONNECT', $e->getMessage());
            if (APP_DEBUG) {
                throw new RuntimeException('Database connection failed: ' . $e->getMessage());
            }
            http_response_code(503);
            exit('Service temporarily unavailable. Please try again later.');
        }
    }

    // ── Singleton getter ─────────────────────────────────────────────────────
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Prevent cloning / unserialization
    private function __clone() {}
    public function __wakeup() { throw new RuntimeException('Cannot unserialize singleton.'); }

    // ── Raw PDO access (for advanced use) ───────────────────────────────────
    public function getPdo(): PDO
    {
        return $this->pdo;
    }

    // ════════════════════════════════════════════════════════════════════════
    //  CORE QUERY METHODS
    // ════════════════════════════════════════════════════════════════════════

    /**
     * Execute any SQL with optional bound parameters.
     * Returns the PDOStatement on success.
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $this->queryCount++;
            return $stmt;
        } catch (PDOException $e) {
            self::logError('DB_QUERY', $e->getMessage(), $sql, $params);
            if (APP_DEBUG) {
                throw new RuntimeException('Query failed: ' . $e->getMessage() . ' | SQL: ' . $sql);
            }
            throw new RuntimeException('A database error occurred. Please try again.');
        }
    }

    /**
     * Fetch a single row. Returns array or null.
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $row = $this->query($sql, $params)->fetch();
        return $row ?: null;
    }

    /**
     * Fetch all rows. Returns array of arrays.
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Fetch a single column value from the first row.
     */
    public function fetchColumn(string $sql, array $params = [], int $col = 0): mixed
    {
        return $this->query($sql, $params)->fetchColumn($col);
    }

    /**
     * Execute INSERT/UPDATE/DELETE. Returns affected row count.
     */
    public function execute(string $sql, array $params = []): int
    {
        return $this->query($sql, $params)->rowCount();
    }

    /**
     * Insert a row and return the new auto-increment ID.
     */
    public function insert(string $table, array $data): int|string
    {
        $cols        = array_keys($data);
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $colList     = implode(', ', array_map(fn($c) => "`$c`", $cols));

        $sql = "INSERT INTO `{$table}` ({$colList}) VALUES ({$placeholders})";
        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    /**
     * Update rows matching $where conditions.
     * $where = ['id' => 5]  →  WHERE `id` = ?
     * Returns number of affected rows.
     */
    public function update(string $table, array $data, array $where): int
    {
        $set   = implode(', ', array_map(fn($c) => "`{$c}` = ?", array_keys($data)));
        $cond  = implode(' AND ', array_map(fn($c) => "`{$c}` = ?", array_keys($where)));
        $sql   = "UPDATE `{$table}` SET {$set} WHERE {$cond}";
        return $this->execute($sql, [...array_values($data), ...array_values($where)]);
    }

    /**
     * Soft-delete helper (sets deleted_at timestamp if column exists).
     * Falls back to hard delete if no deleted_at column.
     */
    public function delete(string $table, array $where, bool $soft = false): int
    {
        $cond = implode(' AND ', array_map(fn($c) => "`{$c}` = ?", array_keys($where)));

        if ($soft) {
            $sql = "UPDATE `{$table}` SET `deleted_at` = NOW() WHERE {$cond}";
        } else {
            $sql = "DELETE FROM `{$table}` WHERE {$cond}";
        }

        return $this->execute($sql, array_values($where));
    }

    /**
     * Check if a row exists.
     */
    public function exists(string $table, array $where): bool
    {
        $cond = implode(' AND ', array_map(fn($c) => "`{$c}` = ?", array_keys($where)));
        $sql  = "SELECT 1 FROM `{$table}` WHERE {$cond} LIMIT 1";
        return (bool) $this->fetchColumn($sql, array_values($where));
    }

    /**
     * Count rows matching conditions.
     */
    public function count(string $table, array $where = []): int
    {
        if (empty($where)) {
            return (int) $this->fetchColumn("SELECT COUNT(*) FROM `{$table}`");
        }
        $cond = implode(' AND ', array_map(fn($c) => "`{$c}` = ?", array_keys($where)));
        return (int) $this->fetchColumn(
            "SELECT COUNT(*) FROM `{$table}` WHERE {$cond}",
            array_values($where)
        );
    }


    // ════════════════════════════════════════════════════════════════════════
    //  TRANSACTIONS
    // ════════════════════════════════════════════════════════════════════════

    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    public function commit(): void
    {
        $this->pdo->commit();
    }

    public function rollback(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    /**
     * Run a callable inside a transaction.
     * Automatically commits on success or rolls back on exception.
     *
     * Usage:
     *   $db->transaction(function($db) {
     *       $db->insert('employees', [...]);
     *       $db->insert('users',     [...]);
     *   });
     */
    public function transaction(callable $callback): mixed
    {
        $this->beginTransaction();
        try {
            $result = $callback($this);
            $this->commit();
            return $result;
        } catch (Throwable $e) {
            $this->rollback();
            throw $e;
        }
    }


    // ════════════════════════════════════════════════════════════════════════
    //  PAGINATION HELPER
    // ════════════════════════════════════════════════════════════════════════

    /**
     * Returns paginated result set + metadata.
     *
     * @return array{data: array, total: int, page: int, per_page: int,
     *               total_pages: int, has_prev: bool, has_next: bool}
     */
    public function paginate(
        string $sql,
        array  $params   = [],
        int    $page     = 1,
        int    $perPage  = RECORDS_PER_PAGE
    ): array {
        $page    = max(1, $page);
        $perPage = max(1, min($perPage, 200));   // cap at 200 rows
        $offset  = ($page - 1) * $perPage;

        // Total count (strip ORDER BY for performance)
        $countSql = 'SELECT COUNT(*) FROM (' . preg_replace('/ORDER\s+BY.+$/is', '', $sql) . ') AS _cnt';
        $total    = (int) $this->fetchColumn($countSql, $params);

        // Actual data
        $data = $this->fetchAll($sql . " LIMIT {$perPage} OFFSET {$offset}", $params);

        $totalPages = $total > 0 ? (int) ceil($total / $perPage) : 1;

        return [
            'data'        => $data,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages,
            'has_prev'    => $page > 1,
            'has_next'    => $page < $totalPages,
        ];
    }


    // ════════════════════════════════════════════════════════════════════════
    //  DIAGNOSTICS
    // ════════════════════════════════════════════════════════════════════════

    public function getQueryCount(): int
    {
        return $this->queryCount;
    }

    public function ping(): bool
    {
        try {
            $this->pdo->query('SELECT 1');
            return true;
        } catch (PDOException) {
            return false;
        }
    }


    // ════════════════════════════════════════════════════════════════════════
    //  INTERNAL ERROR LOGGING
    // ════════════════════════════════════════════════════════════════════════

    private static function logError(
        string $type,
        string $message,
        string $sql    = '',
        array  $params = []
    ): void {
        $logFile = defined('LOG_ERROR') ? LOG_ERROR : sys_get_temp_dir() . '/clsn_hr_error.log';
        $entry   = sprintf(
            "[%s] [%s] %s%s%s\n",
            date('Y-m-d H:i:s'),
            $type,
            $message,
            $sql    ? " | SQL: {$sql}" : '',
            $params ? ' | Params: ' . json_encode($params) : ''
        );
        @error_log($entry, 3, $logFile);
    }
}


// ── Convenience alias ────────────────────────────────────────────────────────
// Use db() anywhere instead of Database::getInstance()
function db(): Database
{
    return Database::getInstance();
}