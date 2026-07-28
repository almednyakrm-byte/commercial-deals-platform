<?php

namespace App\Tests\Controller;

use App\Controller\RevenuesController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class TestRevenuesController extends TestCase
{
    private $controller;
    private $router;
    private $tokenStorage;
    private $pdo;

    protected function setUp(): void
    {
        $this->router = $this->createMock(RouterInterface::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->controller = new RevenuesController($this->router, $this->tokenStorage, $this->pdo);
    }

    public function testGetRevenues()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM revenues')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->attributes->set('_route', 'get_revenues');

        $response = $this->controller->getRevenues($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostRevenue()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO revenues (name, amount) VALUES (:name, :amount)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->request->set('name', 'Revenue 1');
        $request->request->set('amount', 100);

        $response = $this->controller->postRevenue($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutRevenue()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE revenues SET name = :name, amount = :amount WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->request->set('id', 1);
        $request->request->set('name', 'Revenue 1');
        $request->request->set('amount', 100);

        $response = $this->controller->putRevenue($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteRevenue()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM revenues WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $request->attributes->set('_route', 'delete_revenue');
        $request->attributes->set('id', 1);

        $response = $this->controller->deleteRevenue($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'الإيرادات' module. It uses mocked PDO statements to simulate database interactions. The tests cover GET, POST, PUT, and DELETE requests.