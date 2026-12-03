<?php

abstract class BaseComponent
{
    protected string $version = '1.0.0';

    public function info(): array
{
    return [
        'component' => static::class,
        'version'   => $this->version,
        'status'    => 'Stable'
    ];
}
    protected array $config = [];

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    protected function get(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }

    protected function has(string $key): bool
    {
        return array_key_exists($key, $this->config);
    }

    abstract public function render(): string;

    public function __toString(): string
    {
        return $this->render();
    }
}


