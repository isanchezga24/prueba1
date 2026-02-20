<tr>
    <td>{{ $auto->plaka }}</td>
    <td>{{ $auto->marka }}</td>
    <td>{{ $auto->modeloa }}</td>
    <td>
        @if($auto->user)
            {{ $auto->user->izena }} {{ $auto->user->abizena }}
        @else
            No Owner
        @endif
    </td>
    <td>
        <form action="{{ route('autoa.destroy', $auto->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>
</tr>