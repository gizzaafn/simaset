<?php
$pageTitle = $pageTitle ?? 'SIMASET';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            color: #111827;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
        }

        .main-wrap {
            max-width: 1080px;
            margin: 0 auto;
            padding: 2.25rem 1.25rem 3rem;
        }

        .page-title {
            font-size: 1.55rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.2rem;
        }

        .page-subtitle {
            font-size: 0.88rem;
            color: #6b7280;
            margin-bottom: 0;
        }

        .section-heading {
            font-size: 1.05rem;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }

        .btn-dark-basic {
            background-color: #111827;
            border: 1px solid #111827;
            color: #ffffff;
            border-radius: 6px;
            padding: 0.45rem 0.95rem;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .btn-dark-basic:hover,
        .btn-dark-basic:focus {
            background-color: #1f2937;
            border-color: #1f2937;
            color: #ffffff;
        }

        .btn-action {
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            color: #374151;
            border-radius: 6px;
            padding: 0.28rem 0.72rem;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .btn-action:hover {
            background-color: #f3f4f6;
            color: #111827;
        }

        .btn-action-danger {
            color: #dc2626;
        }

        .btn-action-danger:hover {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .box-surface {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .table-basic {
            margin-bottom: 0;
        }

        .table-basic thead th {
            background-color: #f9fafb;
            color: #6b7280;
            font-size: 0.74rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.82rem 1.1rem;
            white-space: nowrap;
        }

        .table-basic tbody td {
            padding: 0.88rem 1.1rem;
            border-bottom: 1px solid #f3f4f6;
            font-size: 0.88rem;
            color: #1f2937;
            vertical-align: middle;
        }

        .table-basic tbody tr:last-child td {
            border-bottom: none;
        }

        .table-basic tbody tr:hover {
            background-color: #f9fafb;
        }

        .form-label-basic {
            font-size: 0.84rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.35rem;
        }

        .form-control-basic {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 0.52rem 0.8rem;
            font-size: 0.9rem;
            color: #111827;
        }

        .form-control-basic:focus {
            border-color: #111827;
            box-shadow: 0 0 0 3px rgba(17, 24, 39, 0.08);
        }
    </style>
</head>
<body>
<main class="main-wrap">
