<table class="table table-sm table-bordered bg-white" border="1" cellspacing="0" cellpadding="4" width="100%">
    <thead><tr>@foreach ($head as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
    <tbody>
        @forelse ($rows as $row)<tr>@foreach ($row as $c)<td>{{ $c }}</td>@endforeach</tr>
        @empty<tr><td colspan="{{ count($head) }}">No data.</td></tr>@endforelse
    </tbody>
</table>
