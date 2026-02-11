<table>
    <thead>
        <tr>
            <th>Agence</th>
            <th>Nombre de paiements</th>
            <th>CA (XAF)</th>
            <th>Du</th>
            <th>Au</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($rows as $row)
            <tr>
                <td>{{ optional($row->agency)->name }}</td>
                <td>{{ $row->payments_count }}</td>
                <td>{{ $row->total_amount }}</td>
                <td>{{ $dateFrom }}</td>
                <td>{{ $dateTo }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
