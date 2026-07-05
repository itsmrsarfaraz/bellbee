<?php

declare(strict_types=1);

$finder = (new PhpCsFixer\Finder())
    ->in([__DIR__ . '/app', __DIR__ . '/bootstrap', __DIR__ . '/config', __DIR__ . '/tests'])
    ->append([__FILE__, __DIR__ . '/functions.php', __DIR__ . '/index.php']);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PSR12'                     => true,
        '@PSR12:risky'                => true,
        'declare_strict_types'       => true,
        'strict_param'                => true,
        'array_syntax'                => ['syntax' => 'short'],
        'ordered_imports'             => ['sort_algorithm' => 'alpha'],
        'no_unused_imports'           => true,
        'trailing_comma_in_multiline' => true,
        'single_quote'                => true,
        'no_empty_statement'          => true,
        'no_trailing_whitespace'      => true,
        'blank_line_after_namespace'  => true,
        'blank_line_after_opening_tag' => true,
        'concat_space'                => ['spacing' => 'one'],
    ])
    ->setFinder($finder);
