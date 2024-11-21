@extends('adminlte::page')

@section('title', 'Crear Transición')

@section('content_header')
    <h1 class="m-0 text-dark">Crear Transición</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form action="{{ route('transitions.store') }}" method="POST">
                    @csrf

                    <div class="card-header">
                        <h3 class="card-title">Información de la Transición</h3>
                    </div>

                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="from_instruction_id">Instrucción Origen</label>
                                    <select name="from_instruction_id"
                                        class="form-control select2 @error('from_instruction_id') is-invalid @enderror" required>
                                        <option value="">Seleccione una instrucción de origen</option>
                                        @foreach ($instructions as $id => $name)
                                            <option value="{{ $id }}"
                                                {{ old('from_instruction_id', $selectedInstruction) == $id ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('from_instruction_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="to_instruction_id">Instrucción Destino</label>
                                    <select name="to_instruction_id"
                                        class="form-control select2 @error('to_instruction_id') is-invalid @enderror"
                                        required>
                                        <option value="">Seleccione una instrucción de destino</option>
                                        @foreach ($instructions as $id => $name)
                                            <option value="{{ $id }}"
                                                {{ old('to_instruction_id') == $id ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('to_instruction_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="trigger">Tipo de Disparador</label>
                                    <select name="trigger" id="trigger"
                                        class="form-control select2 @error('trigger') is-invalid @enderror" required>
                                        <option value="">Seleccione un tipo de disparador</option>
                                        @foreach ($triggerTypes as $value => $label)
                                            <option value="{{ $value }}"
                                                {{ old('trigger') == $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('trigger')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Campos específicos según el tipo de trigger -->
                                <div id="timeConfig" class="trigger-config" style="display: none;">
                                    <div class="form-group">
                                        <label for="time_seconds">Tiempo en segundos</label>
                                        <input type="number"
                                            class="form-control @error('time_seconds') is-invalid @enderror"
                                            name="time_seconds" value="{{ old('time_seconds') }}" min="1"
                                            placeholder="Introduce el tiempo en segundos">
                                        @error('time_seconds')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- <div id="buttonConfig" class="trigger-config" style="display: none;">
                                    <div class="form-group">
                                        <label for="desa_button_id">Botón del DESA</label>
                                        <select name="desa_button_id"
                                            class="form-control @error('desa_button_id') is-invalid @enderror">
                                            <option value="">Seleccione un botón</option>
                                            @foreach ($desaButtons as $id => $label)
                                                <option value="{{ $id }}"
                                                    {{ old('desa_button_id') == $id ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('desa_button_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div> --}}

                                <div id="loopConfig" class="trigger-config" style="display: none;">
                                    <div class="form-group">
                                        <label for="loop_count">Número de repeticiones</label>
                                        <input type="number" class="form-control @error('loop_count') is-invalid @enderror"
                                            name="loop_count" value="{{ old('loop_count') }}" min="1"
                                            placeholder="Introduce el número de repeticiones">
                                        @error('loop_count')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- <div class="form-group">
                                <label for="condition">Condición adicional (opcional)</label>
                                <textarea class="form-control @error('condition') is-invalid @enderror" 
                                          id="condition" 
                                          name="condition" 
                                          rows="5">{{ old('condition') }}</textarea>
                                @error('condition')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror 
                                <small class="text-muted">Puede especificar una condición adicional si es necesario.</small>
                            </div> --}}
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                        <a href="{{ route('transitions.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>

    </style>
@stop

@section('js')

    <script>
        $(document).ready(function() {
            // Función para mostrar/ocultar campos según el tipo de trigger
            function showTriggerConfig(triggerType) {
                // Ocultar todos los campos de configuración
                $('.trigger-config').hide();

                // Mostrar el campo correspondiente según el tipo
                switch (triggerType) {
                    case 'time':
                        $('#timeConfig').show();
                        break;
                    case 'user_choice':
                        $('#buttonConfig').show();
                        break;
                    case 'loop':
                        $('#loopConfig').show();
                        break;
                }
            }

            // Evento change del selector de trigger
            $('#trigger').change(function() {
                showTriggerConfig($(this).val());
            });

            // Mostrar la configuración correcta si hay un valor seleccionado
            if ($('#trigger').val()) {
                showTriggerConfig($('#trigger').val());
            }
        });
    </script>
@stop
