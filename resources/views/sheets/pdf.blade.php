<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @font-face {
            font-family: ipag;
            font-style: normal;
            font-weight: normal;
            src: url('{{ resource_path('fonts/migmix-2p-regular.ttf') }}') format('truetype');
        }
        @font-face {
            font-family: ipag;
            font-style: normal;
            font-weight: bold;
            src: url('{{ resource_path('fonts/migmix-2p-bold.ttf') }}') format('truetype');
        }
        body {
            font-family: ipag;
        }
        @page {
            margin: 0;
        }
        table.items {
            width: 95%;
            margin: 0 auto;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table.items th,
        table.items td {
            border: 1px solid #333;
            font-size: 12px;
            padding: 2px 4px;
        }
        table.items th {
            font-size: 14px;
            text-align: center;
            font-weight: normal;
        }
        .stamp {
            border-collapse: collapse;
            float: left;
            margin-right: 24px;
            text-align: center;
        }
        .stamp th,
        .stamp td {
            border: 1px solid #333;
            padding: 2px 8px;
            font-weight: normal;
        }
    </style>
</head>
<body style="margin: 10px;">
    <div>
        <div style="float: left; font-size: 18px;">{{ $definition['pdfTitle'] }}</div>
        <div style="float: right; font-size: 14px;">{{ $sheet->workDateLabel() }}</div>
        <div style="clear: both;"></div>
    </div>
    <div style="margin-top: 16px;">
        <table class="stamp">
            <tr><th>検査結果確認</th></tr>
            <tr><td>{{ $sheet->result?->abbreviation }}&nbsp;</td></tr>
        </table>
        <table class="stamp">
            <tr>
                <th>確認</th>
                <th>発行</th>
            </tr>
            <tr>
                <td>{{ $sheet->confirmer?->abbreviation }}&nbsp;</td>
                <td>{{ $sheet->issuer?->abbreviation }}&nbsp;</td>
            </tr>
        </table>
        <div style="clear: both;"></div>
    </div>
    <div style="margin-top: 16px;">
        <table class="items">
            <tr>
                <th style="width: 8%;">{{ $definition['pdfDate'] }}</th>
                @if ($definition['hasDepot'])
                    <th style="width: 10%;">格納</th>
                @endif
                <th>品名</th>
                <th style="width: 10%;">荷姿</th>
                <th style="width: 10%;">数量</th>
                @if (in_array('palette_name', $definition['lineColumns'], true))
                    <th style="width: 10%;">パレット数</th>
                @endif
                <th style="width: 16%;">お客様</th>
                <th style="width: 10%;">便名</th>
                <th style="width: 8%;">受入検査</th>
                <th style="width: 8%;">検査員</th>
            </tr>
            @foreach ($sheet->items as $item)
                <tr>
                    <td style="text-align: center;">{{ $sheet->inout_date?->format('m/d') }}</td>
                    @if ($definition['hasDepot'])
                        <td style="text-align: center;">{{ $item->depot }}</td>
                    @endif
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->style_name }}</td>
                    <td style="text-align: center;">{{ $item->num_name }}</td>
                    @if (in_array('palette_name', $definition['lineColumns'], true))
                        <td style="text-align: center;">{{ $item->palette_name }}</td>
                    @endif
                    <td style="text-align: center;">{{ $item->customer }}</td>
                    <td style="text-align: center;">{{ $item->shipping }}</td>
                    <td style="text-align: center;">{{ __('sheets.marks.'.$item->inspection_flag) }}</td>
                    <td style="text-align: center;">{{ $item->inspector?->abbreviation }}</td>
                </tr>
            @endforeach
        </table>
    </div>
</body>
</html>
