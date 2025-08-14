<?php

namespace Reyoctnes\Dotenv;

use Reyoctnes\Dotenv\Exception\InvalidPathException;

class Dotenv
{
    protected $path;
    protected $loader;

    public function __construct($path)
    {
        $this->path = $path;
        $this->loader = new Loader();
    }

    public function load()
    {
        if (!is_dir($this->path)) {
            throw new InvalidPathException(sprintf('%s does not exist', $this->path));
        }

        $filePath = rtrim($this->path, DIRECTORY_SEPARATOR).'/.env';

        if (!file_exists($filePath)) {
            throw new InvalidPathException(sprintf('Dotenv: Environment file .env not found in %s', $this->path));
        }

        $this->loader->load($filePath);

        return $this;
    }

    public function required($variables)
    {
        $this->loader->required($variables);

        return $this;
    }

    public function ifPresent($variables)
    {
        $this->loader->ifPresent($variables);

        return $this;
    }
}