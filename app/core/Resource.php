<?php
namespace Core;

abstract class Resource
{
    protected static array $fields      = [];
    protected static string $primaryKey = 'id';

    public static function resource($record): array
    {
        return static::transform($record);
    }

    public static function collection($records): array
    {
        $collection = [];

        foreach ($records as $record) {
            $collection[$record->{static::$primaryKey}] = static::transform($record);
        }

        return $collection;
    }

    protected static function transform($record): array
    {
        $data = [];

        foreach (static::$fields as $field) {
            $data[$field] = $record->$field;
        }

        return $data;
    }

    protected static function additional($record): array
    {
        return [];
    }
}
