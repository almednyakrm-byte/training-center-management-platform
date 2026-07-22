<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Repository\CourseRepository;
use App\Entity\Course;
use App\Service\CourseService;

class Testدورات extends WebTestCase
{
    private $client;
    private $courseRepository;
    private $courseService;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->courseRepository = $this->createMock(CourseRepository::class);
        $this->courseService = $this->createMock(CourseService::class);
    }

    public function testGetCourses(): void
    {
        $this->courseRepository->method('findAll')->willReturn([
            new Course('Course 1'),
            new Course('Course 2'),
        ]);

        $this->courseService->method('getCourses')->willReturn($this->courseRepository);

        $this->client->request('GET', '/api/dorats');
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testGetCourse(): void
    {
        $course = new Course('Course 1');
        $this->courseRepository->method('find')->with(1)->willReturn($course);

        $this->courseService->method('getCourse')->willReturn($this->courseRepository);

        $this->client->request('GET', '/api/dorats/1');
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testCreateCourse(): void
    {
        $course = new Course('Course 1');
        $this->courseRepository->method('save')->with($course)->willReturn($course);

        $this->courseService->method('createCourse')->willReturn($this->courseRepository);

        $this->client->request('POST', '/api/dorats', ['name' => 'Course 1']);
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateCourse(): void
    {
        $course = new Course('Course 1');
        $this->courseRepository->method('find')->with(1)->willReturn($course);
        $this->courseRepository->method('save')->with($course)->willReturn($course);

        $this->courseService->method('updateCourse')->willReturn($this->courseRepository);

        $this->client->request('PUT', '/api/dorats/1', ['name' => 'Course 2']);
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testDeleteCourse(): void
    {
        $course = new Course('Course 1');
        $this->courseRepository->method('find')->with(1)->willReturn($course);
        $this->courseRepository->method('remove')->with($course)->willReturn(null);

        $this->courseService->method('deleteCourse')->willReturn($this->courseRepository);

        $this->client->request('DELETE', '/api/dorats/1');
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteCourseNotFound(): void
    {
        $this->courseRepository->method('find')->with(1)->willReturn(null);

        $this->courseService->method('deleteCourse')->willReturn($this->courseRepository);

        $this->client->request('DELETE', '/api/dorats/1');
        $response = $this->client->getResponse();

        $this->assertEquals(Response::HTTP_NOT_FOUND, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

- `testGetCourses`: Tests the GET request to retrieve all courses.
- `testGetCourse`: Tests the GET request to retrieve a specific course by ID.
- `testCreateCourse`: Tests the POST request to create a new course.
- `testUpdateCourse`: Tests the PUT request to update an existing course.
- `testDeleteCourse`: Tests the DELETE request to delete a course.
- `testDeleteCourseNotFound`: Tests the DELETE request when the course is not found.

Note that this is a basic example and you may need to adjust it according to your specific use case. Additionally, you should replace the mocked objects with real ones in a production environment.