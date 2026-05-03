<?php

require_once __DIR__ . '/modules/database.php';
require_once __DIR__ . '/modules/page.php';
require_once __DIR__ . '/config.php';

$db = new Database($config['db']['path']);
$page = new Page(__DIR__ . '/templates/index.tpl');

$requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$pageId = $requestedPage ?: 1;
$data = $db->Read('page', $pageId);

if (!$data) {
    http_response_code(404);
    $data = [
        'title' => 'Page not found',
        'content' => 'Requested page does not exist.',
    ];
}

echo $page->Render($data);
