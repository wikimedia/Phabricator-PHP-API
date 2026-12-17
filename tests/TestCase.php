<?php namespace Phabricator\Tests;

use ReflectionMethod;
use ReflectionProperty;

/**
 * Base test case with reflection helpers for non-public members
 */
abstract class TestCase extends \PHPUnit\Framework\TestCase {

    protected function getPropertyValue($className, $propertyName, $object) {
        $property = new ReflectionProperty($className, $propertyName);
        if (PHP_VERSION_ID < 80100) {
            $property->setAccessible(TRUE);
        }

        return $property->getValue($object);
    }

    protected function setProperty($object, $propertyName, $value) {
        $property = new ReflectionProperty($object, $propertyName);
        if (PHP_VERSION_ID < 80100) {
            $property->setAccessible(TRUE);
        }

        $property->setValue($object, $value);
    }

    protected function invokeMethod($className, $methodName, $object, array $options = []) {
        $method = new ReflectionMethod($className, $methodName);
        if (PHP_VERSION_ID < 80100) {
            $method->setAccessible(TRUE);
        }
        $params = isset($options['methodParams']) ? $options['methodParams'] : [];

        return $method->invokeArgs($object, $params);
    }

}
