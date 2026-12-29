<?php
declare(strict_types=1);

use Bitrix\Main\Config\Option;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;
use Bitrix\Main\Web\HttpClient;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    return;
}

final class UsticomWebsiteCrm
{
    private const FORMS = [
        1 => ['Если остались вопросы напишите нам', 'SIMPLE_QUESTION_716', 'SIMPLE_QUESTION_583', 'SIMPLE_QUESTION_973', 'SIMPLE_QUESTION_370'],
        2 => ['Оставить заявку', 'SIMPLE_QUESTION_750', 'SIMPLE_QUESTION_673', 'SIMPLE_QUESTION_605', 'THEME'],
        3 => ['Заказать звонок', 'SIMPLE_QUESTION_579', 'SIMPLE_QUESTION_204', 'SIMPLE_QUESTION_506'],
        4 => ['Запросить расчет стоимости', 'SIMPLE_QUESTION_579', 'SIMPLE_QUESTION_204', 'SIMPLE_QUESTION_506', 'THEME'],
        5 => ['Получите консультацию эксперта', 'NAME', 'PHONE', '', 'DIRECTION', 'TEXT'],
    ];
    private const OWNER = 659;
    private const ORIGIN = 'usticom_site';

    public static function enqueue($formId, $resultId): void
    {
        $id = (int)$resultId;
        if (!isset(self::FORMS[(int)$formId]) || $id < 1 || (defined('ADMIN_SECTION') && ADMIN_SECTION)) {
            return;
        }
        try {
            $page = self::page($_POST['usticom_page'] ?? '', $_SERVER['HTTP_REFERER'] ?? '');
            Option::set('main', 'usticom_crm_page_' . $id, $page);
            $job = self::class . '::send(' . $id . ');';
            if (!CAgent::AddAgent($job, '', 'N', 300, '', 'Y', '', 100, false, false)) {
                throw new RuntimeException('Agent registration failed');
            }
        } catch (Throwable $e) {
            AddMessage2Log('Ошибка постановки заявки в очередь. Результат №' . $id, 'usticom.crm');
        }
    }

    public static function page($posted, $referer): string
    {
        foreach ([$posted, $referer] as $input) {
            if (!is_string($input) || strlen($input) > 2048) {
                continue;
            }
            $parts = parse_url($input);
            $host = strtolower($parts['host'] ?? '');
            $path = $parts['path'] ?? '/';
            if (in_array($host, ['usticom.ru', 'www.usticom.ru', 'cm35814-bitrix-q5xcg.tw1.ru'], true)
                && !preg_match('~^/(?:local/ajax|bitrix|ajax)(?:/|$)|[\x00-\x1f]~i', $path)) {
                return 'https://' . $host . $path;
            }
        }
        return '';
    }

    public static function call(string $method, array $params): array
    {
        $url = Option::get('main', 'usticom_crm_webhook', '');
        if (!preg_match('~^https://usticom24\.ru/rest/[0-9]+/[a-zA-Z0-9_]+/$~D', $url)) {
            throw new RuntimeException('Webhook configuration');
        }
        $http = new HttpClient(['socketTimeout' => 5, 'streamTimeout' => 10, 'redirect' => false]);
        $http->setHeader('Content-Type', 'application/json');
        $raw = $http->post($url . $method . '.json', json_encode($params, JSON_THROW_ON_ERROR));
        $reply = json_decode((string)$raw, true, 512, JSON_THROW_ON_ERROR);
        if (!isset($reply['result']) || isset($reply['error']) || $http->getStatus() !== 200) {
            throw new RuntimeException('CRM request failed');
        }
        return $reply['result'];
    }

    public static function lookup(int $type, string $key): int
    {
        $result = self::call('crm.item.list', [
            'entityTypeId' => $type, 'select' => ['id', 'originId', 'originatorId'],
            'filter' => ['=originatorId' => self::ORIGIN, '=originId' => $key],
        ]);
        if (!isset($result['items'])) {
            throw new RuntimeException('Invalid lookup');
        }
        foreach ($result['items'] as $item) {
            if (($item['originId'] ?? '') === $key && ($item['originatorId'] ?? '') === self::ORIGIN) {
                return (int)$item['id'];
            }
        }
        return 0;
    }

