grammar Grammar;

// Reglas Sintácticas
program: statement+ ;

statement: assignment ';'       # AssignmentStatement
         | ifStatement          # IfStatment
         | printStatement ';'   # PrintStmt
         ;

assignment: ID ':=' expr ;

ifStatement: 'if' condition '{' program '}' ('else' '{' program '}')? ;

printStatement: 'print' '(' (ID | STRING) ')' ;

condition: condition '&&' condition   # AndCondition
         | condition '||' condition   # OrCondition
         | expr relationalOp expr     # SimpleCondition
         ;

relationalOp: '>' | '<' | '>=' | '<=' | '==' | '!=' ;

expr: expr op=('*'|'/') expr   # MulDiv
    | expr op=('+'|'-') expr   # AddSub
    | '(' expr ')'             # Parens
    | ID                       # Id
    | NUMBER                   # Num
    ;

// Reglas Léxicas
ID     : [a-zA-Z_][a-zA-Z0-9_]* ;
NUMBER : [0-9]+ ('.' [0-9]+)? ;
STRING : '"' (~["\r\n])* '"' ;
WS     : [ \t\r\n]+ -> skip ;