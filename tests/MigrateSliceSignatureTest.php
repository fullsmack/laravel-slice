<?php
declare(strict_types=1);

namespace FullSmack\LaravelSlice\Test;

use PHPUnit\Framework\Attributes\Test;
use Illuminate\Console\Parser;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Console\Migrations\MigrateCommand;

final class MigrateSliceSignatureTest extends TestCase
{
    #[Test]
    public function migrate_command_keeps_every_option_of_the_framework_migrate_command(): void
    {
        $frameworkSignature = (new \ReflectionProperty(MigrateCommand::class, 'signature'))->getDefaultValue();

        [, , $frameworkOptions] = Parser::parse($frameworkSignature);

        $definition = $this->app->make(Kernel::class)->all()['migrate']->getDefinition();

        foreach ($frameworkOptions as $option)
        {
            $this->assertTrue(
                $definition->hasOption($option->getName()),
                "The migrate command is missing the --{$option->getName()} option of Laravel's MigrateCommand.",
            );
        }
    }
}
