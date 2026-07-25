<?php

namespace App\Helpers;

class ExportHelper
{
    public static function excel($orders)
    {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Penjualan.xls");

        echo "
        <table border='1'>
            <tr style='background:#ddd'>
                <th>No</th>
                <th>ID Pesanan</th>
                <th>Nama</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        ";

        $no = 1;
        $grandTotal = 0;

        foreach($orders as $order)
        {
            $grandTotal += $order['total'];

            echo "
            <tr>
                <td>{$no}</td>
                <td>{$order['id']}</td>
                <td>{$order['nama']}</td>
                <td>{$order['total']}</td>
                <td>{$order['status']}</td>
                <td>{$order['created_at']}</td>
            </tr>
            ";

            $no++;
        }

        echo "
        <tr>
            <td colspan='3'><b>Total Pendapatan</b></td>
            <td colspan='3'><b>{$grandTotal}</b></td>
        </tr>
        ";

        echo "</table>";

        exit;
    }

    public static function pdf($orders)
    {
        header("Content-Type:text/html");

        echo "
        <html>
        <head>

        <style>

        body{
            font-family:Arial;
            font-size:13px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #000;
            padding:8px;
        }

        h2{
            text-align:center;
        }

        </style>

        </head>

        <body>

        <h2>Laporan Penjualan</h2>

        <table>

        <tr>

        <th>No</th>

        <th>ID</th>

        <th>Nama</th>

        <th>Total</th>

        <th>Status</th>

        <th>Tanggal</th>

        </tr>";

        $no = 1;

        foreach($orders as $order)
        {
            echo "

            <tr>

            <td>{$no}</td>

            <td>{$order['id']}</td>

            <td>{$order['nama']}</td>

            <td>{$order['total']}</td>

            <td>{$order['status']}</td>

            <td>{$order['created_at']}</td>

            </tr>

            ";

            $no++;
        }

        echo "

        </table>

        </body>

        </html>";

        exit;
    }
}