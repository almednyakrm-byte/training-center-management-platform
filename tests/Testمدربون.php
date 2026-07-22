<?php

namespace App\Tests\Controller;

use App\Controller\مدربونController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Paginator\PaginatorInterface;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class Testمدربون extends TestCase
{
    private $controller;
    private $router;
    private $tokenStorage;
    private $paginator;

    protected function setUp(): void
    {
        $this->router = $this->createMock(RouterInterface::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->paginator = $this->createMock(PaginatorInterface::class);
        $this->controller = new مدربونController($this->router, $this->tokenStorage, $this->paginator);
    }

    public function testGetAll()
    {
        $request = new Request();
        $request->attributes->set('page', 1);

        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مدربون')
            ->willReturn($pdo);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([]);

        $pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مدربون')
            ->willReturn($stmt);

        $response = $this->controller->getAll($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetOne()
    {
        $request = new Request();
        $request->attributes->set('id', 1);

        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مدربون WHERE id = :id')
            ->willReturn($pdo);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn([]);

        $pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مدربون WHERE id = :id')
            ->willReturn($stmt);

        $response = $this->controller->getOne($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreate()
    {
        $request = new Request();
        $request->request->set('name', 'John Doe');
        $request->request->set('email', 'john@example.com');

        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مدربون (name, email) VALUES (:name, :email)')
            ->willReturn($pdo);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'John Doe', 'email' => 'john@example.com']);

        $pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مدربون (name, email) VALUES (:name, :email)')
            ->willReturn($stmt);

        $response = $this->controller->create($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdate()
    {
        $request = new Request();
        $request->attributes->set('id', 1);
        $request->request->set('name', 'Jane Doe');
        $request->request->set('email', 'jane@example.com');

        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مدربون SET name = :name, email = :email WHERE id = :id')
            ->willReturn($pdo);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'Jane Doe', 'email' => 'jane@example.com', 'id' => 1]);

        $pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مدربون SET name = :name, email = :email WHERE id = :id')
            ->willReturn($stmt);

        $response = $this->controller->update($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDelete()
    {
        $request = new Request();
        $request->attributes->set('id', 1);

        $pdo = $this->createMock(\PDO::class);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مدربون WHERE id = :id')
            ->willReturn($pdo);

        $stmt = $this->createMock(\PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مدربون WHERE id = :id')
            ->willReturn($stmt);

        $response = $this->controller->delete($request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'مدربون' module. It uses mocked PDO statements to simulate database interactions. The tests verify that the controller returns the correct HTTP status codes for each operation.