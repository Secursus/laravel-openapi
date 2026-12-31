<?php

namespace Vyuldashev\LaravelOpenApi\Tests\Builders;

use Illuminate\Support\Facades\Route;
use Vyuldashev\LaravelOpenApi\Attributes as OpenApi;
use Vyuldashev\LaravelOpenApi\Tests\TestCase;

class OperationsBuilderTest extends TestCase
{
    public function testActionWithoutDocBlockIsGenerated(): void
    {
        Route::get('/pets', [UndocumentedController::class, 'index']);

        self::assertSame(
            ['operationId' => 'listPets'],
            $this->generate()->toArray()['paths']['/pets']['get']
        );
    }

    public function testActionWithPathParameterAndWithoutDocBlockIsGenerated(): void
    {
        Route::get('/pets/{pet}', [UndocumentedController::class, 'show']);

        self::assertSame(
            [
                'operationId' => 'showPet',
                'parameters' => [
                    [
                        'name' => 'pet',
                        'in' => 'path',
                        'required' => true,
                        'schema' => [
                            'type' => 'integer',
                        ],
                    ],
                ],
            ],
            $this->generate()->toArray()['paths']['/pets/{pet}']['get']
        );
    }
}

#[OpenApi\PathItem]
class UndocumentedController
{
    #[OpenApi\Operation('listPets')]
    public function index()
    {
    }

    #[OpenApi\Operation('showPet')]
    public function show(int $pet)
    {
    }
}
