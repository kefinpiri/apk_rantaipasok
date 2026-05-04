<?php

namespace App\Helpers;

class NumberHelper
{
    public static function rupiah($number, $prefix = 'Rp ')
    {
        return $prefix . number_format($number, 0, ',', '.');
    }

    public static function generateCode($prefix, $model, $field = 'code')
    {
        $last = $model::withTrashed()->orderBy('id', 'desc')->first();
        $number = $last ? (intval(substr($last->$field, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public static function generatePONumber()
    {
        $prefix = 'PO-' . date('Ym') . '-';
        $last = \App\Models\Purchase::withTrashed()
            ->where('po_number', 'like', $prefix . '%')
            ->orderBy('id', 'desc')->first();
        $number = $last ? (intval(substr($last->po_number, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public static function generateSONumber()
    {
        $prefix = 'SO-' . date('Ym') . '-';
        $last = \App\Models\Sale::withTrashed()
            ->where('so_number', 'like', $prefix . '%')
            ->orderBy('id', 'desc')->first();
        $number = $last ? (intval(substr($last->so_number, strlen($prefix))) + 1) : 1;
        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
