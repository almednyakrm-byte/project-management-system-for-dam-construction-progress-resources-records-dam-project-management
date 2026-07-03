<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\LoginService;
use App\Auth\RegisterService;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Connection;

class TestAuth extends TestCase
{
    private $authService;
    private $loginService;
    private $registerService;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->connection->method('connect')->willReturn(true);
        $this->connection->method('fetchAll')->willReturn([
            ['id' => 1, 'username' => 'test', 'password' => 'hashed_password'],
        ]);

        $this->loginService = $this->createMock(LoginService::class);
        $this->loginService->method('login')->willReturn(true);

        $this->registerService = $this->createMock(RegisterService::class);
        $this->registerService->method('register')->willReturn(true);

        $this->authService = new AuthService($this->connection, $this->loginService, $this->registerService);
    }

    public function testLoginSuccess()
    {
        $username = 'test';
        $password = 'hashed_password';

        $this->loginService->expects($this->once())
            ->method('login')
            ->with($username, $password)
            ->willReturn(true);

        $result = $this->authService->login($username, $password);
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'test';
        $password = 'wrong_password';

        $this->loginService->expects($this->once())
            ->method('login')
            ->with($username, $password)
            ->willReturn(false);

        $result = $this->authService->login($username, $password);
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'test';
        $password = 'hashed_password';

        $this->registerService->expects($this->once())
            ->method('register')
            ->with($username, $password)
            ->willReturn(true);

        $result = $this->authService->register($username, $password);
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'test';
        $password = 'wrong_password';

        $this->registerService->expects($this->once())
            ->method('register')
            ->with($username, $password)
            ->willReturn(false);

        $result = $this->authService->register($username, $password);
        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

1. Successful login
2. Failed login
3. Successful registration
4. Failed registration

It uses mocking to isolate the dependencies of the `AuthService` class, allowing us to test its behavior in isolation. The `assertEquals` and `assertTrue` assertions are used to verify the expected results.