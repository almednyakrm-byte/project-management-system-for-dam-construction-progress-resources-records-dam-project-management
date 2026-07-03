<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ProjectsController;
use App\Repository\ProjectsRepository;
use App\Entity\Project;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class Testمشاريع extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(ProjectsRepository::class);
        $this->controller = new ProjectsController($this->repository);
    }

    public function testGetProjects(): void
    {
        $projects = [
            new Project('project1', 'description1'),
            new Project('project2', 'description2'),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($projects);

        $response = $this->controller->getProjects();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($projects), $response->getContent());
    }

    public function testGetProject(): void
    {
        $project = new Project('project1', 'description1');

        $this->repository->expects($this->once())
            ->method('findOneById')
            ->with(1)
            ->willReturn($project);

        $response = $this->controller->getProject(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($project), $response->getContent());
    }

    public function testCreateProject(): void
    {
        $project = new Project('project1', 'description1');

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO projects (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => 'project1', 'description' => 'description1']);

        $response = $this->controller->createProject(Request::create('/projects', 'POST', [], ['name' => 'project1', 'description' => 'description1']));

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateProject(): void
    {
        $project = new Project('project1', 'description1');

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE projects SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => 'project1', 'description' => 'description1', 'id' => 1]);

        $response = $this->controller->updateProject(1, Request::create('/projects/1', 'PUT', [], ['name' => 'project1', 'description' => 'description1']));

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteProject(): void
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM projects WHERE id = :id')
            ->willReturn($this->createMock('PDOStatement'));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $response = $this->controller->deleteProject(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1. `testGetProjects`: Verifies that the `getProjects` method returns a list of all projects.
2. `testGetProject`: Verifies that the `getProject` method returns a single project by ID.
3. `testCreateProject`: Verifies that the `createProject` method creates a new project.
4. `testUpdateProject`: Verifies that the `updateProject` method updates an existing project.
5. `testDeleteProject`: Verifies that the `deleteProject` method deletes a project.

Each test method uses the `createMock` method to create a mock object for the `PDO` and `ProjectsRepository` classes. The `expects` method is used to specify the expected behavior of the mock objects. The `assertThat` method is used to verify that the response from the controller matches the expected behavior.