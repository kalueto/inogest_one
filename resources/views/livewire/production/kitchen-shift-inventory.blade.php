<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-medium text-[var(--text-primary)]">Inventário de Turno - Cozinha</h1>
            <p class="text-sm text-[var(--text-muted)]">Controlo do que entra e sai da câmara frigorífica</p>
        </div>
    </div>
    
    <!-- Formulário de Abertura de Turno -->
    @if(!$currentShift && !$isClosing)
        <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
            <h2 class="text-lg font-medium text-[var(--text-primary)] mb-4">Abrir Novo Turno</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Data</label>
                    <input type="date" wire:model="shiftDate" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                    @error('shiftDate') <span class="text-xs text-[var(--nexa-danger)]">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Turno</label>
                    <select wire:model="shiftType" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);">
                        <option value="morning">Manhã (06:00 - 14:00)</option>
                        <option value="afternoon">Tarde (14:00 - 22:00)</option>
                        <option value="night">Noite (22:00 - 06:00)</option>
                    </select>
                    @error('shiftType') <span class="text-xs text-[var(--nexa-danger)]">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <button wire:click="openShift" class="bg-[var(--nexa-primary)] text-white px-6 py-2" style="border-radius: var(--radius-button);">
                <i class="fas fa-play mr-2"></i>Abrir Turno
            </button>
        </div>
    @endif
    
    <!-- Modal de Registo de Produtos Encontrados -->
    @if($foundProducts && !$currentShift)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-[var(--bg-card)] border border-[var(--border-card)] w-full max-w-2xl" style="border-radius: var(--radius-card);">
                <div class="p-4 border-b border-[var(--border-card)] flex justify-between items-center">
                    <h3 class="text-lg font-medium text-[var(--text-primary)]">Produtos Encontrados (Stock Inicial)</h3>
                    <button wire:click="$set('foundProducts', null)" class="text-[var(--text-muted)] hover:text-[var(--nexa-danger)]">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4 max-h-96 overflow-y-auto">
                    <p class="text-sm text-[var(--text-secondary)] mb-4">Registe a quantidade de cada produto encontrado na câmara no início do turno.</p>
                    
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-[var(--border-card)]">
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Produto</th>
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Custo Unit.</th>
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Quantidade</th>
                                <th class="text-right text-xs font-medium text-[var(--text-muted)] py-2">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($foundProducts as $index => $product)
                                <tr class="border-b border-[var(--border-card)]">
                                    <td class="py-2 text-sm text-[var(--text-primary)]">{{ $product['product_name'] }}</td>
                                    <td class="py-2 text-sm text-[var(--text-secondary)]">{{ number_format($product['cost_per_unit'], 2) }} Kz</td>
                                    <td class="py-2">
                                        <input type="number" wire:model="foundProducts.{{ $index }}.quantity" step="1" class="w-24 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] px-2 py-1" style="border-radius: var(--radius-input);">
                                    </td>
                                    <td class="py-2 text-right text-sm text-[var(--text-primary)]">
                                        {{ number_format(($product['quantity'] ?? 0) * ($product['cost_per_unit'] ?? 0), 2) }} Kz
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-[var(--border-card)] flex justify-end gap-3">
                    <button wire:click="$set('foundProducts', null)" class="px-4 py-2 text-sm text-[var(--text-secondary)]">Cancelar</button>
                    <button wire:click="saveOpenShift" class="bg-[var(--nexa-success)] text-white px-4 py-2 text-sm" style="border-radius: var(--radius-button);">
                        <i class="fas fa-save mr-2"></i>Confirmar Abertura
                    </button>
                </div>
            </div>
        </div>
    @endif
    
    <!-- Turno Actual - Em Andamento -->
    @if($currentShift && $currentShift->status === 'open')
        <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-[var(--text-primary)]">Turno em Andamento</h2>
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
                    <p class="text-sm font-medium text-[var(--text-primary)]">{{ $currentShift->shift_type === 'morning' ? 'Manhã' : ($currentShift->shift_type === 'afternoon' ? 'Tarde' : 'Noite') }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Produtos Encontrados -->
                <div>
                    <h3 class="text-md font-medium text-[var(--text-primary)] mb-2">📦 Encontrados</h3>
                    <div class="space-y-1">
                        @forelse($currentShift->found_products ?? [] as $product)
                            <div class="flex justify-between text-sm">
                                <span>{{ $product['product_name'] }}</span>
                                <span>{{ $product['quantity'] }} un × {{ number_format($product['cost_per_unit'], 2) }} Kz</span>
                            </div>
                        @empty
                            <p class="text-sm text-[var(--text-muted)]">Nenhum produto registado</p>
                        @endforelse
                        <div class="flex justify-between text-sm font-bold pt-2 border-t border-[var(--border-card)]">
                            <span>Total</span>
                            <span>{{ number_format($currentShift->total_found_cost, 2) }} Kz</span>
                        </div>
                    </div>
                </div>
                
                <!-- Produtos a Registar no Fecho -->
                <div class="border-t md:border-t-0 md:border-l border-[var(--border-card)] pt-4 md:pt-0 md:pl-6">
                    <h3 class="text-md font-medium text-[var(--text-primary)] mb-2">🔚 Fecho do Turno (a registar)</h3>
                    <p class="text-sm text-[var(--text-muted)] mb-3">Após o termino do turno, registe os produtos deixados e o desperdício.</p>
                    <button wire:click="$set('isClosing', true)" class="bg-[var(--nexa-primary)] text-white px-4 py-2 text-sm" style="border-radius: var(--radius-button);">
                        <i class="fas fa-clipboard-list mr-2"></i>Registar Fecho
                    </button>
                </div>
            </div>
        </div>
    @endif
    
    <!-- Modal de Fecho de Turno -->
    @if($currentShift && $isClosing && $currentShift->status === 'open')
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 overflow-y-auto">
            <div class="bg-[var(--bg-card)] border border-[var(--border-card)] w-full max-w-3xl my-8" style="border-radius: var(--radius-card);">
                <div class="p-4 border-b border-[var(--border-card)] flex justify-between items-center">
                    <h3 class="text-lg font-medium text-[var(--text-primary)]">Fechar Turno</h3>
                    <button wire:click="$set('isClosing', false)" class="text-[var(--text-muted)] hover:text-[var(--nexa-danger)]">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="p-4 max-h-96 overflow-y-auto">
                    <p class="text-sm text-[var(--text-secondary)] mb-4">Registe os produtos que sobraram na câmara e os que foram desperdiçados.</p>
                    
                    <!-- Produtos Deixados -->
                    <h4 class="text-md font-medium text-[var(--text-primary)] mb-2">Produtos Deixados (Stock Final)</h4>
                    <table class="w-full mb-6">
                        <thead>
                            <tr class="border-b border-[var(--border-card)]">
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Produto</th>
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Custo Unit.</th>
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Quantidade</th>
                                <th class="text-right text-xs font-medium text-[var(--text-muted)] py-2">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($foundProducts as $index => $product)
                                <tr class="border-b border-[var(--border-card)]">
                                    <td class="py-2 text-sm text-[var(--text-primary)]">{{ $product['product_name'] }}</td>
                                    <td class="py-2 text-sm text-[var(--text-secondary)]">{{ number_format($product['cost_per_unit'], 2) }} Kz</td>
                                    <td class="py-2">
                                        <input type="number" wire:model="leftProducts.{{ $index }}.quantity" step="1" class="w-24 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] px-2 py-1" style="border-radius: var(--radius-input);">
                                    </td>
                                    <td class="py-2 text-right text-sm text-[var(--text-primary)]">
                                        {{ number_format(($leftProducts[$index]['quantity'] ?? 0) * ($product['cost_per_unit'] ?? 0), 2) }} Kz
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <!-- Desperdício -->
                    <h4 class="text-md font-medium text-[var(--text-primary)] mb-2">🗑️ Desperdício</h4>
                    <table class="w-full mb-6">
                        <thead>
                            <tr class="border-b border-[var(--border-card)]">
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Produto</th>
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Quantidade</th>
                                <th class="text-left text-xs font-medium text-[var(--text-muted)] py-2">Motivo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($foundProducts as $index => $product)
                                <tr class="border-b border-[var(--border-card)]">
                                    <td class="py-2 text-sm text-[var(--text-primary)]">{{ $product['product_name'] }}</td>
                                    <td class="py-2">
                                        <input type="number" wire:model="wasteProducts.{{ $index }}.quantity" step="1" class="w-24 bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] px-2 py-1" style="border-radius: var(--radius-input);">
                                    </td>
                                    <td class="py-2">
                                        <input type="text" wire:model="wasteProducts.{{ $index }}.reason" placeholder="Motivo..." class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)] px-2 py-1" style="border-radius: var(--radius-input);">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <!-- Observações -->
                    <div>
                        <label class="block text-sm font-medium text-[var(--text-primary)] mb-1">Observações Gerais</label>
                        <textarea wire:model="notes" rows="2" class="w-full bg-[var(--bg-input)] border border-[var(--border-input)] text-[var(--text-primary)]" style="border-radius: var(--radius-input);" placeholder="Registe qualquer anomalia ou observação sobre o turno..."></textarea>
                    </div>
                </div>
                <div class="p-4 border-t border-[var(--border-card)] flex justify-end gap-3">
                    <button wire:click="$set('isClosing', false)" class="px-4 py-2 text-sm text-[var(--text-secondary)]">Cancelar</button>
                    <button wire:click="closeShift" class="bg-[var(--nexa-primary)] text-white px-4 py-2 text-sm" style="border-radius: var(--radius-button);">
                        <i class="fas fa-check-circle mr-2"></i>Fechar Turno
                    </button>
                </div>
            </div>
        </div>
    @endif
    
    <!-- Resumo do Turno Fechado -->
    @if($currentShift && $currentShift->status === 'closed')
        <div class="bg-[var(--bg-card)] border border-[var(--border-card)] p-6" style="border-radius: var(--radius-card);">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-[var(--text-primary)]">Resumo do Turno</h2>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--nexa-success)]/10 text-[var(--nexa-success)] text-sm">
                    <i class="fas fa-check-circle"></i> Fechado
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center">
                    <p class="text-xs text-[var(--text-muted)]">Encontrados</p>
                    <p class="text-lg font-bold text-[var(--text-primary)]">{{ number_format($summary['found'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center">
                    <p class="text-xs text-[var(--text-muted)]">Produzidos</p>
                    <p class="text-lg font-bold text-[var(--text-primary)]">{{ number_format($summary['produced'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center">
                    <p class="text-xs text-[var(--text-muted)]">Servidos</p>
                    <p class="text-lg font-bold text-[var(--text-primary)]">{{ number_format($summary['served'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center">
                    <p class="text-xs text-[var(--text-muted)]">Deixados</p>
                    <p class="text-lg font-bold text-[var(--text-primary)]">{{ number_format($summary['left'], 2) }} Kz</p>
                </div>
                <div class="p-3 bg-[var(--bg-input)] rounded-xl text-center">
                    <p class="text-xs text-[var(--text-muted)]">Desperdício</p>
                    <p class="text-lg font-bold text-[var(--nexa-danger)]">{{ number_format($summary['waste'], 2) }} Kz</p>
                </div>
            </div>
            
            <div class="border-t border-[var(--border-card)] pt-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-[var(--text-muted)]">Consumo Calculado</p>
                        <p class="text-xl font-bold text-[var(--text-primary)]">{{ number_format($summary['consumption'], 2) }} Kz</p>
                    </div>
                    @if($summary['is_balanced'])
                        <div class="flex items-center gap-2 text-[var(--nexa-success)]">
                            <i class="fas fa-check-circle"></i>
                            <span class="text-sm">Balancedo</span>
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-[var(--nexa-danger)]">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span class="text-sm">Divergência: {{ number_format($summary['divergence'], 2) }} Kz</span>
                        </div>
                    @endif
                </div>
            </div>
            
            @if($currentShift->notes)
                <div class="mt-4 p-3 bg-[var(--bg-input)] rounded-xl">
                    <p class="text-xs text-[var(--text-muted)]">Observações</p>
                    <p class="text-sm text-[var(--text-secondary)]">{{ $currentShift->notes }}</p>
                </div>
            @endif
        </div>
    @endif
</div>
