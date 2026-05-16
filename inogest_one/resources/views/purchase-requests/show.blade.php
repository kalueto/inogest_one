@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Pedido de Compra #{{ $request->code }}</h2>
        <a href="{{ route('purchase-requests.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h5>Informações do Pedido</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Área:</strong> {{ $request->area->name }}</p>
                            <p><strong>Solicitante:</strong> {{ $request->user->name }}</p>
                            <p><strong>Data:</strong> {{ $request->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Prioridade:</strong> 
                                <span class="badge {{ $request->priority === 'urgente' ? 'bg-danger' : 'bg-secondary' }}">
                                    {{ ucfirst($request->priority) }}
                                </span>
                            </p>
                            <p><strong>Status:</strong> 
                                @if($request->status === 'pendente')
                                    <span class="badge bg-warning">Pendente</span>
                                @elseif($request->status === 'validado')
                                    <span class="badge bg-success">Validado</span>
                                @elseif($request->status === 'rejeitado')
                                    <span class="badge bg-danger">Rejeitado</span>
                                @elseif($request->status === 'em_plano')
                                    <span class="badge bg-info">Em Plano</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    @if($request->notes)
                    <div class="mt-3">
                        <strong>Observações:</strong>
                        <p class="text-muted">{{ $request->notes }}</p>
                    </div>
                    @endif
                    @if($request->rejection_reason)
                    <div class="alert alert-danger mt-3">
                        <strong>Motivo da Rejeição:</strong> {{ $request->rejection_reason }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Produtos Solicitados</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Preço Unit.</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($request->items as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->quantity }} {{ $item->product->unit }}</td>
                                <td>{{ number_format($item->last_price, 2, ',', '.') }} Kz</td>
                                <td><strong>{{ number_format($item->subtotal_estimado, 2, ',', '.') }} Kz</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total Estimado:</th>
                                <th class="text-primary">{{ number_format($request->total_estimado, 2, ',', '.') }} Kz</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5>Ações</h5>
                </div>
                <div class="card-body">
                    @if($request->status === 'pendente' && auth()->user()->profile->role === 'gestor')
                        <form action="{{ route('purchase-requests.validate', $request) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i> Validar Pedido
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="bi bi-x-circle"></i> Rejeitar Pedido
                        </button>
                    @elseif($request->status === 'validado')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Pedido validado e pronto para consolidação
                        </div>
                    @elseif($request->status === 'em_plano')
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Pedido incluído em plano de compra
                        </div>
                    @elseif($request->status === 'rejeitado')
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle"></i> Pedido rejeitado
                        </div>
                    @endif

                    @if($request->status === 'pendente' && $request->user_id === auth()->id())
                        <hr>
                        <form action="{{ route('purchase-requests.destroy', $request) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este pedido?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-trash"></i> Excluir Pedido
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('purchase-requests.reject', $request) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title">Rejeitar Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Motivo da Rejeição *</label>
                        <textarea name="rejection_reason" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Rejeitar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
