<?php

namespace Framework;

class Request
{
    public string $method;
    public string $path;
    /** @var string[] */
    public array $queryParameters;
    /** @var array<string|string[]> */
    public array $postParameters;
    /** @var string[] */
    public array $routeParameters;

    /**
     * @param string $method
     * @param string $path
     * @param string[] $queryParameters
     * @param string[] $postParameters
     */
    public function __construct(string $method, string $path, array $queryParameters, array $postParameters)
    {
        $this->method = $method;
        $this->path = $path;
        $this->queryParameters = $queryParameters;
        $this->postParameters = $postParameters;
    }
    public function get(string $key): ?string
    {
        if (array_key_exists($key, $this->routeParameters)) {
            return $this->routeParameters[$key];
        }
        if (array_key_exists($key, $this->postParameters)) {
            return $this->postParameters[$key];
        }
        if (array_key_exists($key, $this->queryParameters)) {
            return $this->queryParameters[$key];
        }
        return null;
    }
    public function getMany(string $key): ?array
    {
        if (array_key_exists($key, $this->postParameters)) {
            if (is_array($this->postParameters[$key])) {
                return $this->postParameters[$key];
            }
            return array($this->postParameters[$key]);
        }
        return null;
    }
}
