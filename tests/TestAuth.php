<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use App\Auth\Register;
use App\Auth\Login;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockMethod;

class TestAuth extends TestCase
{
    private $auth;
    private $user;
    private $register;
    private $login;

    protected function setUp(): void
    {
        $this->auth = new Auth();
        $this->user = new User();
        $this->register = new Register();
        $this->login = new Login();
    }

    public function testUserRegistration()
    {
        $mockUser = $this->getMockBuilder(User::class)
            ->disableOriginalConstructor()
            ->getMock();

        $mockUser->method('save')
            ->willReturn(true);

        $this->register->setUser($mockUser);
        $result = $this->register->register('test@example.com', 'password123');
        $this->assertTrue($result);
    }

    public function testUserLogin()
    {
        $mockUser = $this->getMockBuilder(User::class)
            ->disableOriginalConstructor()
            ->getMock();

        $mockUser->method('login')
            ->willReturn(true);

        $this->login->setUser($mockUser);
        $result = $this->login->login('test@example.com', 'password123');
        $this->assertTrue($result);
    }

    public function testUserLoginFailure()
    {
        $mockUser = $this->getMockBuilder(User::class)
            ->disableOriginalConstructor()
            ->getMock();

        $mockUser->method('login')
            ->willReturn(false);

        $this->login->setUser($mockUser);
        $result = $this->login->login('test@example.com', 'password123');
        $this->assertFalse($result);
    }

    public function testUserRegistrationFailure()
    {
        $mockUser = $this->getMockBuilder(User::class)
            ->disableOriginalConstructor()
            ->getMock();

        $mockUser->method('save')
            ->willReturn(false);

        $this->register->setUser($mockUser);
        $result = $this->register->register('test@example.com', 'password123');
        $this->assertFalse($result);
    }
}


This test file includes four test methods:

- `testUserRegistration`: Tests the registration process by mocking the `User` class to return `true` when saving the user.
- `testUserLogin`: Tests the login process by mocking the `User` class to return `true` when logging in.
- `testUserLoginFailure`: Tests the login process by mocking the `User` class to return `false` when logging in.
- `testUserRegistrationFailure`: Tests the registration process by mocking the `User` class to return `false` when saving the user.

Each test method uses the `getMockBuilder` method to create a mock object for the `User` class. The `method` method is then used to specify the behavior of the `save` or `login` method, depending on the test. The `setUser` method is used to set the mock user object on the `Register` or `Login` class. The `register` or `login` method is then called, and the result is asserted using the `assertTrue` or `assertFalse` method.