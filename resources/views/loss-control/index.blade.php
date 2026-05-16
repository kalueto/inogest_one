@extends('layouts.app')
@section('title', 'Controlo de Perdas')

@section('content')
<div class="space-y-6" x-data="{ showChart: true }">

  {{-- Cabeçalho Premium --}}
  <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100/60 relative overflow-hidden">
    <div class="absolute -right-24 -top-24 w-96 h-96 bg-gradient-to-br from-red-50 to-orange-50 rounded-full blur-3xl opacity-60 pointer-events-none"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-50/80 border border-red-100 text-red-700 text-xs font-semibold mb-3 tracking-wide uppercase">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
          Módulo de Inventário
        </div>
        <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Controlo de Perdas</h1>
        <p class="text-slate-500 mt-2 font-medium max-w-xl">Registe e monitore perdas de produtos devido a estragos, validade ou roubo.</p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
        <a href="{{ route('loss-control.create') }}" class="group relative px-5 py-3 bg-gradient-to-r from-red-600 to-rose-600 text-white font-semibold rounded-2xl hover:from-red-700 hover:to-rose-700 transition-all duration-300 shadow-md shadow-red-500/25 hover:shadow-xl hover:shadow-red-500/40 hover:-translate-y-0.5 flex items-center justify-center gap-2 overflow-hidden">
          <div class="absolute inset-0 bg-white/20 -skew-x-12 -translate-x-full group-hover:animate-shine"></div>
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Lançar Perda
        </a>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 px-5 py-4 rounded-2xl text-sm font-medium flex items-center gap-3 shadow-sm">
      <div class="bg-green-100 p-1.5 rounded-full">
        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
      </div>
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl text-sm font-medium flex items-center gap-3 shadow-sm">
      <div class="bg-red-100 p-1.5 rounded-full">
        <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </div>
      {{ session('error') }}
    </div>
  @endif

  {{-- Filtros --}}
  <div class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100">
    <form method="GET" action="{{ route('loss-control.index') }}" class="flex flex-col md:flex-row items-end gap-4">
      <div class="w-full md:w-1/3">
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Data Inicial</label>
        <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500/20 focus:border-red-500">
      </div>
      <div class="w-full md:w-1/3">
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Data Final</label>
        <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-red-500/20 focus:border-red-500">
      </div>
      <div class="w-full md:w-auto">
        <button type="submit" class="w-full md:w-auto px-6 py-2.5 bg-slate-800 text-white font-medium rounded-xl hover:bg-slate-700 transition-colors">
          Aplicar Filtros
        </button>
      </div>
    </form>
  </div>

  {{-- Cards de KPI Premium --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Valor Perdido -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group">
      <div class="absolute top-0 right-0 p-4 opacity-5 transform translate-x-4 -translate-y-4 group-hover:scale-110 transition-transform duration-500">
        <svg class="w-24 h-24 text-red-500" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
        </svg>
      </div>
      <div class="relative z-10 flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-100 to-rose-50 flex items-center justify-center shrink-0 border border-red-200/50">
          <svg class="w-7 h-7 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
          </svg>
        </div>
        <div>
          <p class="text-sm font-medium text-slate-500 mb-1">Valor Total Perdido</p>
          <p class="text-2xl font-black tracking-tight text-slate-800">
            {{ number_format($totalLossValue, 2, ',', '.') }} <span class="text-sm font-semibold text-slate-400">KZ</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Qtd Perdida -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group">
      <div class="absolute top-0 right-0 p-4 opacity-5 transform translate-x-4 -translate-y-4 group-hover:scale-110 transition-transform duration-500">
        <svg class="w-24 h-24 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
          <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
      </div>
      <div class="relative z-10 flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-100 to-amber-50 flex items-center justify-center shrink-0 border border-orange-200/50">
          <svg class="w-7 h-7 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
        </div>
        <div>
          <p class="text-sm font-medium text-slate-500 mb-1">Quantidade Total Perdida</p>
          <p class="text-2xl font-black tracking-tight text-slate-800">
            {{ number_format($totalLossQuantity, 2, ',', '.') }} <span class="text-sm font-semibold text-slate-400">Itens</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Media -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 relative overflow-hidden group">
      <div class="relative z-10 flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-50 flex items-center justify-center shrink-0 border border-blue-200/50">
          <svg class="w-7 h-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
        </div>
        <div>
          <p class="text-sm font-medium text-slate-500 mb-1">Média Diária de Perda</p>
          <p class="text-2xl font-black tracking-tight text-slate-800">
            {{ number_format($dailyAverageLoss, 2, ',', '.') }} <span class="text-sm font-semibold text-slate-400">KZ</span>
          </p>
        </div>
      </div>
    </div>
  </div>

  {{-- Gráfico Evolutivo --}}
  @if($losses->count() > 0)
  <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-4">Evolução das Perdas no Período</h3>
    <div class="relative h-72 w-full">
      <canvas id="lossChart"></canvas>
    </div>
  </div>
  @endif

  {{-- Tabela de Histórico --}}
  <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
      <h2 class="text-lg font-bold text-slate-800">Histórico de Perdas</h2>
    </div>

    @if($losses->isEmpty())
      <div class="text-center py-16 px-4">
        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100 shadow-inner">
          <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
        </div>
        <h3 class="text-slate-800 font-semibold mb-1">Nenhuma Perda Registada</h3>
        <p class="text-slate-500 text-sm max-w-sm mx-auto">Não foram encontradas perdas no período selecionado.</p>
      </div>
    @else
    <div class="overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="text-xs text-slate-500 uppercase bg-slate-50/80">
          <tr>
            <th class="py-4 px-6 font-semibold tracking-wider">Data</th>
            <th class="py-4 px-6 font-semibold tracking-wider">Produto</th>
            <th class="py-4 px-6 font-semibold tracking-wider text-center">Quantidade</th>
            <th class="py-4 px-6 font-semibold tracking-wider">Motivo</th>
            <th class="py-4 px-6 font-semibold tracking-wider text-right">Custo</th>
            <th class="py-4 px-6 font-semibold tracking-wider">Observações</th>
            @if(auth()->user()->isManager() || auth()->user()->isSuperAdmin())
            <th class="py-4 px-6 font-semibold tracking-wider text-center">Acções</th>
            @endif
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($losses as $loss)
          <tr class="hover:bg-slate-50/80 transition-colors group">
            <td class="py-4 px-6">
              <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 font-medium text-xs border border-slate-200">
                {{ $loss->date_occurrence->format('d/m/Y') }}
              </span>
            </td>
            <td class="py-4 px-6 font-semibold text-slate-700">
                {{ $loss->product->name ?? 'Produto Removido' }}
            </td>
            <td class="py-4 px-6 text-center">
              <span class="inline-flex items-center px-2 py-1 rounded bg-orange-50 text-orange-700 font-bold border border-orange-100">
                {{ $loss->quantity }}
              </span>
            </td>
            <td class="py-4 px-6">
              <span class="text-slate-600 font-medium uppercase text-xs">{{ $loss->reason }}</span>
            </td>
            <td class="py-4 px-6 text-right font-bold text-red-600">
              {{ number_format($loss->total_loss_value, 2, ',', '.') }} <span class="text-xs font-normal text-slate-400">KZ</span>
            </td>
            <td class="py-4 px-6 text-slate-500 text-xs">
              {{ \Illuminate\Support\Str::limit($loss->notes, 30) }}
            </td>
            @if(auth()->user()->isManager() || auth()->user()->isSuperAdmin())
            <td class="py-4 px-6 text-center">
              <form action="{{ route('loss-control.destroy', $loss) }}" method="POST"
                    onsubmit="return confirm('ATENÇÃO: A eliminação deste registo NÃO devolve o stock automaticamente. Continuar?')">
                @csrf @method('DELETE')
                <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all opacity-0 group-hover:opacity-100 tooltip" title="Apagar Registo (Mantém Abate)">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </form>
            </td>
            @endif
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $losses->appends(request()->query())->links() }}
    </div>
    @endif
  </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if(document.getElementById('lossChart')) {
      const ctx = document.getElementById('lossChart').getContext('2d');
      const gradient = ctx.createLinearGradient(0, 0, 0, 400);
      gradient.addColorStop(0, 'rgba(239, 68, 68, 0.5)'); // red-500
      gradient.addColorStop(1, 'rgba(239, 68, 68, 0.0)');

      new Chart(ctx, {
        type: 'line',
        data: {
          labels: {!! $chartDates ?? '[]' !!},
          datasets: [{
            label: 'Valor Perdido',
            data: {!! $chartValues ?? '[]' !!},
            borderColor: '#ef4444',
            backgroundColor: gradient,
            borderWidth: 2,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: '#ef4444',
            pointBorderWidth: 2,
            pointRadius: 4,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: { borderDash: [4, 4] }
            },
            x: {
              grid: { display: false }
            }
          }
        }
      });
    }
  });
</script>
@endpush
@endsection
