<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-medium text-[var(--text-primary)]">Gestão de Vitrine</h1>
            <p class="text-sm text-[var(--text-muted)]">Controle de produtos expostos (Pastelaria, Bar, Padaria)</p>
        </div>
    </div>
    
    <!-- Selector de Área -->
    <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-4 mb-6" style="border-radius: var(--radius-card);">
        <div class="flex gap-4">
            @foreach($areas as $key => $label)
                <button wire:click="updatedArea" wire:loading.attr="disabled" 
                        class="px-4 py-2 {{ $area === $key ? 'bg-[var(--nexa-primary)] text-white' : 'bg-[var(--bg-input)] text-[var(--text-secondary)]' }}" 
                        style="border-radius: var(--radius-button);"
                        value="{{ $key }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>
    
    <!-- Stock Disponível na Produção -->
    <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6 mb-6" style="border-radius: var(--radius-card);">
        <h2 class="text-lg font-medium text-[var(--text-primary)] mb-4">📦 Stock Disponível na Produção</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($availableDosedStock as $stock)
                <div class="p-3 border border-[var(--border-card)] rounded-xl">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-medium text-[var(--text-primary)]">{{ $stock['product_name'] }}</p>
                            <p class="text-xs text-[var(--text-muted)]">Disponível: {{ $stock['quantity_available'] }} un</p>
                            <p class="text-xs text-[var(--text-muted)]">Custo: {{ number_format($stock['cost_per_unit'], 2) }} Kz</p>
                        </div>
                        <button wire:click="openTransferModal('{{ $stock['id'] }}')" 
                                class="text-[var(--nexa-primary)] hover:text-[var(--nexa-primary-dark)]">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        @if(count($availableDosedStock) === 0)
            <p class="text-center text-[var(--text-muted)] py-4">Nenhum produto disponível na produção.</p>
        @endif
    </div>
    
    <!-- Stock Actual da Vitrine -->
    <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
        <h2 class="text-lg font-medium text-[var(--text-primary)] mb-4">🪟 Stock Actual - {{ ucfirst($area) }}</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-[var(--border-card)]">
                        <th class="text-left text-xs font-medium text-[var(--text-muted)] py-3">Produto</th>
                        <th class="text-center text-xs font-medium text-[var(--text-muted)] py-3">Quantidade</th>
                        <th class="text-right text-xs font-medium text-[var(--text-muted)] py-3">Preço Unit.</th>
                        <th class="text-right text-xs font-medium text-[var(--text-muted)] py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($displayStock as $item)
                        <tr class="border-b border-[var(--border-card)]">
                            <td class="py-3 text-sm text-[var(--text-primary)]">{{ $item['product_name'] }}</td>
                            <td class="py-3 text-center text-sm text-[var(--text-primary)]">{{ $item['quantity'] }} un</td>
                            <td class="py-3 text-right text-sm text-[var(--text-primary)]">{{ number_format($item['unit_price'], 2) }} Kz</td>
                            <td class="py-3 text-right">
                                @if($item['is_below_minimum'])
                                    <span class="text-xs px-2 py-1 rounded-full bg-[var(--nexa-danger)]/10 text-[var(--nexa-danger)]">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Stock Mínimo
                                    </span>
                                @else
                                    <span class="text-xs px-2 py-1 rounded-full bg-[var(--nexa-success)]/10 text-[var(--nexa-success)]">
                                        <i class="fas fa-check-circle mr-1"></i>OK
                                    </span>
                                @endif
                                @if($item['expiry_date'])
                                    <span class="text-xs text-[var(--text-muted)] ml-2">Val: {{ $item['expiry_date'] }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[var(--text-secondary)]">
                                <i class="fas fa-store fa-2x mb-2 opacity-50"></i>
                                <p>Nenhum produto na vitrine.</p>
                                <p class="text-sm">Transfira produtos da produção para a vitrine.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Modal de Transferência -->
    @if($showTransferModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-[var(--bg-card)] border border-[var(--border-card)] w-full max-w-md" style="border-radius: var(--radius-card);">
                <div class="p-4 border-b border-[var(--border-card)] flex justify-between items-center">
                    <h3 class="text-lg font-medium text-[var(--text-primary)]">Transferir para Vitrine</h3>
                    <button wire:click="$set('showTransferModal', false)" class="text-[var(--text-muted)] hover:text-[var(--nexa-danger)]">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Produto</label>
                        <input type="text" value="{{ $selectedProduct['product_name'] ?? '' }}" disabled class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Quantidade</label>
                        <input type="number" wire:model="transferQuantity" step="1" min="1" max="{{ $selectedProduct['quantity_available'] ?? 0 }}" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                        <p class="text-xs text-[var(--text-muted)] mt-1">Disponível: {{ $selectedProduct['quantity_available'] ?? 0 }} un</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Preço de Venda (Kz)</label>
                        <input type="number" wire:model="transferUnitPrice" step="0.01" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Localização (opcional)</label>
                        <input type="text" wire:model="transferLocation" placeholder="Ex: Vitrine Central, Geladeira Sul" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                    </div>
                </div>
                <div class="p-4 border-t border-[var(--border-card)] flex justify-end gap-3">
                    <button wire:click="$set('showTransferModal', false)" class="px-4 py-2 text-sm text-[var(--text-secondary)]">Cancelar</button>
                    <button wire:click="transferToDisplay" class="bg-[var(--nexa-primary)] text-white px-4 py-2 text-sm" style="border-radius: var(--radius-button);">
                        <i class="fas fa-exchange-alt mr-2"></i>Transferir
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
