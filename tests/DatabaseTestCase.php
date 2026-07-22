<?php

declare(strict_types=1);

namespace IAW\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Base class for tests that exercise the database-backed functions in
 * Ejemplo_login/bd.php.
 *
 * It connects using the exact same constants that bd.php uses so that the
 * fixture data lives in the same database the functions under test read from.
 * If no database is reachable the tests are skipped rather than failing, which
 * keeps the suite usable in environments without MySQL/MariaDB.
 */
abstract class DatabaseTestCase extends TestCase
{
    protected \mysqli $db;

    protected function setUp(): void
    {
        parent::setUp();

        mysqli_report(MYSQLI_REPORT_OFF);
        $db = @mysqli_connect(SERVER_DB, USER_DB, PASS_DB, NAME_DB);

        if (!$db instanceof \mysqli) {
            $this->markTestSkipped(
                'No database available at ' . SERVER_DB . '/' . NAME_DB
                . ' (' . mysqli_connect_error() . ')'
            );
        }

        $this->db = $db;
        $this->resetTable();
    }

    protected function tearDown(): void
    {
        if (isset($this->db) && $this->db instanceof \mysqli) {
            @mysqli_query($this->db, 'DELETE FROM usuarios');
            @mysqli_close($this->db);
        }

        parent::tearDown();
    }

    /**
     * Start every test from an empty table so cases are independent.
     */
    protected function resetTable(): void
    {
        if (!mysqli_query($this->db, 'DELETE FROM usuarios')) {
            $this->markTestSkipped(
                'Could not prepare `usuarios` table: ' . mysqli_error($this->db)
            );
        }
    }

    /**
     * Insert a user directly (bypassing createUser) with a known hashed
     * password so login behaviour can be asserted deterministically.
     */
    protected function seedUser(
        string $id,
        string $plainPassword,
        string $name = 'Test User',
        string $email = 'test@example.com'
    ): void {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare(
            $this->db,
            'INSERT INTO usuarios (id, password, nombre, correo) VALUES (?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'ssss', $id, $hash, $name, $email);

        if (!mysqli_stmt_execute($stmt)) {
            $this->fail('Failed to seed user: ' . mysqli_stmt_error($stmt));
        }

        mysqli_stmt_close($stmt);
    }

    protected function countUsers(): int
    {
        $result = mysqli_query($this->db, 'SELECT COUNT(*) AS c FROM usuarios');
        $row = mysqli_fetch_assoc($result);

        return (int) $row['c'];
    }
}
