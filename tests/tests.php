<?php

require_once __DIR__ . '/testframework.php';

$moduleRoot = is_dir(__DIR__ . '/../site/modules')
    ? __DIR__ . '/../site/modules'
    : __DIR__ . '/../modules';

require_once $moduleRoot . '/database.php';
require_once $moduleRoot . '/page.php';

function prepareDatabase(): string
{
    $path = sys_get_temp_dir() . '/containers08_test_' . uniqid() . '.sqlite';
    $db = new PDO('sqlite:' . $path);
    $db->exec(file_get_contents(__DIR__ . '/../sql/schema.sql'));
    $db = null;

    return $path;
}

function testDbConnection() {
    $path = prepareDatabase();
    $db = new Database($path);
    return assertExpression($db->Count('page') === 3, 'Database connection works', 'Database connection failed');
}

function testDbCount() {
    $path = prepareDatabase();
    $db = new Database($path);
    return assertExpression($db->Count('page') === 3, 'Count returns 3 rows', 'Count returned wrong value');
}

function testDbCreate() {
    $path = prepareDatabase();
    $db = new Database($path);
    $id = $db->Create('page', ['title' => 'Created', 'content' => 'Created content']);
    $row = $db->Read('page', $id);
    return assertExpression($row['title'] === 'Created', 'Create inserts row', 'Create failed');
}

function testDbRead() {
    $path = prepareDatabase();
    $db = new Database($path);
    $row = $db->Read('page', 1);
    return assertExpression($row['title'] === 'Page 1', 'Read returns row by id', 'Read failed');
}

function testDbUpdate() {
    $path = prepareDatabase();
    $db = new Database($path);
    $db->Update('page', 1, ['title' => 'Updated', 'content' => 'Updated content']);
    $row = $db->Read('page', 1);
    return assertExpression($row['content'] === 'Updated content', 'Update changes row', 'Update failed');
}

function testDbDelete() {
    $path = prepareDatabase();
    $db = new Database($path);
    $db->Delete('page', 1);
    return assertExpression($db->Read('page', 1) === false, 'Delete removes row', 'Delete failed');
}

function testDbExecuteAndFetch() {
    $path = prepareDatabase();
    $db = new Database($path);
    $db->Execute("INSERT INTO page (title, content) VALUES ('Extra', 'Row')");
    $rows = $db->Fetch("SELECT * FROM page WHERE title = 'Extra'");
    return assertExpression(count($rows) === 1, 'Execute and Fetch work', 'Execute or Fetch failed');
}

function testPageRender() {
    $template = sys_get_temp_dir() . '/containers08_template_' . uniqid() . '.tpl';
    file_put_contents($template, '<h1>{{ title }}</h1><p>{{ content }}</p>');
    $page = new Page($template);
    $html = $page->Render(['title' => 'Hello', 'content' => '<b>World</b>']);
    return assertExpression(
        $html === '<h1>Hello</h1><p>&lt;b&gt;World&lt;/b&gt;</p>',
        'Page renders and escapes values',
        'Page render failed'
    );
}

$tests = new TestFramework();
$tests->add('Database connection', 'testDbConnection');
$tests->add('table count', 'testDbCount');
$tests->add('data create', 'testDbCreate');
$tests->add('data read', 'testDbRead');
$tests->add('data update', 'testDbUpdate');
$tests->add('data delete', 'testDbDelete');
$tests->add('execute and fetch', 'testDbExecuteAndFetch');
$tests->add('page render', 'testPageRender');
$tests->run();

echo $tests->getResult() . PHP_EOL;
