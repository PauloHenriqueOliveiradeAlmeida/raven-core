<?php

use PHPUnit\Framework\TestCase;
use Raven\App\AppScanner;
use Raven\App\Application;

final class AppScannerTest extends TestCase
{
    private AppScanner $scanner;

    protected function setUp(): void
    {
        $this->scanner = new AppScanner();
    }

    public function testScanWithSingleController(): void
    {
        $config = new Application([SimpleController::class]);
        $result = $this->scanner->scan($config);

        $this->assertIsArray($result);
        $this->assertArrayHasKey(SimpleController::class, $result);
        $this->assertIsArray($result[SimpleController::class]);
    }

    public function testScanWithMultipleControllers(): void
    {
        $config = new Application([
            SimpleController::class,
            ControllerWithMethods::class,
        ]);
        $result = $this->scanner->scan($config);

        $this->assertCount(2, $result);
        $this->assertArrayHasKey(SimpleController::class, $result);
        $this->assertArrayHasKey(ControllerWithMethods::class, $result);
    }

    public function testScanResultContainsAttributesAndMethods(): void
    {
        $config = new Application([SimpleController::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[SimpleController::class];
        $this->assertArrayHasKey('attributes', $classMetadata);
        $this->assertArrayHasKey('methods', $classMetadata);
    }

    public function testMapClassMetadataWithAttributes(): void
    {
        $config = new Application([ControllerWithAttributes::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithAttributes::class];
        $this->assertIsArray($classMetadata['attributes']);
    }

    public function testMapClassMetadataWithMethods(): void
    {
        $config = new Application([ControllerWithMethods::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithMethods::class];
        $this->assertIsArray($classMetadata['methods']);
        $this->assertNotEmpty($classMetadata['methods']);
        $this->assertArrayHasKey('simpleMethod', $classMetadata['methods']);
    }

    public function testMapMethodMetadataWithPrimitiveParameters(): void
    {
        $config = new Application([ControllerWithPrimitiveParams::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithPrimitiveParams::class];
        $methodMetadata = $classMetadata['methods']['methodWithString'];

        $this->assertArrayHasKey('parameters', $methodMetadata);
        $this->assertArrayHasKey('param', $methodMetadata['parameters']);
        $this->assertEquals('string', $methodMetadata['parameters']['param']['type']);
    }

    public function testMapMethodMetadataWithObjectParameters(): void
    {
        $config = new Application([ControllerWithObjectParams::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithObjectParams::class];
        $methodMetadata = $classMetadata['methods']['methodWithObject'];

        $this->assertArrayHasKey('parameters', $methodMetadata);
        $this->assertArrayHasKey('dependency', $methodMetadata['parameters']);
        $this->assertEquals('stdClass', $methodMetadata['parameters']['dependency']['type']);
    }

    public function testMapMethodMetadataWithoutParameters(): void
    {
        $config = new Application([ControllerWithMethods::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithMethods::class];
        $methodMetadata = $classMetadata['methods']['simpleMethod'];

        $this->assertArrayHasKey('parameters', $methodMetadata);
        $this->assertIsArray($methodMetadata['parameters']);
    }

    public function testMapMethodMetadataWithAttributes(): void
    {
        $config = new Application([ControllerWithMethodAttributes::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithMethodAttributes::class];
        $methodMetadata = $classMetadata['methods']['methodWithAttribute'];

        $this->assertArrayHasKey('attributes', $methodMetadata);
        $this->assertIsArray($methodMetadata['attributes']);
    }

    public function testMapMethodMetadataStructure(): void
    {
        $config = new Application([ControllerWithMethods::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithMethods::class];
        $methodMetadata = $classMetadata['methods']['simpleMethod'];

        $this->assertArrayHasKey('attributes', $methodMetadata);
        $this->assertArrayHasKey('parameters', $methodMetadata);
    }

    public function testMapMethodMetadataWithMultipleParameters(): void
    {
        $config = new Application([ControllerWithMultipleParams::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithMultipleParams::class];
        $methodMetadata = $classMetadata['methods']['methodWithMultipleParams'];

        $this->assertCount(3, $methodMetadata['parameters']);
        $this->assertArrayHasKey('first', $methodMetadata['parameters']);
        $this->assertArrayHasKey('second', $methodMetadata['parameters']);
        $this->assertArrayHasKey('third', $methodMetadata['parameters']);
    }

    public function testScanWithNonExistentControllerThrowsReflectionException(): void
    {
        $this->expectException(ReflectionException::class);

        $config = new Application(['NonExistentClass']);
        $this->scanner->scan($config);
    }

    public function testScanWithEmptyControllersList(): void
    {
        $config = new Application([]);
        $result = $this->scanner->scan($config);

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function testMethodWithoutTypeHintThrowsAssertionError(): void
    {
        $this->expectException(AssertionError::class);

        $config = new Application([ControllerWithUntypedParameter::class]);
        $this->scanner->scan($config);
    }

    public function testAbstractClassCanBeScanned(): void
    {
        $config = new Application([AbstractTestController::class]);
        $result = $this->scanner->scan($config);

        $this->assertArrayHasKey(AbstractTestController::class, $result);
        $this->assertIsArray($result[AbstractTestController::class]);
    }

    public function testPrivateAndProtectedMethodsAreIncluded(): void
    {
        $config = new Application([ControllerWithVisibilityMethods::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithVisibilityMethods::class];
        $methods = $classMetadata['methods'];

        $this->assertArrayHasKey('publicMethod', $methods);
        $this->assertArrayHasKey('protectedMethod', $methods);
        $this->assertArrayHasKey('privateMethod', $methods);
    }

    public function testNestedObjectParametersAreMapped(): void
    {
        $config = new Application([ControllerWithObjectParams::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithObjectParams::class];
        $methodMetadata = $classMetadata['methods']['methodWithObject'];
        $paramMetadata = $methodMetadata['parameters']['dependency'];

        $this->assertArrayHasKey('type', $paramMetadata);
        $this->assertArrayHasKey('attributes', $paramMetadata);
        $this->assertArrayHasKey('methods', $paramMetadata);
    }

    public function testIntParameterType(): void
    {
        $config = new Application([ControllerWithPrimitiveParams::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithPrimitiveParams::class];
        $methodMetadata = $classMetadata['methods']['methodWithInt'];

        $this->assertEquals('int', $methodMetadata['parameters']['count']['type']);
    }

    public function testBoolParameterType(): void
    {
        $config = new Application([ControllerWithPrimitiveParams::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithPrimitiveParams::class];
        $methodMetadata = $classMetadata['methods']['methodWithBool'];

        $this->assertEquals('bool', $methodMetadata['parameters']['active']['type']);
    }

    public function testFloatParameterType(): void
    {
        $config = new Application([ControllerWithPrimitiveParams::class]);
        $result = $this->scanner->scan($config);

        $classMetadata = $result[ControllerWithPrimitiveParams::class];
        $methodMetadata = $classMetadata['methods']['methodWithFloat'];

        $this->assertEquals('float', $methodMetadata['parameters']['price']['type']);
    }
}

class SimpleController
{
}

class ControllerWithMethods
{
    public function simpleMethod(): void
    {
    }
}

class ControllerWithAttributes
{
    public function method(): void
    {
    }
}

class ControllerWithPrimitiveParams
{
    public function methodWithString(string $param): void
    {
    }
    public function methodWithInt(int $count): void
    {
    }
    public function methodWithBool(bool $active): void
    {
    }
    public function methodWithFloat(float $price): void
    {
    }
}

class ControllerWithObjectParams
{
    public function methodWithObject(stdClass $dependency): void
    {
    }
}

class ControllerWithMethodAttributes
{
    public function methodWithAttribute(): void
    {
    }
}

class ControllerWithMultipleParams
{
    public function methodWithMultipleParams(string $first, int $second, bool $third): void
    {
    }
}

class ControllerWithUntypedParameter
{
    public function methodWithUntyped($param): void
    {
    }
}

abstract class AbstractTestController
{
    abstract public function abstractMethod();

    public function concreteMethod(): void
    {
    }
}

class ControllerWithVisibilityMethods
{
    public function publicMethod(): void
    {
    }

    protected function protectedMethod(): void
    {
    }

    private function privateMethod(): void
    {
    }
}