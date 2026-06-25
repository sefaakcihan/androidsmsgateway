<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ContactModel;
use App\Models\GroupModel;
use RuntimeException;
use ZipArchive;

final class ContactImportService
{
    public function import(array $uploadedFile, int $userId, ?int $groupId = null): int
    {
        if (($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Dosya yüklenemedi.');
        }

        $extension = strtolower(pathinfo((string) $uploadedFile['name'], PATHINFO_EXTENSION));

        if ($extension !== 'xlsx') {
            throw new RuntimeException('Sadece Excel (XLSX) formatı desteklenir.');
        }

        $rows = $this->readXlsx((string) $uploadedFile['tmp_name']);

        if ($rows === []) {
            return 0;
        }

        $contactModel = new ContactModel();
        $groupModel = new GroupModel();
        $count = 0;

        foreach ($rows as $row) {
            $phone = preg_replace('/[^\d\+]/', '', (string) ($row['phone_number'] ?? ''));

            if ($phone === '') {
                continue;
            }

            $contactId = $contactModel->create([
                'user_id' => $userId,
                'first_name' => (string) ($row['first_name'] ?? ''),
                'last_name' => (string) ($row['last_name'] ?? ''),
                'phone_number' => $phone,
                'custom_fields' => json_encode($row, JSON_UNESCAPED_UNICODE),
            ]);

            $resolvedGroupId = $groupId;

            if ($resolvedGroupId === null && !empty($row['group'])) {
                $resolvedGroupId = $groupModel->create($userId, (string) $row['group']);
            }

            if ($resolvedGroupId !== null) {
                $groupModel->addContact($resolvedGroupId, $contactId);
            }

            $count++;
        }

        return $count;
    }

    private function readXlsx(string $path): array
    {
        $archive = new ZipArchive();

        if ($archive->open($path) !== true) {
            throw new RuntimeException('Excel dosyası açılamadı.');
        }

        $sheetXml = $archive->getFromName('xl/worksheets/sheet1.xml');
        $stringsXml = $archive->getFromName('xl/sharedStrings.xml');

        if ($sheetXml === false) {
            $archive->close();
            throw new RuntimeException('Excel içeriği okunamadı.');
        }

        $sharedStrings = [];

        if ($stringsXml !== false) {
            $shared = simplexml_load_string($stringsXml);
            if ($shared !== false) {
                foreach ($shared->si as $item) {
                    $sharedStrings[] = (string) ($item->t ?? '');
                }
            }
        }

        $sheet = simplexml_load_string($sheetXml);
        $archive->close();

        if ($sheet === false) {
            throw new RuntimeException('Excel verisi çözümlenemedi.');
        }

        $rows = [];
        $header = null;

        foreach ($sheet->sheetData->row as $xmlRow) {
            $values = [];

            foreach ($xmlRow->c as $cell) {
                $type = (string) ($cell['t'] ?? '');
                $value = '';

                if ($type === 's') {
                    $key = (int) ($cell->v ?? 0);
                    $value = $sharedStrings[$key] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cell->is->t ?? '');
                } else {
                    $value = (string) ($cell->v ?? '');
                }

                $values[] = trim($value);
            }

            if ($header === null) {
                $header = array_map([$this, 'normalizeHeader'], $values);
                continue;
            }

            if ($values === []) {
                continue;
            }

            $row = [];

            foreach ($header as $index => $column) {
                $row[$column] = $values[$index] ?? '';
            }

            $rows[] = $this->normalizeRow($row);
        }

        return $rows;
    }

    private function normalizeHeader(string $value): string
    {
        $value = mb_strtolower(trim($value));

        return match ($value) {
            'ad', 'isim', 'name', 'first_name' => 'first_name',
            'soyad', 'surname', 'last_name' => 'last_name',
            'telefon', 'gsm', 'phone', 'phone_number', 'numara' => 'phone_number',
            'grup', 'group' => 'group',
            default => preg_replace('/[^a-z0-9_]+/u', '_', $value) ?: 'col_' . bin2hex(random_bytes(2)),
        };
    }

    private function normalizeRow(array $row): array
    {
        if (!isset($row['first_name']) && !empty($row['name'])) {
            $row['first_name'] = $row['name'];
        }

        return $row;
    }
}
