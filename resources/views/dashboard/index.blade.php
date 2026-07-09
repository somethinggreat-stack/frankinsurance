@extends('dashboard.layout')

@section('title', 'Leads')

@section('body')
  <h1>Quote requests</h1>
  <div class="muted">Every submission from the homepage questionnaire lands here.</div>

  <div class="stats">
    <div class="stat"><b>{{ $stats['total'] }}</b><span>Total leads</span></div>
    <div class="stat"><b>{{ $stats['today'] }}</b><span>Today</span></div>
    <div class="stat"><b>{{ $stats['week'] }}</b><span>Last 7 days</span></div>
    <div class="stat"><b>{{ $stats['files'] }}</b><span>With documents</span></div>
  </div>

  <form class="toolbar" method="GET" action="{{ route('admin.dashboard') }}">
    <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email, phone, address…" />
    <button class="btn" type="submit">Search</button>
    @if($search !== '')<a class="btn" style="background:#8592ab" href="{{ route('admin.dashboard') }}">Clear</a>@endif
  </form>

  <div class="panel">
    <table>
      <thead>
        <tr>
          <th>Received</th>
          <th>Name</th>
          <th>Coverage</th>
          <th class="hide-sm">Contact</th>
          <th class="hide-sm">State</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @forelse($submissions as $s)
          <tr class="row" onclick="window.location='{{ route('admin.submission', $s) }}'">
            <td style="white-space:nowrap;color:#6b7896">{{ optional($s->created_at)->format('M j, Y') }}<br><span style="font-size:12px">{{ optional($s->created_at)->format('g:i A') }}</span></td>
            <td><span class="name">{{ $s->displayName() }}</span></td>
            <td>
              @forelse(($s->coverage ?? []) as $c)<span class="pill">{{ $c }}</span>@empty<span class="muted">—</span>@endforelse
              @if($s->declaration_path)<span class="pill tag-file">📎 file</span>@endif
            </td>
            <td class="hide-sm">
              @if($s->email)<div>{{ $s->email }}</div>@endif
              @if($s->phone)<div style="color:#6b7896">{{ $s->phone }}</div>@endif
            </td>
            <td class="hide-sm">{{ $s->state ?: '—' }}</td>
            <td style="text-align:right"><a href="{{ route('admin.submission', $s) }}">View →</a></td>
          </tr>
        @empty
          <tr><td colspan="6"><div class="empty">No quote requests yet. New submissions will appear here automatically.</div></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($submissions->hasPages())
    <div class="pager">
      @if($submissions->onFirstPage())<span class="muted">← Prev</span>@else<a href="{{ $submissions->previousPageUrl() }}">← Prev</a>@endif
      <span class="muted">&nbsp;Page {{ $submissions->currentPage() }} of {{ $submissions->lastPage() }}&nbsp;</span>
      @if($submissions->hasMorePages())<a href="{{ $submissions->nextPageUrl() }}">Next →</a>@else<span class="muted">Next →</span>@endif
    </div>
  @endif
@endsection
