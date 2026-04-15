<?php

/*
 * Generated from Grammar.g4 by ANTLR 4.13.1
 */

namespace Context;

use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;

/**
 * This interface defines a complete generic visitor for a parse tree produced by {@see GrammarParser}.
 */
interface GrammarVisitor extends ParseTreeVisitor
{
	/**
	 * Visit a parse tree produced by {@see GrammarParser::program()}.
	 *
	 * @param Context\ProgramContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitProgram(Context\ProgramContext $context);

	/**
	 * Visit a parse tree produced by the `AssignmentStatement` labeled alternative
	 * in {@see GrammarParser::statement()}.
	 *
	 * @param Context\AssignmentStatementContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignmentStatement(Context\AssignmentStatementContext $context);

	/**
	 * Visit a parse tree produced by the `IfStatment` labeled alternative
	 * in {@see GrammarParser::statement()}.
	 *
	 * @param Context\IfStatmentContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfStatment(Context\IfStatmentContext $context);

	/**
	 * Visit a parse tree produced by the `PrintStmt` labeled alternative
	 * in {@see GrammarParser::statement()}.
	 *
	 * @param Context\PrintStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrintStmt(Context\PrintStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GrammarParser::assignment()}.
	 *
	 * @param Context\AssignmentContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignment(Context\AssignmentContext $context);

	/**
	 * Visit a parse tree produced by {@see GrammarParser::ifStatement()}.
	 *
	 * @param Context\IfStatementContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfStatement(Context\IfStatementContext $context);

	/**
	 * Visit a parse tree produced by {@see GrammarParser::printStatement()}.
	 *
	 * @param Context\PrintStatementContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrintStatement(Context\PrintStatementContext $context);

	/**
	 * Visit a parse tree produced by the `SimpleCondition` labeled alternative
	 * in {@see GrammarParser::condition()}.
	 *
	 * @param Context\SimpleConditionContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSimpleCondition(Context\SimpleConditionContext $context);

	/**
	 * Visit a parse tree produced by the `OrCondition` labeled alternative
	 * in {@see GrammarParser::condition()}.
	 *
	 * @param Context\OrConditionContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitOrCondition(Context\OrConditionContext $context);

	/**
	 * Visit a parse tree produced by the `AndCondition` labeled alternative
	 * in {@see GrammarParser::condition()}.
	 *
	 * @param Context\AndConditionContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAndCondition(Context\AndConditionContext $context);

	/**
	 * Visit a parse tree produced by {@see GrammarParser::relationalOp()}.
	 *
	 * @param Context\RelationalOpContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRelationalOp(Context\RelationalOpContext $context);

	/**
	 * Visit a parse tree produced by the `MulDiv` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 *
	 * @param Context\MulDivContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMulDiv(Context\MulDivContext $context);

	/**
	 * Visit a parse tree produced by the `AddSub` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 *
	 * @param Context\AddSubContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAddSub(Context\AddSubContext $context);

	/**
	 * Visit a parse tree produced by the `Parens` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 *
	 * @param Context\ParensContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParens(Context\ParensContext $context);

	/**
	 * Visit a parse tree produced by the `Num` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 *
	 * @param Context\NumContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNum(Context\NumContext $context);

	/**
	 * Visit a parse tree produced by the `Id` labeled alternative
	 * in {@see GrammarParser::expr()}.
	 *
	 * @param Context\IdContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitId(Context\IdContext $context);
}