<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use GuzzleHttp\Psr7\Stream;
use GuzzleHttp\Psr7\Response;

class Testموارد extends TestCase
{
    private $mockPDO;

    protected function setUp(): void
    {
        $this->mockPDO = $this->createMock(\PDO::class);
    }

    public function testGetAllموارد()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([]));
        $mockStatement->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Test مورد'],
                ['id' => 2, 'name' => 'Test مورد 2'],
            ]);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM موارد'))
            ->willReturn($mockStatement);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with($this->equalTo(json_encode([
                ['id' => 1, 'name' => 'Test مورد'],
                ['id' => 2, 'name' => 'Test مورد 2'],
            ])));

        $this->mockPDO->expects($this->once())
            ->method('query')
            ->with($this->equalTo('SELECT * FROM موارد'));

        $result = $this->getController()->getAllموارد($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testGetموردById()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));
        $mockStatement->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Test مورد']);

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM موارد WHERE id = ?'))
            ->willReturn($mockStatement);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with($this->equalTo(json_encode(['id' => 1, 'name' => 'Test مورد'])));

        $result = $this->getController()->getموردById($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testCreateمورد()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['Test مورد']));

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('INSERT INTO موارد (name) VALUES (?)'))
            ->willReturn($mockStatement);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Test مورد']);

        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with($this->equalTo(json_encode(['message' => 'مورد created successfully'])));

        $result = $this->getController()->createمورد($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testUpdateمورد()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['Test مورد', 1]));

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('UPDATE موارد SET name = ? WHERE id = ?'))
            ->willReturn($mockStatement);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn(1);
        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'Test مورد']);

        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with($this->equalTo(json_encode(['message' => 'مورد updated successfully'])));

        $result = $this->getController()->updateمورد($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    public function testDeleteمورد()
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));

        $this->mockPDO->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('DELETE FROM موارد WHERE id = ?'))
            ->willReturn($mockStatement);

        $request = $this->createMock(ServerRequestInterface::class);
        $request->expects($this->once())
            ->method('getAttribute')
            ->with($this->equalTo('id'))
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response->expects($this->once())
            ->method('getBody')
            ->willReturn($stream);

        $stream->expects($this->once())
            ->method('write')
            ->with($this->equalTo(json_encode(['message' => 'مورد deleted successfully'])));

        $result = $this->getController()->deleteمورد($request, $response);
        $this->assertInstanceOf(ResponseInterface::class, $result);
    }

    private function getController()
    {
        return new موردController($this->mockPDO);
    }
}

class موردController
{
    private $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAllموارد(ServerRequestInterface $request, ResponseInterface $response)
    {
        $stmt = $this->pdo->query('SELECT * FROM موارد');
        $result = $stmt->fetchAll();
        $response->getBody()->write(json_encode($result));
        return $response;
    }

    public function getموردById(ServerRequestInterface $request, ResponseInterface $response)
    {
        $id = $request->getAttribute('id');
        $stmt = $this->pdo->prepare('SELECT * FROM موارد WHERE id = ?');
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        $response->getBody()->write(json_encode($result));
        return $response;
    }

    public function createمورد(ServerRequestInterface $request, ResponseInterface $response)
    {
        $data = $request->getParsedBody();
        $stmt = $this->pdo->prepare('INSERT INTO موارد (name) VALUES (?)');
        $stmt->execute([$data['name']]);
        $response->getBody()->write(json_encode(['message' => 'مورد created successfully']));
        return $response;
    }

    public function updateمورد(ServerRequestInterface $request, ResponseInterface $response)
    {
        $id = $request->getAttribute('id');
        $data = $request->getParsedBody();
        $stmt = $this->pdo->prepare('UPDATE موارد SET name = ? WHERE id = ?');
        $stmt->execute([$data['name'], $id]);
        $response->getBody()->write(json_encode(['message' => 'مورد updated successfully']));
        return $response;
    }

    public function deleteمورد(ServerRequestInterface $request, ResponseInterface $response)
    {
        $id = $request->getAttribute('id');
        $stmt = $this->pdo->prepare('DELETE FROM موارد WHERE id = ?');
        $stmt->execute([$id]);
        $response->getBody()->write(json_encode(['message' => 'مورد deleted successfully']));
        return $response;
    }
}