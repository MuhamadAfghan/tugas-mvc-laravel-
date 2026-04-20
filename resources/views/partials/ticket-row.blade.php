<tr>
    <td>{{ $ticket->id ?? '-' }}</td>
    <td>{{ $ticket->title ?? '-' }}</td>
    <td>
        @if (isset($ticket->status))
            <span class="badge bg-info">{{ $ticket->status }}</span>
        @else
            -
        @endif
    </td>
    <td>
        @if (isset($ticket->priority))
            <span class="badge bg-warning">{{ $ticket->priority }}</span>
        @else
            -
        @endif
    </td>
</tr>
