<?php
namespace GT\SqlBuilder\Test\Query;

use GT\SqlBuilder\Query\Table\AlterTableQuery;
use GT\SqlBuilder\Query\Table\CreateTableQuery;
use GT\SqlBuilder\SqlBuilderException;
use PHPUnit\Framework\TestCase;

class TableDefaultsTest extends TestCase {
	public function testAlterWithoutOptionsCannotProduceIncompleteSql():void {
		$query = new class extends AlterTableQuery {
			public function alterTable():string { return "student"; }
		};
		self::assertSame([], $query->alterOptions());
		self::expectException(SqlBuilderException::class);
		self::expectExceptionMessage("requires at least one alter option");
		(string)$query;
	}

	public function testCreateWithoutColumnsCannotProduceIncompleteSql():void {
		$query = new class extends CreateTableQuery {
			public function createTable():string { return "student"; }
		};
		self::assertSame([], $query->createDefinition());
		self::expectException(SqlBuilderException::class);
		self::expectExceptionMessage("requires at least one create definition");
		(string)$query;
	}
}
