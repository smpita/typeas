<?php

namespace Smpita\TypeAs\Tests\Concerns\Instance;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use ReflectionMethod;
use ReflectionProperty;
use Smpita\TypeAs\Tests\Testing\Stubs\Exceptions\CustomExceptionStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\ArrayResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\BoolResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\ClassResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\FilterBoolResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\FloatResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\IntResolverStub;
use Smpita\TypeAs\Tests\Testing\Stubs\Resolvers\StringResolverStub;
use Smpita\TypeAs\Tests\TestCase;
use Smpita\TypeAs\TypeAs;
use Smpita\TypeAs\TypeFactory;

class HandlesTypeFactoryTest extends TestCase
{
    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_get_instance_returns_a_clone_of_the_static_instance(): void
    {
        $singleton = self::singleton();

        $this->assertSame($singleton, self::singleton(), 'Static instance is not stable across calls');
        $this->assertNotSame($singleton, TypeAs::getInstance(), 'getInstance() must not return the static instance itself');
        $this->assertNotSame(TypeAs::getInstance(), TypeAs::getInstance(), 'getInstance() must produce a fresh clone on every call');
        $this->assertInstanceOf(TypeFactory::class, TypeAs::getInstance());
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_clones_are_independent_of_each_other(): void
    {
        $a = TypeAs::getInstance();
        $b = TypeAs::getInstance();

        $a->setThrowMessage('clone a');

        $this->assertSame('clone a', $a->getThrowMessage(), 'Clone did not take the custom throw message');
        $this->assertNotSame('clone a', $b->getThrowMessage(), 'Clones share property storage');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    public function test_clone_configuration_does_not_leak_into_the_static_instance(): void
    {
        $singleton = self::singleton();
        $message = $singleton->getThrowMessage();
        $exception = $singleton->getThrowException();

        $clone = TypeAs::getInstance();
        $clone->setThrowMessage('leaked %s [%s]')->setThrowException(CustomExceptionStub::class);

        $this->assertSame('leaked %s [%s]', $clone->getThrowMessage(), 'Clone did not take the custom throw message');
        $this->assertSame(CustomExceptionStub::class, $clone->getThrowException(), 'Clone did not take the custom throw exception');
        $this->assertSame($message, $singleton->getThrowMessage(), 'Throw message leaked into the static instance');
        $this->assertSame($exception, $singleton->getThrowException(), 'Throw exception leaked into the static instance');
    }

    #[Test]
    #[Group('smpita')]
    #[Group('typeas')]
    #[DataProvider('resolverSlots')]
    public function test_clone_resolver_does_not_leak_into_the_static_instance(string $slot, object $stub, callable $cloneCall, callable $staticCall): void
    {
        $singleton = self::singleton();
        $property = new ReflectionProperty(TypeFactory::class, $slot);

        $wasInitialized = $property->isInitialized($singleton);
        $before = $wasInitialized ? $property->getValue($singleton) : null;

        $clone = TypeAs::getInstance();
        $property->setValue($clone, $stub);

        $this->assertSame($stub, $property->getValue($clone), 'Clone did not take the injected resolver');

        $cloneResult = $cloneCall($clone);
        $staticResult = $staticCall();

        $this->assertNotSame($cloneResult, $staticResult, 'Static path resolved with the injected resolver');

        if ($wasInitialized) {
            $this->assertSame($before, $property->getValue($singleton), 'Injected resolver leaked into the static instance');
        }

        if ($property->isInitialized($singleton)) {
            $this->assertNotSame($stub, $property->getValue($singleton), 'Injected resolver leaked into the static instance');
        }
    }

    /**
     * @return array<string, array{string, object, callable, callable}>
     */
    public static function resolverSlots(): array
    {
        return [
            'array' => [
                'arrayResolver',
                new ArrayResolverStub(),
                fn (TypeFactory $factory): array => $factory->array(['a']),
                fn (): array => TypeAs::array(['a']),
            ],
            'bool' => [
                'boolResolver',
                new BoolResolverStub(),
                fn (TypeFactory $factory): bool => $factory->bool(true),
                fn (): bool => TypeAs::bool(true),
            ],
            'class' => [
                'classResolver',
                new ClassResolverStub(),
                fn (TypeFactory $factory): object => $factory->class(\stdClass::class, new \stdClass()),
                fn (): object => TypeAs::class(\stdClass::class, new \stdClass()),
            ],
            'filterBool' => [
                'filterBoolResolver',
                new FilterBoolResolverStub(),
                fn (TypeFactory $factory): ?bool => $factory->filterBool('1'),
                fn (): ?bool => TypeAs::filterBool('1'),
            ],
            'float' => [
                'floatResolver',
                new FloatResolverStub(),
                fn (TypeFactory $factory): float => $factory->float(1.5),
                fn (): float => TypeAs::float(1.5),
            ],
            'int' => [
                'intResolver',
                new IntResolverStub(),
                fn (TypeFactory $factory): int => $factory->int(1),
                fn (): int => TypeAs::int(1),
            ],
            'string' => [
                'stringResolver',
                new StringResolverStub(),
                fn (TypeFactory $factory): string => $factory->string('x'),
                fn (): string => TypeAs::string('x'),
            ],
        ];
    }

    private static function singleton(): TypeFactory
    {
        $method = new ReflectionMethod(TypeAs::class, 'instance');

        /** @var TypeFactory $instance */
        $instance = $method->invoke(null);

        return $instance;
    }
}
