<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Container\Container;

#[Description('List view components aliases')]
#[Signature('blade-nav:components-aliases')]
class BladeNav extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $aliases = Container::getInstance()->make('blade.compiler')->getClassComponentAliases();
        $psr4s = require './vendor/composer/autoload_psr4.php';
        $components = [];
        foreach ($psr4s as $class => $dirs) {
            foreach ($aliases as $name => $alias) {
                if (strpos($alias, $class) === 0) {
                    foreach ($dirs as $dir) {
                        $component = str_replace([$class, '\\'], ['', '/'], $alias);
                        $components[$name] = "{$dir}/{$component}.php";
                    }
                }
            }
        }

        echo json_encode($components);
    }
}
