<div>
    <x-adminlte-card title="Transiciones entre Instrucciones" theme="olive" icon=""
    header-class="text-uppercase rounded-bottom border-info" collapsible removable>
    
    <div class="mb-3">
        <button wire:click="createTransition" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Transición
        </button>
    </div>
    
    <div class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" placeholder="Buscar por título de instrucción..." 
                   wire:model.live="search">
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th wire:click="sortBy('id')" style="cursor: pointer;">
                        ID
                        @if ($sortField === 'id')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>                    
                    <th wire:click="sortBy('fromInstruction.title')" style="cursor: pointer;">
                        Desde
                        @if ($sortField === 'fromInstruction.title')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('toInstruction.title')" style="cursor: pointer;">
                        Hasta
                        @if ($sortField === 'toInstruction.title')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th wire:click="sortBy('trigger')" style="cursor: pointer;">
                        Tipo
                        @if ($sortField === 'trigger')
                            <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                        @endif
                    </th>
                    <th>Configuración</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transitions as $transition)
                <tr>
                    <td>{{ $transition->id }}</td>
                    <td>{{ $transition->fromInstruction->title }}</td>
                    <td>{{ $transition->toInstruction->title }}</td>
                    <td><span class="badge badge-{{ $transition->trigger === 'time' ? 'info' : ($transition->trigger === 'user_choice' ? 'success' : 'warning') }}">
                        {{ $transition->trigger_name }}
                    </span></td>
                    <td>
                        @switch($transition->trigger)
                        @case('time')
                        {{ $transition->getTriggerConfigAttribute()['formatted'] }}
                        @break
                        @case('user_choice')
                        Botón: {{ $transition->getTriggerConfigAttribute()['formatted'] }}
                        @break
                        @case('loop')
                        {{ $transition->getTriggerConfigAttribute()['formatted'] }}
                        @break
                        @endswitch
                    </td>
                    <td>
                        <button wire:click="editTransition({{ $transition->id }})" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="deleteTransition({{ $transition->id }})" 
                            class="btn btn-sm btn-danger"
                            >
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No hay transiciones definidas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-adminlte-card>



<!-- Modal para crear/editar transición -->
@if($showModal)
<div id="{{ $modalId }}" class="modal show d-block" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    {{ $editingTransition ? 'Editar Transición' : 'Nueva Transición' }}
                </h5>
                <button type="button" class="close" wire:click="$set('showModal', false)">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Desde Instrucción</label>
                    <select wire:model="fromInstructionId" class="form-control">
                        <option value="">Seleccione una instrucción</option>
                        @foreach($availableInstructions as $instruction)
                        <option value="{{ $instruction->id }}">{{ $instruction->title }}</option>
                        @endforeach
                    </select>
                    @error('fromInstructionId') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <label>Hasta Instrucción</label>
                    <select wire:model="toInstructionId" class="form-control">
                        <option value="">Seleccione una instrucción</option>
                        @foreach($availableInstructions as $instruction)
                        <option value="{{ $instruction->id }}">{{ $instruction->title }}</option>
                        @endforeach
                    </select>
                    @error('toInstructionId') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <label>Tipo de Transición</label>
                    <select wire:model.live="trigger" class="form-control">
                        <option value="">Seleccione un tipo</option>
                        @foreach(App\Models\Transition::TRIGGER_TYPES as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('trigger') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                
                @if($trigger === 'time')
                <div class="form-group">
                    <label>Tiempo (segundos)</label>
                    <input type="number" wire:model="timeSeconds" class="form-control">
                    @error('timeSeconds') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                @endif
                
                @if($trigger === 'user_choice')
                <div class="form-group">
                    <label>Botón DESA</label>
                    <select wire:model="desaButtonId" class="form-control">
                        <option value="">Seleccione un botón</option>
                        @foreach($availableDesaButtons as $button)
                            <option value="{{ $button->id }}">
                                {{ $button->label }} 
                            </option>
                        @endforeach
                    </select>
                    @error('desaButtonId') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                @endif
                
                @if($trigger === 'loop')
                <div class="form-group">
                    <label>Número de repeticiones</label>
                    <input type="number" wire:model="loopCount" class="form-control">
                    @error('loopCount') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)">
                    Cancelar
                </button>
                <button type="button" class="btn btn-primary" wire:click="save">
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show"></div>
@endif
</div>

@push('js')
<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('transition:confirm', (data) => {
            Swal.fire({
                title: data[0].title,
                text: data[0].text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.confirmedDelete(data[0].id);
                }
            });
        });
        
        Livewire.on('swal:success', (data) => {
            Swal.fire({
                title: data[0].title,
                text: data[0].text,
                icon: 'success',
            });
        });

    });
</script>
@endpush
