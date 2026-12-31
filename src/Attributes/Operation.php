<?php

namespace Vyuldashev\LaravelOpenApi\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Operation
{
    public ?string $id;

    /** @var array<string> */
    public array $tags;

    public ?string $method;

    public ?array $servers;
    public ?array $requestSchema = null;
    public ?array $responseSchema = null;

    /**
     * @param  string|null  $id
     * @param  array  $tags
     * @param  string|null  $method
     */
    public function __construct(?string $id = null, array $tags = [], ?string $method = null, ?array $servers = null, ?array $requestSchema = null, ?array $responseSchema = null)
    {
        $this->id = $id;
        $this->tags = $tags;
        $this->method = $method;
        $this->requestSchema = $requestSchema;
        $this->responseSchema = $responseSchema;
        $this->servers = $servers;
    }
}
