@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Plano de Compra #{{ $plan->code }}</h2>
        <div>
            <a href="{{ route('purchase-plans.export-pdf', $plan) }}" class="btn btn-outline-secondary" target="_blank">
                <i class="bi bi-file-pdf"></i> Exportar PDF
            </a>
            <a href="{{ route('purchase-plans.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h5>Informações do Plano</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Criado Por:</strong> {{ $plan->user->name }}</p>
                            <p><strong>Data Criação:</strong> {{ $plan->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Total de Pedidos:</strong> {{ $plan->purchaseRequests->count() }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong> 
                                @if($plan->status === 'rascunho')
                                    <span class="badge bg-secondary">Rascunho</span>
                                @elseif($plan->status === 'aprovado')
                                    <span class="badge bg-success">Aprovado</span>
                                @elseif($plan->status === 'em_compras')
                                    <span class="badge bg-info">Em Compras</span>
                                @elseif($plan->status === 'concluido')
                                    <span class="badge bg-primary">Concluído</span>
                                @endif
                            </p>
                            <p><strong>Total Estimado:</strong> <span class="text-primary fs-5">{{ number_format($plan->total_estimado, 2, ',', '.') }} Kz</span></p>
                        </div>
                    </div>
                    @if($plan->notes)
                    <div class="mt-3">
                        <strong>Observações:</strong>
                        <p class="text-muted">{{ $plan->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            @if($cashComparison)
            <div class="card mb-3">
                <div class="card-header">
                    <h5>Comparação com Caixa</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h6>Saldo Disponível</h6>
                            <p class="fs-5 {{ $cashComparison['sufficient'] ? 'text-success' : 'text-danger' }}">
                                {{ number_format($cashComparison['available_balance'], 2, ',', '.') }} Kz
                            </p>
                        </div>
                        <div class="col-md-4">
                            <h6>Valor do Plano</h6>
                            <p class="fs-5 text-primary">{{ number_format($cashComparison['plan_total'], 2, ',', '.') }} Kz</p>
                        </div>
                        <div class="col-md-4">
                            <h6>Diferença</h6>
                            <p class="fs-5 {{ $cashComparison['difference'] >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($cashComparison['difference'], 2, ',', '.') }} Kz
                            </p>
                        </div>
                    </div>
                    @if(!$cashComparison['sufficient'])
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Saldo insuficiente para executar este plano de compra.
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <div class="card mb-3">
                <div class="card-header">
                    <h5>Produtos Consolidados</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade Total</th>
                                <th>Preço Unit.</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($consolidatedItems as $item)
                            <tr>
                                <td>{{ $item['product_name'] }}</td>
                                <td>{{ $item['total_quantity'] }} {{ $item['unit'] }}</td>
                                <td>{{ number_format($item['avg_price'], 2, ',', '.') }} Kz</td>
                                <td><strong>{{ number_format($item['subtotal'], 2, ',', '.') }} Kz</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th class="text-primary">{{ number_format($plan->total_estimado, 2, ',', '.') }} Kz</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Pedidos Incluídos</h5>
                </div>
                <div class="card-body">
                    @foreach($itemsByArea as $areaName => $items)
                        <div class="mb-3">
                            <h6 class="text-primary">{{ $areaName }}</h6>
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Código Pedido</th>
                                        <th>Produto</th>
                                        <th>Quantidade</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $item)
                                    <tr>
                                        <td>{{ $item['request_code'] }}</td>
                                        <td>{{ $item['product_name'] }}</td>
                                        <td>{{ $item['quantity'] }} {{ $item['unit'] }}</td>
                                        <td>{{ number_format($item['subtotal'], 2, ',', '.') }} Kz</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5>Ações</h5>
                </div>
                <div class="card-body">
                    @if($plan->status === 'rascunho')
                        <form action="{{ route('purchase-plans.approve', $plan) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i> Aprovar Plano
                            </button>
                        </form>
                        
                        <form action="{{ route('purchase-plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Tem certeza?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash"></i> Excluir Plano
                            </button>
                        </form>
                    @elseif($plan->status === 'aprovado')
                        <form action="{{ route('purchase-plans.start-purchasing', $plan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-info w-100">
                                <i class="bi bi-cart"></i> Iniciar Compras
                            </button>
                        </form>
                    @elseif($plan->status === 'em_compras')
                        <form action="{{ route('purchase-plans.complete', $plan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-all"></i> Concluir Plano
                            </button>
                        </form>
                    @elseif($plan->status === 'concluido')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Plano concluído
                        </div>
                    @endif

                    @if($plan->status === 'rascunho')
                        <hr>
                        <h6>Gerenciar Pedidos</h6>
                        @foreach($plan->purchaseRequests as $request)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <small>{{ $request->code }}</small>
                                <form action="{{ route('purchase-plans.remove-request', [$plan, $request]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
