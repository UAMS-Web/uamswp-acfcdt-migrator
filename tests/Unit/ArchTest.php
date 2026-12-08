<?php

/**
 * Architecture rules for the shipped code under includes/.
 *
 * The arch plugin finds a namespace's files only through Composer's PSR-4 map, so
 * these rules depend on the `autoload-dev` entry in composer.json that points the
 * plugin namespace at includes/. Without it every rule here passes whatever the
 * code holds; the two controls below fail instead, which is what they are for.
 *
 * The limit: arch() reads direct references only, and it cannot see a WordPress
 * function, because none is defined when the Unit suite scans the code.
 */

declare(strict_types=1);

arch('shipped code calls no debug or eval function', function (): void {
    expect('UAMSWP_ACFCDT_Migrator')
        ->not->toUse(['var_dump', 'print_r', 'var_export', 'debug_zval_dump', 'eval', 'die']);
});

// Controls: the rule's matcher sees a function call and a language construct where one is made.
arch('the rule sees a native function call where one is made', function (): void {
    expect('UAMSWP_ACFCDT_Migrator')->toUse('is_scalar');
});

arch('the rule sees the exit that ends the CSV download', function (): void {
    expect('UAMSWP_ACFCDT_Migrator')->toUse('exit');
});
