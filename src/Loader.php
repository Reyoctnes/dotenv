<?php

namespace Reyoctnes\Dotenv;

use Reyoctnes\Dotenv\Exception\ValidationException;

class Loader
{
    protected $environmentVariables = [];

    public function load($filePath)
    {
        $this->ensureFileIsReadable($filePath);

        $lines = $this->readLinesFromFile($filePath);
        
        foreach ($lines as $line) {
            if (!$this->isComment($line) && $this->looksLikeSetter($line)) {
                $this->setEnvironmentVariable($line);
            }
        }

        return $this->environmentVariables;
    }

    public function required($variables)
    {
        $variables = is_array($variables) ? $variables : func_get_args();
        
        foreach ($variables as $variable) {
            if (!array_key_exists($variable, $this->environmentVariables)) {
                throw new ValidationException(sprintf(
                    'Dotenv: Required environment variable %s is missing',
                    $variable
                ));
            }
        }

        return $this;
    }

    protected function ensureFileIsReadable($filePath)
    {
        if (!is_readable($filePath)) {
            throw new InvalidPathException(sprintf('Dotenv: Unable to read the environment file at %s', $filePath));
        }
    }

    protected function readLinesFromFile($filePath)
    {
        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        return $lines === false ? [] : $lines;
    }

    protected function isComment($line)
    {
        return strpos(ltrim($line), '#') === 0;
    }

    protected function looksLikeSetter($line)
    {
        return strpos($line, '=') !== false;
    }

    protected function setEnvironmentVariable($line)
    {
        list($name, $value) = $this->splitCompoundStringIntoParts($line);
        
        $name = trim($name);
        $value = trim($value);

        $this->environmentVariables[$name] = $value;
        putenv("$name=$value");
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }

    protected function splitCompoundStringIntoParts($line)
    {
        $parts = explode('=', $line, 2);
        
        if (count($parts) !== 2) {
            return [$parts[0], ''];
        }

        // Handle quoted values
        if (preg_match('/^([\'"])(.*)\1$/s', $parts[1], $matches)) {
            return [$parts[0], $matches[2]];
        }

        return $parts;
    }
}