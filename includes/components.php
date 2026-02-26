<?php
// Simple UI helpers to keep views clean

function render_alert($type, $message)
{
    // $type: success | error | info | warning
    $map = [
        'success' => ['bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-200', 'icon' => 'check_circle'],
        'error'   => ['bg' => 'bg-red-50',   'text' => 'text-red-700',   'border' => 'border-red-200',   'icon' => 'error'],
        'info'    => ['bg' => 'bg-blue-50',  'text' => 'text-blue-700',  'border' => 'border-blue-200',  'icon' => 'info'],
        'warning' => ['bg' => 'bg-yellow-50','text' => 'text-yellow-800','border' => 'border-yellow-200','icon' => 'warning']
    ];
    $c = $map[$type] ?? $map['info'];
    echo '<div class="mb-4 p-3 rounded border '.htmlspecialchars($c['bg']).' '.htmlspecialchars($c['text']).' '.htmlspecialchars($c['border']).'">'
        .'<div class="flex items-start gap-2">'
        .'<span class="material-symbols-outlined">'.htmlspecialchars($c['icon']).'</span>'
        .'<div>'.htmlspecialchars($message).'</div>'
        .'</div>'
        .'</div>';
}

function render_status_badge($status)
{
    $status = strtolower((string)$status);
    $map = [
        'approved' => 'bg-green-100 text-green-800',
        'pending'  => 'bg-yellow-100 text-yellow-800',
        'rejected' => 'bg-red-100 text-red-800',
        'sold'     => 'bg-blue-100 text-blue-800'
    ];
    $cls = $map[$status] ?? 'bg-gray-100 text-gray-800';
    echo '<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold '.htmlspecialchars($cls).'">'
        .ucfirst(htmlspecialchars($status)).'</span>';
}

?>
