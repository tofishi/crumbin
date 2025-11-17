 
    <h2>Sales Report</h2>
    @if(count($salesData))
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    @foreach(array_keys($salesData[0]) as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($salesData as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No valid sales data found.</p>
    @endif

    <h2>Payout Report</h2>
    @if(count($payoutData))
        <table border="1" cellpadding="5" cellspacing="0">
            <thead>
                <tr>
                    @foreach(array_keys($payoutData[0]) as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($payoutData as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No valid payout data found.</p>
    @endif
 
