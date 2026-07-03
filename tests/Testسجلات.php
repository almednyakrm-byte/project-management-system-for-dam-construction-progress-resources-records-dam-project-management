<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\SjllatController;
use App\Repository\SjllatRepository;
use App\Entity\Sjllat;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class TestSjllat extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(SjllatRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new SjllatController($this->repository, $this->entityManager);
    }

    public function testGetAllSjllats(): void
    {
        $sjllats = [
            new Sjllat('1', 'سجل 1'),
            new Sjllat('2', 'سجل 2'),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($sjllats);

        $response = $this->controller->getAllSjllats();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($sjllats), $response->getContent());
    }

    public function testGetSjllat(): void
    {
        $sjllat = new Sjllat('1', 'سجل 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn($sjllat);

        $response = $this->controller->getSjllat('1');

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($sjllat), $response->getContent());
    }

    public function testGetSjllatNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn(null);

        $this->controller->getSjllat('1');
    }

    public function testCreateSjllat(): void
    {
        $sjllat = new Sjllat('1', 'سجل 1');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($sjllat);

        $request = new Request([], [], ['sjllat' => ['id' => '1', 'name' => 'سجل 1']]);

        $response = $this->controller->createSjllat($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($sjllat), $response->getContent());
    }

    public function testUpdateSjllat(): void
    {
        $sjllat = new Sjllat('1', 'سجل 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn($sjllat);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($sjllat);

        $request = new Request([], [], ['sjllat' => ['id' => '1', 'name' => 'سجل 1']]);

        $response = $this->controller->updateSjllat('1', $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($sjllat), $response->getContent());
    }

    public function testUpdateSjllatNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn(null);

        $request = new Request([], [], ['sjllat' => ['id' => '1', 'name' => 'سجل 1']]);

        $this->controller->updateSjllat('1', $request);
    }

    public function testDeleteSjllat(): void
    {
        $sjllat = new Sjllat('1', 'سجل 1');

        $this->repository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn($sjllat);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($sjllat);

        $response = $this->controller->deleteSjllat('1');

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteSjllatNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn(null);

        $this->controller->deleteSjllat('1');
    }
}