    private static function contact(string $name, string $phone, string $email, string $key): int
    {
        $matches = self::call('crm.duplicate.findbycomm', ['entity_type' => 'CONTACT', 'type' => 'PHONE', 'values' => [$phone]]);
        $ids = $matches['CONTACT'] ?? [];
        if (count($ids) === 1) {
            return (int)reset($ids);
        }
        $id = self::lookup(3, $key);
        if ($id) {
            return $id;
        }
        $fm = [['typeId' => 'PHONE', 'valueType' => 'WORK', 'value' => $phone]];
        if ($email !== '') {
            $fm[] = ['typeId' => 'EMAIL', 'valueType' => 'WORK', 'value' => $email];
        }
        $result = self::call('crm.item.add', ['entityTypeId' => 3, 'fields' => [
            'name' => $name, 'fm' => $fm, 'assignedById' => self::OWNER, 'sourceId' => 'EMAIL',
            'originatorId' => self::ORIGIN, 'originId' => $key,
        ]]);
        return (int)($result['item']['id'] ?? 0);
    }

    public static function send(int $id): string
    {
        $retry = self::class . '::send(' . $id . ');';
        try {
            if (!Loader::includeModule('form')) {
                return $retry;
            }
            $values = CFormResult::GetDataByID($id, [], $row, $answers);
            if (!$values || !isset(self::FORMS[(int)$row['FORM_ID']])) {
                return $retry;
            }
            $formId = (int)$row['FORM_ID'];
            $form = self::FORMS[$formId];
            $value = static fn(string $sid): string => trim((string)($values[$sid][0]['USER_TEXT'] ?? ''));
            $name = $value($form[1]);
            $phone = $value($form[2]);
            $email = $value($form[3]);
            if ($phone === '') {
                return $retry;
            }
            $key = 'form-' . $formId . '-' . $id;
            $deal = self::lookup(2, $key);
            if (!$deal) {
                $contact = self::contact($name, $phone, $email, $key);
                if (!$contact) {
                    return $retry;
                }
                $page = Option::get('main', 'usticom_crm_page_' . $id, '');
                $lines = ['Источник: сайт', 'Форма: ' . $form[0], 'Заявка №' . $id, 'Страница: ' . ($page ?: 'не передана'), 'Имя: ' . $name, 'Телефон: ' . $phone];
                if ($email !== '') {
                    $lines[] = 'E-mail: ' . $email;
                }
                foreach (array_slice($form, 4) as $sid) {
                    $text = $value($sid);
                    if ($text !== '') {
                        $lines[] = $text;
                    }
                }
                $result = self::call('crm.item.add', ['entityTypeId' => 2, 'fields' => [
                    'title' => 'Сайт — ' . $form[0] . ' №' . $id, 'sourceId' => 'EMAIL',
                    'sourceDescription' => $page, 'comments' => implode("\n", array_map('htmlspecialcharsbx', $lines)),
                    'categoryId' => 1, 'stageId' => 'C1:NEW', 'assignedById' => self::OWNER,
                    'contactId' => $contact, 'originatorId' => self::ORIGIN, 'originId' => $key,
                ]]);
                $deal = (int)($result['item']['id'] ?? 0);
            }
            if (!$deal || !CFormResult::SetCRMFlag($id, 'Y')) {
                return $retry;
            }
            Option::delete('main', ['name' => 'usticom_crm_page_' . $id]);
            return '';
        } catch (Throwable $e) {
            AddMessage2Log('Повторная отправка заявки №' . $id . ' (' . get_class($e) . ')', 'usticom.crm');
            return $retry;
        }
    }
}

EventManager::getInstance()->addEventHandlerCompatible('form', 'onAfterResultAdd', [UsticomWebsiteCrm::class, 'enqueue']);
