<?php

/**
 * Database Connection Class
 * Handles all database operations with prepared statements
 */

class Database
{
    private $connection;
    private $stmt;

    public function __construct()
    {
        $this->connect();
    }

    private function connect()
    {
        try {
            $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

            $this->connection->set_charset('utf8mb4');

            if ($this->connection->connect_error) {
                throw new Exception('Database connection failed: ' . $this->connection->connect_error);
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            die('Database connection failed. Please try again later.');
        }
    }

    /**
     * Execute SELECT query
     */
    public function select($query, $params = [])
    {
        try {
            $this->stmt = $this->connection->prepare($query);

            if (!$this->stmt) {
                throw new Exception('Prepare failed: ' . $this->connection->error);
            }

            if (!empty($params)) {
                $types = '';
                foreach ($params as $param) {
                    if (is_int($param)) {
                        $types .= 'i';
                    } elseif (is_float($param)) {
                        $types .= 'd';
                    } else {
                        $types .= 's';
                    }
                }
                $this->stmt->bind_param($types, ...$params);
            }

            if (!$this->stmt->execute()) {
                throw new Exception('Execute failed: ' . $this->stmt->error);
            }

            return $this->stmt->get_result();
        } catch (Exception $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    /**
     * Execute INSERT, UPDATE, DELETE queries
     */
    public function execute($query, $params = [])
    {
        try {
            $this->stmt = $this->connection->prepare($query);

            if (!$this->stmt) {
                throw new Exception('Prepare failed: ' . $this->connection->error);
            }

            if (!empty($params)) {
                $types = '';
                foreach ($params as $param) {
                    if (is_int($param)) {
                        $types .= 'i';
                    } elseif (is_float($param)) {
                        $types .= 'd';
                    } else {
                        $types .= 's';
                    }
                }
                $this->stmt->bind_param($types, ...$params);
            }

            if (!$this->stmt->execute()) {
                throw new Exception('Execute failed: ' . $this->stmt->error);
            }

            return [
                'success' => true,
                'affected_rows' => $this->stmt->affected_rows,
                'insert_id' => $this->stmt->insert_id,
            ];
        } catch (Exception $e) {
            error_log($e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Close database connection
     */
    public function close()
    {
        if ($this->stmt) {
            $this->stmt->close();
        }
        if ($this->connection) {
            $this->connection->close();
        }
    }

    public function __destruct()
    {
        $this->close();
    }
}
