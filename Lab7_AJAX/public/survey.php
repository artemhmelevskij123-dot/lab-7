<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/survey-functions.php';

startWebSession();
$questions = surveyQuestions();
$values = array_fill_keys(['name', 'email', ...array_keys($questions)], '');
$error = '';
$receipt = $_SESSION['receipt'] ?? null;
unset($_SESSION['receipt']);

// AJAX-запит очікує JSON, звичайний POST — HTML.
$isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
function replyJson(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo jsonText($data);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($isAjax && !hash_equals(csrfToken(), postField('csrf_token'))) {
        replyJson(['ok' => false, 'message' => 'Оновіть сторінку та спробуйте ще раз.'], 403);
    }
    requireCsrfToken();
    foreach (array_keys($values) as $field) {
        $values[$field] = postField($field);
    }

    try {
        $answers = validateSurvey($questions, $values);
        $savedAt = saveResponse($values['name'], $values['email'], $answers);
        if ($isAjax) {
            replyJson(['ok' => true, 'name' => $values['name'], 'saved_at' => $savedAt]);
        }
        $_SESSION['receipt'] = ['name' => $values['name'], 'saved_at' => $savedAt];
        redirectTo('survey.php');
    } catch (InvalidArgumentException $exception) {
        http_response_code(422);
        $error = $exception->getMessage();
        if ($isAjax) { replyJson(['ok' => false, 'message' => $error], 422); }
    } catch (Throwable $exception) {
        recordStorageError($exception);
        http_response_code(500);
        $error = 'Зараз не вдалося зберегти відповідь. Спробуйте ще раз.';
        if ($isAjax) { replyJson(['ok' => false, 'message' => $error], 500); }
    }
}

$pageTitle = 'Комп’ютери та штучний інтелект';
require __DIR__ . '/../app/views/header.php';
require __DIR__ . '/../app/views/survey-form.php';
require __DIR__ . '/../app/views/footer.php';
