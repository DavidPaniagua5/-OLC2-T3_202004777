<?php

require 'vendor/autoload.php';

use Antlr\Antlr4\Runtime\InputStream;
use Antlr\Antlr4\Runtime\CommonTokenStream;
use Context\GrammarLexer;
use Context\GrammarParser;
use App\C3DVisitor;

$input = file_get_contents("input.txt");

$inputStream = InputStream::fromString($input);

$lexer = new GrammarLexer($inputStream);
$tokens = new CommonTokenStream($lexer);

$parser = new GrammarParser($tokens);
$tree = $parser->program();

$visitor = new C3DVisitor();

echo "===== CODIGO 3 DIRECCIONES =====\n";
$visitor->visit($tree);