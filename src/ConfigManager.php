<?php

namespace Framework;

use Exception;

class ConfigManager
{
    /** @var string[] $defaults  */
    public array $defaults = array('APP-ENV' => 'production');
    /** @var string[] $config */
    public array $config;
    /** @param string[] $config */
    public function __construct(array $config)
    {
        $this->config = array_merge($this->defaults, $config);
    }

    /**
     * @throws Exception
     */
    public function get(string $key): string
    {
        if (!isset($this->config[$key])) {
            throw new Exception('Config item: ' . $key . ' not set');
        }
        return $this->config[$key];
    }
    /**
     * @throws Exception
     */
    public function isProduction(): bool
    {
        return (strtoupper($this->get('APP_ENV')) === 'PRODUCTION');
    }
}
