<?php

declare(strict_types=1);

namespace IAW\Tests;

/**
 * Unit tests for the data-access functions defined in Ejemplo_login/bd.php.
 *
 * bd.php previously had no automated coverage at all; these tests exercise
 * every return branch of login(), createUser(), checkUserId() and checkEmail().
 */
final class BdTest extends DatabaseTestCase
{
    // ---------------------------------------------------------------------
    // login()
    // ---------------------------------------------------------------------

    public function testLoginReturnsZeroWithValidCredentials(): void
    {
        $this->seedUser('alice', 's3cret');

        $this->assertSame(0, login('alice', 's3cret'));
    }

    public function testLoginReturnsMinusOneWithWrongPassword(): void
    {
        $this->seedUser('alice', 's3cret');

        $this->assertSame(-1, login('alice', 'wrong-password'));
    }

    public function testLoginReturnsMinusTwoForUnknownUser(): void
    {
        $this->assertSame(-2, login('ghost', 'whatever'));
    }

    public function testLoginIsCaseSensitiveOnPassword(): void
    {
        $this->seedUser('alice', 'Secret');

        $this->assertSame(-1, login('alice', 'secret'));
    }

    // ---------------------------------------------------------------------
    // createUser()
    // ---------------------------------------------------------------------

    public function testCreateUserInsertsRowAndReturnsZero(): void
    {
        $result = createUser('bob', 'pw', 'Bob', 'bob@example.com');

        $this->assertSame(0, $result);
        $this->assertSame(1, $this->countUsers());
    }

    public function testCreateUserStoresHashedPasswordUsableByLogin(): void
    {
        createUser('carol', 'my-password', 'Carol', 'carol@example.com');

        // Password must be hashed (not stored in plain text) yet verifiable.
        $row = mysqli_fetch_assoc(
            mysqli_query($this->db, "SELECT password FROM usuarios WHERE id = 'carol'")
        );
        $this->assertNotSame('my-password', $row['password']);
        $this->assertTrue(password_verify('my-password', $row['password']));
        $this->assertSame(0, login('carol', 'my-password'));
    }

    public function testCreateUserReturnsMinusOneOnDuplicateId(): void
    {
        $this->assertSame(0, createUser('dave', 'pw', 'Dave', 'dave@example.com'));

        // id is the primary key, so a second insert with the same id fails.
        $this->assertSame(-1, createUser('dave', 'pw2', 'Dave 2', 'dave2@example.com'));
        $this->assertSame(1, $this->countUsers());
    }

    // ---------------------------------------------------------------------
    // checkUserId()
    // ---------------------------------------------------------------------

    public function testCheckUserIdReturnsZeroWhenUserDoesNotExist(): void
    {
        $this->assertSame(0, checkUserId('nobody'));
    }

    public function testCheckUserIdReturnsMinusOneWhenUserExists(): void
    {
        $this->seedUser('erin', 'pw', 'Erin', 'erin@example.com');

        $this->assertSame(-1, checkUserId('erin'));
    }

    // ---------------------------------------------------------------------
    // checkEmail()
    // ---------------------------------------------------------------------

    public function testCheckEmailReturnsZeroWhenEmailNotRegistered(): void
    {
        $this->assertSame(0, checkEmail('free@example.com'));
    }

    public function testCheckEmailReturnsMinusOneWhenEmailAlreadyRegistered(): void
    {
        $this->seedUser('frank', 'pw', 'Frank', 'frank@example.com');

        $this->assertSame(-1, checkEmail('frank@example.com'));
    }

    // ---------------------------------------------------------------------
    // integration of the create -> checks -> login flow
    // ---------------------------------------------------------------------

    public function testFullRegistrationThenLoginFlow(): void
    {
        $this->assertSame(0, checkUserId('grace'));
        $this->assertSame(0, checkEmail('grace@example.com'));

        $this->assertSame(0, createUser('grace', 'pw', 'Grace', 'grace@example.com'));

        $this->assertSame(-1, checkUserId('grace'));
        $this->assertSame(-1, checkEmail('grace@example.com'));
        $this->assertSame(0, login('grace', 'pw'));
    }
}
