<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-medium text-[var(--text-primary)]">Inventário de Turno - Vitrine</h1>
            <p class="text-sm text-[var(--text-muted)]">Controlo de entrada e saída de produtos expostos</p>
        </div>
    </div>
    
    <!-- Formulário de Abertura de Turno -->
    @if(!$currentShift && !$isClosing)
        <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
            <h2 class="text-lg font-medium text-[var(--text-primary)] mb-4">Abrir Novo Turno</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Data</label>
                    <input type="date" wire:model="shiftDate" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                    @error('shiftDate') <span class="text-xs text-[var(--nexa-danger)]">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Turno</label>
                    <select wire:model="shiftType" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                        @foreach($shiftTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('shiftType') <span class="text-xs text-[var(--nexa-danger)]">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Área</label>
                    <select wire:model="area" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                        <option value="pastelaria">Pastelaria</option>
                        <option value="bar">Bar</option>
                        <option value="padaria">Padaria</option>
                    </select>
                    @error('area') <span class="text-xs text-[var(--nexa-danger)]">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <button wire:click="openShift" class="bg-[var(--nexa-primary)] text-white px-6 py-2" style="border-radius: var(--radius-button);">
                <i class="fas fa-play mr-2"></i>Abrir Turno
            </button>
        </div>
    @endif
    
    <!-- Turno Actual - Em Andamento -->
    @if($currentShift && $currentShift->status === 'open' && !$isClosing)
        <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-[var(--text-primary)]">Turno em Andamento - {{ ucfirst($currentShift->area) }}</h2>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--nexa-warning)]/10 text-[var(--nexa-warning)] text-sm">
                    <i class="fas fa-spinner fa-pulse"></i> Aberto
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="p-3 bg-[var(--bg-input)] rounded-xl">
                    <p class="text-xs text-[var(--text-muted)]">Data</p>
                    <p class="text-sm font-medium text-[var(--text-primary)]">{{ \Carbon\Carbon::parse($currentShift->shift_date)->format('d/m/Y') }}</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl">
                    <p class="text-xs text-[var(--text-muted)]">Turno</p>
                    <p class="text-sm font-medium text-[var(--text-primary)]">{{ $shiftTypes[$currentShift->shift_type] ?? $currentShift->shift_type }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Produtos Encontrados -->
                <div>
                    <h3 class="text-md font-medium text-[var(--text-primary)] mb-2">📦 Encontrados na Abertura</h3>
                    <div class="space-y-1">
                        @forelse($currentShift->found_products ?? [] as $product)
                            <div class="flex justify-between text-sm">
                                <span>{{ $product['product_name'] }}</span>
                                <span>{{ $product['quantity'] }} un × {{ number_format($product['unit_price'], 2) }} Kz</span>
                            </div>
                        @empty
                            <p class="text-sm text-[var(--text-muted)]">Nenhum produto registado</p>
                        @endforelse
                        <div class="flex justify-between text-sm font-bold pt-2 border-t border-[var(--border-card)]">
                            <span>Total (Valor)</span>
                            <span>{{ number_format($currentShift->total_found_cost, 2) }} Kz</span>
                        </div>
                    </div>
                </div>
                
                <!-- Produtos a Registar no Fecho -->
                <div class="border-t md:border-t-0 md:border-l border-[var(--border-card)] pt-4 md:pt-0 md:pl-6">
                    <h3 class="text-md font-medium text-[var(--text-primary)] mb-2">🔚 Fecho do Turno</h3>
                    <p class="text-sm text-[var(--text-muted)] mb-3">Após o termino do turno, registe os produtos deixados na vitrine e o desperdício.</p>
                    <button wire:click="$set('isClosing', true)" class="bg-[var(--nexa-primary)] text-white px-4 py-2 text-sm" style="border-radius: var(--radius-button);">
                        <i class="fas fa-clipboard-list mr-2"></i>Registar Fecho
                    </button>
                </div>
            </div>
        </div>
    @endif
    
    <!-- Modal de Fecho de Turno -->
    @if($currentShift && $isClosing && $currentShift->status === 'open')
        <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6 my-6" style="border-radius: var(--radius-card);">
            <div class="flex justify-between items-center mb-6 border-b border-[var(--border-card)] pb-4">
                <h3 class="text-lg font-medium text-[var(--text-primary)]">Fechar Turno - Vitrine</h3>
                <button wire:click="$set('isClosing', false)" class="text-[var(--text-muted)] hover:text-[var(--nexa-danger)]">
                    <i class="fas fa-times"></i> Cancelar Fecho
                </button>
            </div>
            
            <p class="text-sm text-[var(--text-secondary)] mb-4">Registe os produtos que sobraram na vitrine e os que foram desperdiçados.</p>
            
            <!-- Produtos Deixados -->
            <h4 class="text-md font-medium text-[var(--text-primary)] mb-2">Produtos Deixados (Stock Final na Vitrine)</h4>
            <div class="overflow-x-auto mb-6">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-[var(--border-card)]">
                            <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Produto</th>
                            <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Preço Unit.</th>
                            <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Quantidade Deixada</th>
                            <th class="text-right text-xs font-medium text-[var(--text-muted)] py-2">Total Estimado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leftProducts as $index => $product)
                            <tr class="border-b border-[var(--border-card)]">
                                <td class="py-2 text-sm text-[var(--text-primary)]">{{ $product['product_name'] }}</td>
                                <td class="py-2 text-sm text-[var(--text-secondary)]">{{ number_format($product['unit_price'], 2) }} Kz</td>
                                <td class="py-2">
                                    <input type="number" wire:model="leftProducts.{{ $index }}.quantity" step="1" class="w-24 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] px-2 py-1" style="border-radius: var(--radius-input);">
                                </td>
                                <td class="py-2 text-right text-sm text-[var(--text-primary)]">
                                    {{ number_format(($leftProducts[$index]['quantity'] ?? 0) * ($product['unit_price'] ?? 0), 2) }} Kz
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Desperdício -->
            <h4 class="text-md font-medium text-[var(--text-primary)] mb-2">🗑️ Desperdício / Quebras</h4>
            <div class="overflow-x-auto mb-6">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-[var(--border-card)]">
                            <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Produto</th>
                            <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Quantidade Perdida</th>
                            <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Motivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($wasteProducts as $index => $product)
                            <tr class="border-b border-[var(--border-card)]">
                                <td class="py-2 text-sm text-[var(--text-primary)]">{{ $product['product_name'] }}</td>
                                <td class="py-2">
                                    <input type="number" wire:model="wasteProducts.{{ $index }}.quantity" step="1" class="w-24 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] px-2 py-1" style="border-radius: var(--radius-input);">
                                </td>
                                <td class="py-2">
                                    <input type="text" wire:model="wasteProducts.{{ $index }}.reason" placeholder="Ex: Passou de data..." class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] px-2 py-1" style="border-radius: var(--radius-input);">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Observações -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Observações Gerais</label>
                <textarea wire:model="notes" rows="2" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);" placeholder="Registe qualquer anomalia no turno..."></textarea>
            </div>
            
            <div class="flex justify-end gap-3">
                <button wire:click="closeShift" class="bg-[var(--nexa-primary)] text-white px-6 py-2 text-sm" style="border-radius: var(--radius-button);">
                    <i class="fas fa-check-circle mr-2"></i>Confirmar Fecho de Turno
                </button>
            </div>
        </div>
    @endif
    
    <!-- Resumo do Turno Fechado -->
    @if($currentShift && $currentShift->status === 'closed')
        <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-[var(--text-primary)]">Resumo do Turno - Vitrine</h2>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--nexa-success)]/10 text-[var(--nexa-success)] text-sm">
                    <i class="fas fa-check-circle"></i> Fechado
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center">
                    <p class="text-xs text-[var(--text-muted)]">Encontrados (Início)</p>
                    <p class="text-lg font-bold text-[var(--text-primary)]">{{ number_format($summary['found'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center border-l-4 border-[var(--nexa-primary)]">
                    <p class="text-xs text-[var(--text-muted)]">Reposições</p>
                    <p class="text-lg font-bold text-[var(--text-primary)]">+ {{ number_format($summary['restocked'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center border-l-4 border-[var(--nexa-warning)]">
                    <p class="text-xs text-[var(--text-muted)]">Deixados (Final)</p>
                    <p class="text-lg font-bold text-[var(--text-primary)]">- {{ number_format($summary['left'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center border-l-4 border-[var(--nexa-danger)]">
                    <p class="text-xs text-[var(--text-muted)]">Perdas / Quebras</p>
                    <p class="text-lg font-bold text-[var(--nexa-danger)]">- {{ number_format($summary['waste'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center border border-[var(--nexa-success)]">
                    <p class="text-xs text-[var(--text-muted)]">Vendas Esperadas</p>
                    <p class="text-xl font-bold text-[var(--nexa-success)]">{{ number_format($summary['expected_sales'], 2) }} Kz</p>
                </div>
            </div>
            
            <div class="border-t border-[var(--border-card)] pt-6">
                <h3 class="text-md font-medium text-[var(--text-primary)] mb-4">Conciliação com Vendas (POS)</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-4 bg-[var(--bg-card)] border border-[var(--border-card)] rounded-xl shadow-sm text-center">
                        <p class="text-sm text-[var(--text-muted)] mb-1">Vendas Esperadas</p>
                        <p class="text-2xl font-bold text-[var(--text-primary)]">{{ number_format($summary['expected_sales'], 2) }} Kz</p>
                    </div>
                    
                    <div class="flex items-center justify-center">
                        <i class="fas fa-arrows-alt-h text-2xl text-[var(--text-muted)]"></i>
                    </div>
                    
                    <div class="p-4 bg-[var(--bg-card)] border border-[var(--border-card)] rounded-xl shadow-sm text-center">
                        <p class="text-sm text-[var(--text-muted)] mb-1">Vendas Registadas</p>
                        <p class="text-2xl font-bold text-[var(--text-primary)]">{{ number_format($summary['registered_sales'], 2) }} Kz</p>
                    </div>
                </div>
                
                <div class="mt-6 flex items-center justify-between p-4 rounded-xl {{ $summary['has_divergence'] ? 'bg-[var(--nexa-danger)]/10 border border-[var(--nexa-danger)]' : 'bg-[var(--nexa-success)]/10 border border-[var(--nexa-success)]' }}">
                    <div>
                        <p class="text-sm font-medium {{ $summary['has_divergence'] ? 'text-[var(--nexa-danger)]' : 'text-[var(--nexa-success)]' }}">
                            Resultado da Conciliação
                        </p>
                        @if($summary['has_divergence'])
                            <p class="text-sm text-[var(--nexa-danger)] mt-1">Diferença encontrada entre o stock físico e o valor registado.</p>
                        @else
                            <p class="text-sm text-[var(--nexa-success)] mt-1">O stock físico confere perfeitamente com as vendas registadas.</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-[var(--text-muted)]">Divergência</p>
                        <p class="text-xl font-bold {{ $summary['has_divergence'] ? 'text-[var(--nexa-danger)]' : 'text-[var(--nexa-success)]' }}">
                            {{ number_format($summary['divergence'], 2) }} Kz
                        </p>
                    </div>
                </div>
            </div>
            
            @if($currentShift->notes)
                <div class="mt-6 p-3 bg-[var(--bg-input)] rounded-xl">
                    <p class="text-xs text-[var(--text-muted)]">Observações do Turno</p>
                    <p class="text-sm text-[var(--text-secondary)]">{{ $currentShift->notes }}</p>
                </div>
            @endif
        </div>
    @endif
</div>
