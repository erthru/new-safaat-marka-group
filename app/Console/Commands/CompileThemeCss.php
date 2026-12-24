<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use ScssPhp\ScssPhp\Compiler;
use ScssPhp\ScssPhp\OutputStyle;

#[Signature('theme:css')]
#[Description('Compile resources/scss/theme.scss into public/css/bootstrap.min.css')]
class CompileThemeCss extends Command
{
    public function handle(): int
    {
        $source = base_path('resources/scss/theme.scss');
        $output = public_path('css/bootstrap.min.css');

        $compiler = new Compiler;
        $compiler->setImportPaths(base_path('vendor/twbs/bootstrap/scss'));
        $compiler->setOutputStyle(OutputStyle::COMPRESSED);

        $css = $compiler->compileString(file_get_contents($source))->getCss();

        if (! is_dir(dirname($output))) {
            mkdir(dirname($output), 0755, true);
        }

        file_put_contents($output, $css);

        $this->info("Compiled {$source} into {$output}");

        return self::SUCCESS;
    }
}
