<?php

namespace Vyuldashev\LaravelOpenApi\Tests\Builders;

use Examples\Petstore\OpenApi\Responses\ErrorValidationResponse;
use Examples\Petstore\OpenApi\Schemas\PetSchema;
use Illuminate\Support\Collection;
use Vyuldashev\LaravelOpenApi\Builders\Components\Builder;
use Vyuldashev\LaravelOpenApi\Generator;
use Vyuldashev\LaravelOpenApi\Tests\TestCase;

class ComponentsBuilderTest extends TestCase
{
    public function testClassesAreSortedByNameWhateverTheFileOrder(): void
    {
        $builder = new class([__DIR__.'/../../examples/petstore/OpenApi/Schemas', __DIR__.'/../../examples/petstore/OpenApi/Responses']) extends Builder {
            public function classes(): Collection
            {
                return $this->getAllClasses(Generator::COLLECTION_DEFAULT);
            }
        };

        self::assertSame(
            [ErrorValidationResponse::class, PetSchema::class],
            $builder->classes()->values()->all()
        );
    }
}
