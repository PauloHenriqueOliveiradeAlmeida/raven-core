<?php

namespace Raven\App;

use Raven\Http\Enums\HttpMethod;

class Application
{
    /**
     * @param class-string[] $controllers
     * @param string $basePath
     * @param ?HttpMethod[] $allowedMethods
     */
    public function __construct(
        public array $controllers,
        public string $basePath = "",
        public ?array $allowedMethods = [
            HttpMethod::POST,
            HttpMethod::GET,
            HttpMethod::PUT,
            HttpMethod::PATCH,
            HttpMethod::DELETE,
            HttpMethod::HEAD,
            HttpMethod::OPTIONS,
        ]
    ) {
    }
}