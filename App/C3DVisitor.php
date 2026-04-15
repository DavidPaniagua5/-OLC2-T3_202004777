<?php

namespace App;

use Context\GrammarBaseVisitor;

class C3DVisitor extends GrammarBaseVisitor {
    private $tempCount  = 0;
    private $labelCount = 0;

    private function nextTemp(): string {
        return "t" . $this->tempCount++;
    }

    private function nextLabel(): string {
        return "L" . $this->labelCount++;
    }

    // ── EXPRESIONES ──────────────────────────────────────────────

    public function visitMulDiv($ctx) {
        $left  = $ctx->expr(0)->accept($this);
        $right = $ctx->expr(1)->accept($this);
        $op    = $ctx->op->getText();
        $temp  = $this->nextTemp();
        echo "$temp = $left $op $right\n";
        return $temp;
    }

    public function visitAddSub($ctx) {
        $left  = $ctx->expr(0)->accept($this);
        $right = $ctx->expr(1)->accept($this);
        $op    = $ctx->op->getText();
        $temp  = $this->nextTemp();
        echo "$temp = $left $op $right\n";
        return $temp;
    }

    public function visitParens($ctx) {
        return $ctx->expr()->accept($this);
    }

    public function visitId($ctx) {
        return $ctx->ID()->getText();
    }

    public function visitNum($ctx) {
        return $ctx->NUMBER()->getText();
    }

    // ── STATEMENTS ───────────────────────────────────────────────

    public function visitAssignmentStatement($ctx) {
        $assign = $ctx->assignment();
        $id     = $assign->ID()->getText();
        $value  = $assign->expr()->accept($this);
        echo "$id = $value\n";
        return null;
    }

    public function visitPrintStmt($ctx) {
    $printCtx = $ctx->printStatement();

    if ($printCtx->STRING()) {
        $str = $printCtx->STRING()->getText(); // "Verdadero" o "Falso"
        $temp = $this->nextTemp();

        $val = (str_contains($str, 'Verdadero')) ? 1 : 0;

        echo "$temp = $val\n";
        echo "print $temp\n";
    } else {
        $id = $printCtx->ID()->getText();
        echo "print $id\n";
    }

    return null;
}

    // ── IF-ELSE ──────────────────────────────────────────────────

    public function visitIfStatment($ctx) {
        $ifNode = $ctx->ifStatement();

        $lTrue  = $this->nextLabel();
        $lFalse = $this->nextLabel();
        $lExit  = $this->nextLabel();

        // Genera los saltos condicionales para la condición completa
        $this->generateCondition($ifNode->condition(), $lTrue, $lFalse);

        // Bloque TRUE
        echo "$lTrue:\n";
        $ifNode->program(0)->accept($this);
        echo "goto $lExit\n";

        // Bloque FALSE
        echo "$lFalse:\n";
        if ($ifNode->program(1)) {
            $ifNode->program(1)->accept($this);
        }

        echo "$lExit:\n";
        return null;
    }

    // ── GENERACIÓN DE CONDICIÓN CON CORTOCIRCUITO ────────────────

    private function generateCondition($condCtx, string $lTrue, string $lFalse): void {

        if ($condCtx instanceof \Context\Context\AndConditionContext) {
            $lMid = $this->nextLabel();

            // La izquierda debe ser verdadera para continuar
            $this->generateCondition($condCtx->condition(0), $lMid, $lFalse);

            // Solo llega aquí si izquierda fue verdadera
            echo "$lMid:\n";
            $this->generateCondition($condCtx->condition(1), $lTrue, $lFalse);
            return;
        }

        if ($condCtx instanceof \Context\Context\OrConditionContext) {
            $lMid = $this->nextLabel();

            $this->generateCondition($condCtx->condition(0), $lTrue, $lMid);

            echo "$lMid:\n";
            $this->generateCondition($condCtx->condition(1), $lTrue, $lFalse);
            return;
        }

        $left  = $condCtx->expr(0)->accept($this);
        $right = $condCtx->expr(1)->accept($this);
        $op    = $condCtx->relationalOp()->getText();

        echo "if $left $op $right goto $lTrue\n";
        echo "goto $lFalse\n";
    }
}