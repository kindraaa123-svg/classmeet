<?php

namespace App\Support;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class SimpleXlsx
{
    public static function export(array $rows): string
    {
        $sheetXml = self::buildSheetXml($rows);
        $contentTypes = self::contentTypesXml();
        $rels = self::rootRelsXml();
        $workbook = self::workbookXml();
        $workbookRels = self::workbookRelsXml();
        $styles = self::stylesXml();

        $temp = tempnam(sys_get_temp_dir(), 'xlsx_');
        if ($temp === false) {
            throw new RuntimeException('Gagal membuat file temporary xlsx.');
        }

        $zip = new ZipArchive();
        if ($zip->open($temp, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($temp);
            throw new RuntimeException('Gagal membuka arsip xlsx.');
        }

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->close();

        $binary = file_get_contents($temp);
        @unlink($temp);

        if ($binary === false) {
            throw new RuntimeException('Gagal membaca hasil file xlsx.');
        }

        return $binary;
    }

    public static function import(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File xlsx tidak valid atau tidak bisa dibuka.');
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml === false) {
            $zip->close();
            throw new RuntimeException('Worksheet sheet1 tidak ditemukan di file xlsx.');
        }

        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml !== false) {
            $sharedStrings = self::parseSharedStrings($sharedStringsXml);
        }

        $zip->close();

        return self::parseSheetRows($sheetXml, $sharedStrings);
    }

    private static function buildSheetXml(array $rows): string
    {
        $xmlRows = [];
        foreach ($rows as $rowIndex => $rowValues) {
            $cells = [];
            foreach ($rowValues as $colIndex => $value) {
                $cellRef = self::columnName($colIndex + 1).($rowIndex + 1);
                $escaped = self::xmlEscape((string) $value);
                $cells[] = '<c r="'.$cellRef.'" t="inlineStr"><is><t>'.$escaped.'</t></is></c>';
            }
            $xmlRows[] = '<row r="'.($rowIndex + 1).'">'.implode('', $cells).'</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetData>'.implode('', $xmlRows).'</sheetData>'
            .'</worksheet>';
    }

    private static function parseSharedStrings(string $xml): array
    {
        $root = simplexml_load_string($xml);
        if (! $root instanceof SimpleXMLElement) {
            return [];
        }

        $root->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $items = $root->xpath('//x:si') ?: [];

        $strings = [];
        foreach ($items as $si) {
            $textNodes = $si->xpath('.//x:t') ?: [];
            $value = '';
            foreach ($textNodes as $node) {
                $value .= (string) $node;
            }
            $strings[] = $value;
        }

        return $strings;
    }

    private static function parseSheetRows(string $xml, array $sharedStrings): array
    {
        $root = simplexml_load_string($xml);
        if (! $root instanceof SimpleXMLElement) {
            throw new RuntimeException('Gagal membaca XML worksheet.');
        }

        $root->registerXPathNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $rowNodes = $root->xpath('//x:sheetData/x:row') ?: [];

        $rows = [];
        foreach ($rowNodes as $rowNode) {
            $line = [];
            $cells = $rowNode->xpath('x:c') ?: [];
            foreach ($cells as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $columnIndex = self::columnIndexFromReference($ref);
                if ($columnIndex < 1) {
                    continue;
                }

                $type = (string) ($cell['t'] ?? '');
                $value = '';

                if ($type === 'inlineStr') {
                    $textNodes = $cell->xpath('x:is/x:t') ?: [];
                    foreach ($textNodes as $node) {
                        $value .= (string) $node;
                    }
                } elseif ($type === 's') {
                    $indexNode = $cell->xpath('x:v');
                    $idx = isset($indexNode[0]) ? (int) $indexNode[0] : -1;
                    $value = $sharedStrings[$idx] ?? '';
                } else {
                    $valueNodes = $cell->xpath('x:v');
                    $value = isset($valueNodes[0]) ? (string) $valueNodes[0] : '';
                }

                $line[$columnIndex - 1] = trim($value);
            }

            if (! empty($line)) {
                ksort($line);
                $max = max(array_keys($line));
                $normalized = [];
                for ($idx = 0; $idx <= $max; $idx++) {
                    $normalized[$idx] = $line[$idx] ?? '';
                }
                $rows[] = $normalized;
            }
        }

        return $rows;
    }

    private static function xmlEscape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private static function columnName(int $index): string
    {
        $name = '';
        while ($index > 0) {
            $index--;
            $name = chr(65 + ($index % 26)).$name;
            $index = intdiv($index, 26);
        }

        return $name;
    }

    private static function columnIndexFromReference(string $ref): int
    {
        if (! preg_match('/^([A-Z]+)\d+$/', strtoupper($ref), $matches)) {
            return 0;
        }

        $letters = $matches[1];
        $index = 0;
        $length = strlen($letters);
        for ($i = 0; $i < $length; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - 64);
        }

        return $index;
    }

    private static function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private static function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private static function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets>'
            .'<sheet name="Users" sheetId="1" r:id="rId1"/>'
            .'</sheets>'
            .'</workbook>';
    }

    private static function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private static function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
            .'<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
            .'<borders count="1"><border/></borders>'
            .'<cellStyleXfs count="1"><xf/></cellStyleXfs>'
            .'<cellXfs count="1"><xf/></cellXfs>'
            .'</styleSheet>';
    }
}
