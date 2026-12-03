<?php

/**
 * Checks that the PHP 8.1 edition contains no syntax newer than PHP 8.1.
 *
 *   php deploy/php81/check-php81.php
 *
 * This computer runs a newer PHP than the live host, so simply running the
 * site here proves nothing about 8.1. Instead every PHP file the site is
 * made of (including the compiled form of every page template) is parsed
 * the way PHP 8.1 would read it, and then inspected for language features
 * that arrived in 8.2 or 8.3. Third-party packages are not scanned: Composer
 * already refused to install any version that does not support 8.1.
 */

$site = __DIR__ . '/site';
require "$site/vendor/autoload.php";

use PhpParser\Node;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitorAbstract;
use PhpParser\ParserFactory;
use PhpParser\PhpVersion;

// Compile every Blade template to plain PHP so it can be checked too.
passthru('php ' . escapeshellarg("$site/artisan") . ' view:clear -q');
exec('php ' . escapeshellarg("$site/artisan") . ' view:cache 2>&1', $out, $code);
if ($code !== 0) {
    exit("Could not compile the page templates:\n" . implode("\n", array_slice($out, -5)) . "\n");
}

$parser = (new ParserFactory())->createForVersion(PhpVersion::fromString('8.1'));

/** Flags language features introduced after PHP 8.1. */
$visitor = new class extends NodeVisitorAbstract {
    public array $found = [];
    public string $file = '';

    public function enterNode(Node $node)
    {
        $flag = function (string $what) use ($node) {
            $this->found[] = "$this->file:" . $node->getStartLine() . "  $what";
        };

        // 8.2: readonly classes
        if ($node instanceof Node\Stmt\Class_ && $node->isReadonly()) {
            $flag('readonly class (PHP 8.2)');
        }
        // 8.2: true / false / null as stand-alone types
        if ($node instanceof Node\Identifier && in_array(strtolower($node->name), ['true', 'false', 'null'], true)) {
            $parent = $node->getAttribute('parent');
            if ($parent instanceof Node\FunctionLike || $parent instanceof Node\Param || $parent instanceof Node\Stmt\Property) {
                $flag("stand-alone type '{$node->name}' (PHP 8.2)");
            }
        }
        // 8.2: constants in traits
        if ($node instanceof Node\Stmt\Trait_) {
            foreach ($node->stmts as $stmt) {
                if ($stmt instanceof Node\Stmt\ClassConst) {
                    $flag('constant inside a trait (PHP 8.2)');
                }
            }
        }
        // 8.3: typed class constants
        if ($node instanceof Node\Stmt\ClassConst && $node->type !== null) {
            $flag('typed class constant (PHP 8.3)');
        }
        // 8.3: Foo::{$name} dynamic constant fetch
        if ($node instanceof Node\Expr\ClassConstFetch && $node->name instanceof Node\Expr) {
            $flag('dynamic class constant fetch (PHP 8.3)');
        }
        // 8.3: readonly anonymous classes
        if ($node instanceof Node\Expr\New_ && $node->class instanceof Node\Stmt\Class_ && $node->class->isReadonly()) {
            $flag('readonly anonymous class (PHP 8.3)');
        }
        // Functions and attributes that do not exist on 8.1
        if ($node instanceof Node\Expr\FuncCall && $node->name instanceof Node\Name) {
            $name = strtolower($node->name->toString());
            $newer = ['json_validate' => '8.3', 'mb_str_pad' => '8.3', 'str_increment' => '8.3', 'str_decrement' => '8.3',
                'array_find' => '8.4', 'array_any' => '8.4', 'array_all' => '8.4', 'array_find_key' => '8.4',
                'mb_trim' => '8.4', 'mb_ucfirst' => '8.4', 'ini_parse_quantity' => '8.2', 'memory_reset_peak_usage' => '8.2',
                'array_first' => '8.5', 'array_last' => '8.5'];
            if (isset($newer[$name])) {
                $flag("$name() needs PHP {$newer[$name]}");
            }
        }
        if ($node instanceof Node\Attribute && in_array(ltrim($node->name->toString(), '\\'), ['Override', 'SensitiveParameter', 'AllowDynamicProperties'], true)) {
            // Attributes are ignored by older PHP rather than failing, so this is informational only.
        }

        return null;
    }
};

$folders = ['app', 'bootstrap', 'config', 'database', 'routes', 'public', 'storage/framework/views'];
$checked = 0;
$errors = [];

foreach ($folders as $folder) {
    $dir = "$site/$folder";
    if (!is_dir($dir)) {
        continue;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if ($file->getExtension() !== 'php' || str_contains(str_replace('\\', '/', $file->getPathname()), '/bootstrap/cache/')) {
            continue;
        }
        $rel = str_replace('\\', '/', substr($file->getPathname(), strlen($site) + 1));
        try {
            $ast = $parser->parse(file_get_contents($file->getPathname()));
        } catch (PhpParser\Error $e) {
            $errors[] = "$rel:" . $e->getStartLine() . "  does not parse as PHP 8.1: " . $e->getRawMessage();
            continue;
        }
        $traverser = new NodeTraverser(new PhpParser\NodeVisitor\ParentConnectingVisitor(), $visitor);
        $visitor->file = $rel;
        $traverser->traverse($ast);
        $checked++;
    }
}

passthru('php ' . escapeshellarg("$site/artisan") . ' view:clear -q');

$problems = array_merge($errors, $visitor->found);
echo "$checked PHP files checked against PHP 8.1 (app code, config, routes and every compiled page template)\n";
if ($problems) {
    echo "PROBLEMS:\n  " . implode("\n  ", $problems) . "\n";
    exit(1);
}
echo "No syntax or functions newer than PHP 8.1 found.\n";
