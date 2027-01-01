<?php

declare(strict_types=1);

namespace Framework;

use ReflectionClass;
use RuntimeException;

final class Container
{
    private array $definitions = [];
    private array $instances = [];

    public function addDefinitions(array $definitions): void
    {
        $this->definitions = array_replace($this->definitions, $definitions);
    }

    public function get(string $id): object
    {
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        if (isset($this->definitions[$id])) {
            $instance = ($this->definitions[$id])($this);
            if (!is_object($instance)) {
                throw new RuntimeException("Container definition for {$id} did not return an object.");
            }

            return $this->instances[$id] = $instance;
        }

        $reflection = new ReflectionClass($id);
        if (!$reflection->isInstantiable()) {
            throw new RuntimeException("Class {$id} cannot be instantiated.");
        }

        $constructor = $reflection->getConstructor();
        if ($constructor === null) {
            return $this->instances[$id] = $reflection->newInstance();
        }

        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();
            if ($type === null || $type->isBuiltin()) {
                if ($parameter->isDefaultValueAvailable()) {
                    $arguments[] = $parameter->getDefaultValue();
                    continue;
                }
                throw new RuntimeException("Cannot resolve {$id}::\${$parameter->getName()}.");
            }
            $arguments[] = $this->get($type->getName());
        }

        return $this->instances[$id] = $reflection->newInstanceArgs($arguments);
    }
}
