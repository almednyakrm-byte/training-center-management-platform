<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\متدربونController;
use App\Repository\متدربونRepository;
use App\Entity\متدربون;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use PHPUnit\Framework\MockObject\MockObject;

class Testمتدربون extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(متدربونRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new متدربونController($this->repository, $this->entityManager);
    }

    public function testGetAll(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById(): void
    {
        $expectedResponse = new JsonResponse(['data' => new متدربون()]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new متدربون());
        $response = $this->controller->getById(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetByIdNotFound(): void
    {
        $this->expectException(EntityNotFoundException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $this->controller->getById(1);
    }

    public function testCreate(): void
    {
        $expectedResponse = new JsonResponse(['data' => new متدربون()]);
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->isInstanceOf(متدربون::class));
        $this->entityManager->expects($this->once())
            ->method('flush');
        $request = new Request([], [], ['entity' => new متدربون()]);
        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate(): void
    {
        $expectedResponse = new JsonResponse(['data' => new متدربون()]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new متدربون());
        $this->entityManager->expects($this->once())
            ->method('flush');
        $request = new Request([], [], ['entity' => new متدربون()]);
        $response = $this->controller->update(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateNotFound(): void
    {
        $this->expectException(EntityNotFoundException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $request = new Request([], [], ['entity' => new متدربون()]);
        $this->controller->update(1, $request);
    }

    public function testDelete(): void
    {
        $expectedResponse = new JsonResponse(['message' => 'Deleted successfully']);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new متدربون());
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($this->isInstanceOf(متدربون::class));
        $this->entityManager->expects($this->once())
            ->method('flush');
        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteNotFound(): void
    {
        $this->expectException(EntityNotFoundException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $this->controller->delete(1);
    }
}


This test file covers the following scenarios:

1. `testGetAll`: Verifies that the `getAll` method returns a JSON response with an empty array when the repository's `findAll` method returns an empty array.
2. `testGetById`: Verifies that the `getById` method returns a JSON response with a `متدربون` object when the repository's `find` method returns a `متدربون` object.
3. `testGetByIdNotFound`: Verifies that the `getById` method throws an `EntityNotFoundException` when the repository's `find` method returns `null`.
4. `testCreate`: Verifies that the `create` method persists a new `متدربون` object and returns a JSON response with the created object.
5. `testUpdate`: Verifies that the `update` method updates an existing `متدربون` object and returns a JSON response with the updated object.
6. `testUpdateNotFound`: Verifies that the `update` method throws an `EntityNotFoundException` when the repository's `find` method returns `null`.
7. `testDelete`: Verifies that the `delete` method deletes a `متدربون` object and returns a JSON response with a success message.
8. `testDeleteNotFound`: Verifies that the `delete` method throws an `EntityNotFoundException` when the repository's `find` method returns `null`.

Note that this test file assumes that the `متدربونController` class has the following methods:

* `getAll`: Returns a JSON response with a list of `متدربون` objects.
* `getById`: Returns a JSON response with a single `متدربون` object.
* `create`: Creates a new `متدربون` object and returns a JSON response with the created object.
* `update`: Updates an existing `متدربون` object and returns a JSON response with the updated object.
* `delete`: Deletes a `متدربون` object and returns a JSON response with a success message.

Also, this test file assumes that the `متدربونRepository` class has the following methods:

* `findAll`: Returns a list of `متدربون` objects.
* `find`: Returns a single `متدربون` object.

Finally, this test file assumes that the `EntityManagerInterface` class has the following methods:

* `persist`: Persists a new `متدربون` object.
* `flush`: Flushes the entity manager.

Please note that this is a basic example and you may need to modify it to fit your specific use case.