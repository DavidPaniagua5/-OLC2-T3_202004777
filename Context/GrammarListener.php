<?php

/*
 * Generated from Grammar.g4 by ANTLR 4.13.1
 */

namespace Context;
use Antlr\Antlr4\Runtime\Tree\ParseTreeListener;

/**
 * This interface defines a complete listener for a parse tree produced by
 * {@see GrammarParser}.
 */
interface GrammarListener extends ParseTreeListener {
	/**
	 * Enter a parse tree produced by {@see GrammarParser::program()}.
	 * @param $context The parse tree.
	 */
	public function enterProgram(Context\ProgramContext $context): void;
	/**
	 * Exit a parse tree produced by {@see GrammarParser::program()}.
	 * @param $context The parse tree.
	 */
	public function exitProgram(Context\ProgramContext $context): void;
	/**
	 * Enter a parse tree produced by the `AssignmentStatement`
	 * labeled alternative in {@see GrammarParser::statement()}.
	 * @param $context The parse tree.
	 */
	public function enterAssignmentStatement(Context\AssignmentStatementContext $context): void;
	/**
	 * Exit a parse tree produced by the `AssignmentStatement` labeled alternative
	 * in {@see GrammarParser::statement()}.
	 * @param $context The parse tree.
	 */
	public function exitAssignmentStatement(Context\AssignmentStatementContext $context): void;
	/**
	 * Enter a parse tree produced by the `IfStatment`
	 * labeled alternative in {@see GrammarParser::statement()}.
	 * @param $context The parse tree.
	 */
	public function enterIfStatment(Context\IfStatmentContext $context): void;
	/**
	 * Exit a parse tree produced by the `IfStatment` labeled alternative
	 * in {@see GrammarParser::statement()}.
	 * @param $context The parse tree.
	 */
	public function exitIfStatment(Context\IfStatmentContext $context): void;
	/**
	 * Enter a parse tree produced by the `PrintStmt`
	 * labeled alternative in {@see GrammarParser::statement()}.
	 * @param $context The parse tree.
	 */
	public function enterPrintStmt(Context\PrintStmtContext $context): void;
	/**
	 * Exit a parse tree produced by the `PrintStmt` labeled alternative
	 * in {@see GrammarParser::statement()}.
	 * @param $context The parse tree.
	 */
	public function exitPrintStmt(Context\PrintStmtContext $context): void;
	/**
	 * Enter a parse tree produced by {@see GrammarParser::assignment()}.
	 * @param $context The parse tree.
	 */
	public function enterAssignment(Context\AssignmentContext $context): void;
	/**
	 * Exit a parse tree produced by {@see GrammarParser::assignment()}.
	 * @param $context The parse tree.
	 */
	public function exitAssignment(Context\AssignmentContext $context): void;
	/**
	 * Enter a parse tree produced by {@see GrammarParser::ifStatement()}.
	 * @param $context The parse tree.
	 */
	public function enterIfStatement(Context\IfStatementContext $context): void;
	/**
	 * Exit a parse tree produced by {@see GrammarParser::ifStatement()}.
	 * @param $context The parse tree.
	 */
	public function exitIfStatement(Context\IfStatementContext $context): void;
	/**
	 * Enter a parse tree produced by {@see GrammarParser::printStatement()}.
	 * @param $context The parse tree.
	 */
	public function enterPrintStatement(Context\PrintStatementContext $context): void;
	/**
	 * Exit a parse tree produced by {@see GrammarParser::printStatement()}.
	 * @param $context The parse tree.
	 */
	public function exitPrintStatement(Context\PrintStatementContext $context): void;
	/**
	 * Enter a parse tree produced by the `SimpleCondition`
	 * labeled alternative in {@see GrammarParser::condition()}.
	 * @param $context The parse tree.
	 */
	public function enterSimpleCondition(Context\SimpleConditionContext $context): void;
	/**
	 * Exit a parse tree produced by the `SimpleCondition` labeled alternative
	 * in {@see GrammarParser::condition()}.
	 * @param $context The parse tree.
	 */
	public function exitSimpleCondition(Context\SimpleConditionContext $context): void;
	/**
	 * Enter a parse tree produced by the `OrCondition`
	 * labeled alternative in {@see GrammarParser::condition()}.
	 * @param $context The parse tree.
	 */
	public function enterOrCondition(Context\OrConditionContext $context): void;
	/**
	 * Exit a parse tree produced by the `OrCondition` labeled alternative
	 * in {@see GrammarParser::condition()}.
	 * @param $context The parse tree.
	 */
	public function exitOrCondition(Context\OrConditionContext $context): void;
	/**
	 * Enter a parse tree produced by the `AndCondition`
	 * labeled alternative in {@see GrammarParser::condition()}.
	 * @param $context The parse tree.
	 */
	public function enterAndCondition(Context\AndConditionContext $context): void;
	/**
	 * Exit a parse tree produced by the `AndCondition` labeled alternative
	 * in {@see GrammarParser::condition()}.
	 * @param $context The parse tree.
	 */
	public function exitAndCondition(Context\AndConditionContext $context): void;
	/**
	 * Enter a parse tree produced by {@see GrammarParser::relationalOp()}.
	 * @param $context The parse tree.
	 */
	public function enterRelationalOp(Context\RelationalOpContext $context): void;
	/**
	 * Exit a parse tree produced by {@see GrammarParser::relationalOp()}.
	 * @param $context The parse tree.
	 */
	public function exitRelationalOp(Context\RelationalOpContext $context): void;
	/**
	 * Enter a parse tree produced by the `MulDiv`
	 * labeled alternative in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function enterMulDiv(Context\MulDivContext $context): void;
	/**
	 * Exit a parse tree produced by the `MulDiv` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function exitMulDiv(Context\MulDivContext $context): void;
	/**
	 * Enter a parse tree produced by the `AddSub`
	 * labeled alternative in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function enterAddSub(Context\AddSubContext $context): void;
	/**
	 * Exit a parse tree produced by the `AddSub` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function exitAddSub(Context\AddSubContext $context): void;
	/**
	 * Enter a parse tree produced by the `Parens`
	 * labeled alternative in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function enterParens(Context\ParensContext $context): void;
	/**
	 * Exit a parse tree produced by the `Parens` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function exitParens(Context\ParensContext $context): void;
	/**
	 * Enter a parse tree produced by the `Num`
	 * labeled alternative in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function enterNum(Context\NumContext $context): void;
	/**
	 * Exit a parse tree produced by the `Num` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function exitNum(Context\NumContext $context): void;
	/**
	 * Enter a parse tree produced by the `Id`
	 * labeled alternative in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function enterId(Context\IdContext $context): void;
	/**
	 * Exit a parse tree produced by the `Id` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 * @param $context The parse tree.
	 */
	public function exitId(Context\IdContext $context): void;
}