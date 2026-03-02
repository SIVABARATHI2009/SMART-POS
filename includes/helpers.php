<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function get_settings(): array
{
    $stmt = db()->query('SELECT * FROM settings ORDER BY id DESC LIMIT 1');
    return $stmt->fetch() ?: [
        'business_name' => 'FINCROP TECHNOLOGY',
        'upi_id' => '',
        'tax_percentage' => 0,
        'tax_enabled' => 0,
        'currency' => 'INR',
        'invoice_footer' => 'Thank you for choosing FINCROP TECHNOLOGY.'
    ];
}

function generate_invoice_number(): string
{
    return 'FC' . date('YmdHis');
}

function ist_datetime(): string
{
    $dt = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    return $dt->format('d-m-Y h:i A');
}
