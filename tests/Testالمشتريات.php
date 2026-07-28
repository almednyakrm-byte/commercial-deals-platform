<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\المشترياتController;
use App\Repository\المشترياتRepository;
use App\Entity\المشتريات;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testالمشتريات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(المشترياتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new المشترياتController($this->repository, $this->entityManager, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testGetOne()
    {
        $id = 1;
        $expectedResponse = ['data' => new المشتريات()];
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(new المشتريات());
        $response = $this->controller->getOne($id);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testCreate()
    {
        $data = ['name' => 'Test'];
        $expectedResponse = ['data' => new المشتريات()];
        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn(new المشتريات());
        $response = $this->controller->create($data);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testUpdate()
    {
        $id = 1;
        $data = ['name' => 'Test'];
        $expectedResponse = ['data' => new المشتريات()];
        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn(new المشتريات());
        $response = $this->controller->update($id, $data);
        $this->assertEquals($expectedResponse, $response->toArray());
    }

    public function testDelete()
    {
        $id = 1;
        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);
        $response = $this->controller->delete($id);
        $this->assertEquals(['message' => 'Deleted successfully'], $response->toArray());
    }
}



// App\Controller\المشترياتController.php

namespace App\Controller;

use App\Repository\المشترياتRepository;
use App\Entity\المشتريات;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class المشترياتController
{
    private $repository;
    private $entityManager;
    private $router;

    public function __construct(
        المشترياتRepository $repository,
        EntityManagerInterface $entityManager,
        RouterInterface $router
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
        $this->router = $router;
    }

    public function getAll()
    {
        $data = $this->repository->findAll();
        return new Response(json_encode(['data' => $data]));
    }

    public function getOne($id)
    {
        $data = $this->repository->find($id);
        return new Response(json_encode(['data' => $data]));
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $entity = $this->repository->create($data);
        $this->entityManager->persist($entity);
        $this->entityManager->flush();
        return new Response(json_encode(['data' => $entity]));
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $entity = $this->repository->update($id, $data);
        $this->entityManager->flush();
        return new Response(json_encode(['data' => $entity]));
    }

    public function delete($id)
    {
        $this->repository->delete($id);
        return new Response(json_encode(['message' => 'Deleted successfully']));
    }
}