@extends('layouts.ufficio')

@section('title', 'Report')
@section('page-icon', '📊')
@section('page-title', 'Reportistica magazzino')

@section('content')

{{-- Filtro periodo --}}
<div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
  <span style="font-size:0.8rem;color:var(--text-muted);font-weight:600;">Periodo:</span>
  @foreach([7=>'Ultimi 7gg', 30=>'Ultimi 30gg', 90=>'Ultimi 90gg'] as $g => $label)
  <a href="{{ route('ufficio.report', ['giorni'=>$g]) }}"
     class="btn {{ $giorni==$g ? 'btn-primary' : 'btn-ghost' }} btn-sm">
    {{ $label }}
  </a>
  @endforeach
</div>

{{-- Cards statistiche --}}
<div class="stats-grid" style="margin-bottom:24px;">
  <div class="stat-card {{ $articoliCritici + $articoliZero > 0 ? 'red' : 'green' }}">
    <div class="stat-label">Sotto soglia</div>
    <div class="stat-value">{{ $articoliCritici + $articoliZero }}</div>
    <div class="stat-sub">di {{ $totaleArticoli }} articoli totali</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-label">Movimenti ({{ $giorni }}gg)</div>
    <div class="stat-value">{{ $totaleMovimenti }}</div>
    <div class="stat-sub">carichi + scarichi</div>
  </div>
  <div class="stat-card {{ $ordiniAperti > 0 ? 'orange' : 'accent' }}">
    <div class="stat-label">Ordini aperti</div>
    <div class="stat-value">{{ $ordiniAperti }}</div>
    <div class="stat-sub">bozza / inviato / parziale</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Articoli OK</div>
    <div class="stat-value">{{ $articoliOk }}</div>
    <div class="stat-sub">giacenza >= ottimale</div>
  </div>
</div>

{{-- Riepilogo stati giacenze --}}
<div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap;">
  <div style="display:flex;align-items:center;gap:6px;padding:8px 14px;background:var(--green-dim);border:1px solid var(--green);border-radius:var(--radius);font-size:0.85rem;">
    <span style="color:var(--green);font-weight:700;">{{ $articoliOk }}</span>
    <span style="color:var(--text-muted);">OK</span>
  </div>
  <div style="display:flex;align-items:center;gap:6px;padding:8px 14px;background:var(--orange-dim);border:1px solid var(--orange);border-radius:var(--radius);font-size:0.85rem;">
    <span style="color:var(--orange);font-weight:700;">{{ $articoliWarning }}</span>
    <span style="color:var(--text-muted);">Warning</span>
  </div>
  <div style="display:flex;align-items:center;gap:6px;padding:8px 14px;background:var(--red-dim);border:1px solid var(--red);border-radius:var(--radius);font-size:0.85rem;">
    <span style="color:var(--red);font-weight:700;">{{ $articoliCritici }}</span>
    <span style="color:var(--text-muted);">Critici</span>
  </div>
  <div style="display:flex;align-items:center;gap:6px;padding:8px 14px;background:var(--surface2);border:1px solid var(--border);border-radius:var(--radius);font-size:0.85rem;">
    <span style="color:var(--text-dim);font-weight:700;">{{ $articoliZero }}</span>
    <span style="color:var(--text-muted);">A zero</span>
  </div>
</div>

{{-- Grafico movimenti --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title">Movimenti per giorno (ultimi {{ $giorni }} giorni)</span></div>
  <div class="card-body">
    <canvas id="chartMovimenti" height="80"></canvas>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

{{-- Top articoli movimentati --}}
<div class="card">
  <div class="card-header"><span class="card-title">Top 10 articoli più movimentati</span></div>
  <table class="mecna-table">
    <thead>
      <tr><th>#</th><th>Articolo</th><th style="text-align:right">Mov.</th><th style="text-align:right">Scaricato</th></tr>
    </thead>
    <tbody>
      @forelse($topArticoli as $i => $item)
      <tr>
        <td class="mono text-muted" style="font-size:0.8rem;">{{ $i+1 }}</td>
        <td>
          <div class="mono text-accent" style="font-size:0.78rem;">{{ $item->articolo?->codice }}</div>
          <div style="font-size:0.85rem;">{{ $item->articolo?->descrizione }}</div>
        </td>
        <td style="text-align:right;font-family:var(--font-mono);font-weight:700;">{{ $item->num_movimenti }}</td>
        <td style="text-align:right;font-family:var(--font-mono);color:var(--text-muted);">
          {{ number_format($item->totale_scaricato, 0) }}
        </td>
      </tr>
      @empty
      <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px;">Nessun dato</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Consumi per categoria --}}
<div class="card">
  <div class="card-header"><span class="card-title">Consumi per categoria</span></div>
  <div class="card-body">
    @forelse($consumiCategoria as $item)
    <div style="margin-bottom:12px;">
      <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
        <span style="font-size:0.875rem;">{{ $item->categoria }}</span>
        <span style="font-family:var(--font-mono);font-size:0.85rem;color:var(--text-muted);">
          {{ number_format($item->totale, 0) }}
        </span>
      </div>
      <div class="progress-bar" style="height:8px;">
        <div class="progress-fill"
             style="width:{{ ($item->totale / $maxConsumo) * 100 }}%;background:var(--accent);">
        </div>
      </div>
    </div>
    @empty
    <div style="text-align:center;color:var(--text-muted);padding:20px;">Nessun dato</div>
    @endforelse
  </div>
</div>

</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
(function() {
  const ctx = document.getElementById('chartMovimenti');
  if (!ctx) return;

  const labels   = @json($labels);
  const carichi  = @json($carichi);
  const scarichi = @json($scarichi);

  new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [
        {
          label: 'Carichi',
          data: carichi,
          borderColor: '#22c55e',
          backgroundColor: 'rgba(34,197,94,0.12)',
          tension: 0.3,
          fill: true,
          pointRadius: 3,
        },
        {
          label: 'Scarichi',
          data: scarichi,
          borderColor: '#ef4444',
          backgroundColor: 'rgba(239,68,68,0.12)',
          tension: 0.3,
          fill: true,
          pointRadius: 3,
        }
      ]
    },
    options: {
      responsive: true,
      interaction: { intersect: false, mode: 'index' },
      plugins: {
        legend: {
          labels: { color: '#8888a0', font: { size: 12 } }
        },
        tooltip: {
          backgroundColor: '#1f1f24',
          borderColor: '#3a3a44',
          borderWidth: 1,
          titleColor: '#e8e8ef',
          bodyColor: '#8888a0',
        }
      },
      scales: {
        x: {
          ticks: { color: '#8888a0', font: { size: 11 } },
          grid:  { color: '#2a2a31' }
        },
        y: {
          ticks: { color: '#8888a0', font: { size: 11 } },
          grid:  { color: '#2a2a31' },
          beginAtZero: true
        }
      }
    }
  });
})();
</script>
@endpush
