<div>
    <!-- Información general del DESA Trainer -->
    <div class="card mb-4 mt-4">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">
                <i class="fas fa-info-circle"></i> Información del DESA Trainer
            </h3>
            <a href="{{ route('desa-trainers.index') }}" class="btn btn-sm">
                <i class="fas fa-arrow-left"></i> Volver al listado
            </a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Nombre:</dt>
                        <dd class="col-sm-9">{{ $desaTrainer->name }}</dd>
                        
                        <dt class="col-sm-3">Modelo:</dt>
                        <dd class="col-sm-9">{{ $desaTrainer->model }}</dd>
                        
                        <dt class="col-sm-3">Descripción:</dt>
                        <dd class="col-sm-9">
                            {!! $desaTrainer->description ?: 'Sin descripción' !!}
                        </dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Creado:</dt>
                        <dd class="col-sm-9">{{ $desaTrainer->created_at->format('d/m/Y H:i') }}</dd>
                        
                        <dt class="col-sm-3">Actualizado:</dt>
                        <dd class="col-sm-9">{{ $desaTrainer->updated_at->format('d/m/Y H:i') }}</dd>
                        
                        <dt class="col-sm-3">Total botones:</dt>
                        <dd class="col-sm-9">
                            <span class="badge bg-primary">
                                {{ $desaTrainer->buttons->count() }} botones configurados
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            
            @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Áreas Interactivas</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info" wire:loading.remove>
                        <i class="fas fa-info-circle"></i> 
                        Click en "Nuevo Botón" y después dibuja el área haciendo clicks en la imagen.
                        Doble click para terminar el área.
                    </div>
                    <div wire:loading>
                        <div class="alert alert-warning">
                            <i class="fas fa-spinner fa-spin"></i> Procesando...
                        </div>
                    </div>
                    <div class="image-container position-relative" wire:ignore>
                        <img id="desaImage" 
                        src="{{ Storage::url($desaTrainer->image) }}"
                        class="img-fluid"
                        alt="{{ $desaTrainer->name }}">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Botones</h3>
                        <button type="button" 
                        class="btn btn-primary btn-sm"
                        wire:click="startNewButton">
                        <i class="fas fa-plus"></i> Nuevo Botón
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($showButtonForm)
                <div class="mb-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title">
                                {{ $editingButton ? 'Editar Botón' : 'Nuevo Botón' }}
                            </h5>
                            <form wire:submit.prevent="saveButton">
                                <div class="form-group mt-3">
                                    <br>
                                    <label for="buttonLabel">Etiqueta</label>
                                    <input type="text" 
                                    class="form-control @error('buttonLabel') is-invalid @enderror" 
                                    id="buttonLabel" 
                                    wire:model.live="buttonLabel" 
                                    placeholder="Introduce un nombre para el botón">
                                    @error('buttonLabel')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Color del botón -->
                                <div class="form-group mt-3">
                                    <label for="buttonColor">Color del área</label>
                                    <div class="input-group">
                                        <input type="color" 
                                        class="form-control form-control-color @error('buttonColor') is-invalid @enderror" 
                                        id="buttonColor" 
                                        wire:model.live="buttonColor"
                                        title="Elige el color del área">
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="fas fa-paint-brush"></i>
                                            </span>
                                        </div>
                                    </div>
                                    @error('buttonColor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    
                                    <!-- Colores predefinidos -->
                                    <div class="mt-2">
                                        @foreach(\App\Models\DesaButton::AVAILABLE_COLORS as $colorCode => $colorName)
                                        <button type="button" 
                                        class="btn btn-sm rounded-circle m-1"
                                        style="width: 25px; height: 25px; background-color: {{ $colorCode }}"
                                        wire:click="$set('buttonColor', '{{ $colorCode }}')"
                                        title="{{ $colorName }}">
                                    </button>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Opción de parpadeo -->
                            <div class="form-group mt-3">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" 
                                    class="custom-control-input" 
                                    id="isBlinking"
                                    wire:model.live="isBlinking">
                                    <label class="custom-control-label" for="isBlinking">
                                        Área parpadeante
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Si está activado, el área parpadeará para llamar la atención
                                </small>
                            </div>
                            
                            <!-- Estado del área -->
                            <div class="form-group mt-3">
                                <div class="d-flex align-items-center">
                                    <span class="mr-2">Estado del área:</span>
                                    @if(empty($buttonArea))
                                    <span class="badge bg-warning">Pendiente de dibujar</span>
                                    @else
                                    <span class="badge bg-success">Área definida</span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button type="submit" 
                                class="btn btn-primary"
                                @if(empty($buttonArea)) disabled @endif>
                                <i class="fas fa-save"></i> 
                                {{ $editingButton ? 'Actualizar' : 'Guardar' }}
                            </button>
                            <button type="button" 
                            class="btn btn-secondary"
                            wire:click="cancelButton">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Lista de botones -->
    <div class="mt-3">
        <h5>Botones existentes</h5><br>
        @forelse($desaTrainer->buttons as $button)
        <div class="button-item card mb-2">
            <div class="card-body p-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="color-preview mr-2" 
                        style="width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ddd; background-color: {{ $button->color }}">
                    </div>
                    <span class="button-label">
                        {{ $button->label }}
                        @if($button->is_blinking)
                        <i class="fas fa-lightbulb text-warning ml-1" title="Área parpadeante"></i>
                        @endif
                    </span>
                </div>
                <div class="btn-group">
                    <button type="button" 
                    class="btn btn-sm btn-warning"
                    wire:click="editButton({{ $button->id }})"
                    data-toggle="tooltip"
                    title="Editar botón">
                    <i class="fas fa-edit"></i>
                </button>
                <button type="button" 
                class="btn btn-sm btn-danger"
                wire:click="deleteButton({{ $button->id }})"
                data-toggle="tooltip"
                title="Eliminar botón">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</div>
</div>
@empty
<div class="text-center text-muted py-3">
    <i class="fas fa-info-circle"></i>
    <p class="mb-0">No hay botones definidos</p>
</div>
@endforelse
</div>
</div>
</div>
</div>
</div>

@push('css')
<style>
    .image-container {
        position: relative;
        width: fit-content;
        margin: 0 auto;
    }
    .canvas-container {
        position: absolute !important;
        top: 0;
        left: 0;
        z-index: 100;
    }
    #desaImage {
        max-width: 100%;
        height: auto;
        display: block;
    }
    .color-preview {
        box-shadow: 0 0 3px rgba(0,0,0,0.2);
        transition: transform 0.2s;
    }
    .color-preview:hover {
        transform: scale(1.2);
    }
    .badge {
        font-size: 0.9em;
        padding: 0.5em 0.75em;
    }
    .form-control-color {
        width: 60px !important;
        padding: 0.375rem;
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }
    .custom-control-input:checked ~ .custom-control-label::before {
        border-color: #007bff;
        background-color: #007bff;
    }
</style>
@endpush

@push('js')
{{-- Instalado por npm --}}
{{--<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script> --}}
<script>
    let canvas;
    let isDrawing = false;
    let points = [];
    let activeShape;
    let blinkingIntervals = new Map(); // Para mantener registro de los intervalos de parpadeo
    
    // Función helper para convertir hex a rgba
    function hexToRgba(hex, alpha = 1) {
        const r = parseInt(hex.slice(1, 3), 16);
        const g = parseInt(hex.slice(3, 5), 16);
        const b = parseInt(hex.slice(5, 7), 16);
        return `rgba(${r}, ${g}, ${b}, ${alpha})`;
    }
    
    // Esperar a que la imagen se cargue completamente
    window.addEventListener('load', function() {
        const img = document.getElementById('desaImage');
        if (img.complete) {
            initCanvas();
        } else {
            img.onload = initCanvas;
        }
    });
    
    function initCanvas() {
        const img = document.getElementById('desaImage');
        const container = img.parentElement;
        
        const canvasEl = document.createElement('canvas');
        canvasEl.id = 'drawingCanvas';
        container.appendChild(canvasEl);
        
        canvas = new fabric.Canvas('drawingCanvas', {
            width: img.naturalWidth,
            height: img.naturalHeight
        });
        
        const scale = img.clientWidth / img.naturalWidth;
        canvas.setZoom(scale);
        canvas.setDimensions({
            width: img.clientWidth,
            height: img.clientHeight
        });
        
        setupCanvasEvents();
        loadExistingButtons();
        
        canvas.setBackgroundImage(img.src, canvas.renderAll.bind(canvas));
    }
    
    function setupCanvasEvents() {
        // Variable para controlar el doble clic
        let lastClickTime = 0;
        const doubleClickDelay = 300; // milisegundos entre clics
        
        canvas.on('mouse:down', function(options) {
            if (!isDrawing) return;
            
            const currentTime = new Date().getTime();
            const timeDiff = currentTime - lastClickTime;
            
            if (timeDiff < doubleClickDelay) {
                // Es un doble clic
                if (points.length >= 3) {
                    completeDrawing();
                }
            } else {
                // Es un clic normal
                const pointer = canvas.getPointer(options.e);
                points.push({ x: pointer.x, y: pointer.y });
                
                // Dibujar punto
                const circle = new fabric.Circle({
                    radius: 3,
                    fill: @this.buttonColor,
                    left: pointer.x,
                    top: pointer.y,
                    selectable: false,
                    originX: 'center',
                    originY: 'center'
                });
                
                canvas.add(circle);
                
                if (points.length > 1) {
                    drawPolygon();
                }
            }
            
            lastClickTime = currentTime;
        });
        
        canvas.on('mouse:move', function(options) {
            if (!isDrawing || points.length === 0) return;
            
            if (activeShape) {
                canvas.remove(activeShape);
            }
            
            const pointer = canvas.getPointer(options.e);
            const tempPoints = [...points, { x: pointer.x, y: pointer.y }];
            
            activeShape = new fabric.Polygon(tempPoints, {
                fill: hexToRgba(@this.buttonColor, 0.2),
                stroke: @this.buttonColor,
                strokeWidth: 2,
                selectable: false
            });
            
            canvas.add(activeShape);
            canvas.renderAll();
        });
    }
    
    function completeDrawing() {
        if (!isDrawing || points.length < 3) return;
        
        isDrawing = false;
        
        if (activeShape) {
            canvas.remove(activeShape);
        }
        
        // Limpiar los puntos temporales (círculos)
        canvas.getObjects('circle').forEach(obj => canvas.remove(obj));
        
        const finalPolygon = new fabric.Polygon(points, {
            fill: hexToRgba(@this.buttonColor, 0.2),
            stroke: @this.buttonColor,
            strokeWidth: 2,
            selectable: false
        });
        
        canvas.add(finalPolygon);
        canvas.renderAll();
        
        // Enviar puntos al componente Livewire
        @this.dispatch('areaSelected', { points: points });
        
        // Resetear los puntos
        points = [];
        activeShape = null;
    }
    
    function drawPolygon() {
        if (activeShape) {
            canvas.remove(activeShape);
        }
        
        activeShape = new fabric.Polygon(points, {
            fill: hexToRgba(@this.buttonColor, 0.2),
            stroke: @this.buttonColor,
            strokeWidth: 2,
            selectable: false
        });
        
        canvas.add(activeShape);
        canvas.renderAll();
    }
    
    function startBlinking(polygon, polygonId) {
        // Detener el parpadeo anterior si existe
        if (blinkingIntervals.has(polygonId)) {
            clearInterval(blinkingIntervals.get(polygonId));
        }
        
        const originalFill = polygon.fill;
        const originalStroke = polygon.stroke;
        let isHighlighted = false;
        
        const interval = setInterval(() => {
            isHighlighted = !isHighlighted;
            const opacity = isHighlighted ? 0.6 : 0.2;
            polygon.set({
                fill: hexToRgba(originalStroke, opacity)
            });
            canvas.renderAll();
        }, 1000);
        
        blinkingIntervals.set(polygonId, interval);
    }
    
    function loadExistingButtons() {
        const buttons = @json($desaTrainer->buttons);
        clearCanvas();
        
        buttons.forEach(button => {
            const polygon = new fabric.Polygon(button.area, {
                id: button.id,
                fill: hexToRgba(button.color, 0.2),
                stroke: button.color,
                strokeWidth: 2,
                selectable: false,
            });
            canvas.add(polygon);
            
            if (button.is_blinking) {
                startBlinking(polygon, button.id);
            }
        });
        canvas.renderAll();
    }
    
    function clearCanvas(excludeIds = []) {
        // Limpiar todos los intervalos de parpadeo
        blinkingIntervals.forEach((interval) => clearInterval(interval));
        blinkingIntervals.clear();
        
        const objectsToRemove = canvas.getObjects().filter(obj => {
            return !(obj.id && excludeIds.includes(obj.id));
        });
        
        objectsToRemove.forEach(obj => canvas.remove(obj));
        canvas.renderAll();
    }
    
    // Eventos de Livewire
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('startDrawing', () => {
            clearCanvas();
            isDrawing = true;
            points = [];
        });
        
        Livewire.on('resetCanvas', () => {
            const existingButtons = canvas.getObjects().filter(obj => obj.id);
            canvas.clear();
            
            existingButtons.forEach(button => {
                canvas.add(button);
            });
            
            isDrawing = false;
            points = [];
            canvas.renderAll();
        });
        
        Livewire.on('buttonSaved', (data) => {
            clearCanvas();
            data[0].buttons.forEach(button => {
                const polygon = new fabric.Polygon(button.area, {
                    id: button.id,
                    fill: hexToRgba(button.color, 0.2),
                    stroke: button.color,
                    strokeWidth: 2,
                    selectable: false,
                });
                canvas.add(polygon);
                
                if (button.is_blinking) {
                    startBlinking(polygon, button.id);
                }
            });
            canvas.renderAll();
        });
        
        Livewire.on('buttonDeleted', (data) => {
            clearCanvas();
            data[0].buttons.forEach(button => {
                const polygon = new fabric.Polygon(button.area, {
                    id: button.id,
                    fill: hexToRgba(button.color, 0.2),
                    stroke: button.color,
                    strokeWidth: 2,
                    selectable: false,
                });
                canvas.add(polygon);
                
                if (button.is_blinking) {
                    startBlinking(polygon, button.id);
                }
            });
            canvas.renderAll();
        });

        Livewire.on('loadArea', (data) => {
            const existingPolygons = canvas.getObjects().filter(obj => obj.id !== data.buttonId);
            canvas.clear();
            
            existingPolygons.forEach(polygon => {
                canvas.add(polygon);
            });
            
            isDrawing = true;
            points = data.area.map(p => ({ x: p.x, y: p.y }));
            
            const btnRedibujar = document.createElement('button');
            btnRedibujar.className = 'btn btn-warning btn-sm mb-3';
            btnRedibujar.innerHTML = '<i class="fas fa-pencil-alt"></i> Redibujar área';
            btnRedibujar.onclick = function() {
                const otherPolygons = canvas.getObjects().filter(obj => obj.id && obj.id !== data.buttonId);
                canvas.clear();
                otherPolygons.forEach(polygon => canvas.add(polygon));
                
                isDrawing = true;
                points = [];
                this.remove();
            };
            
            document.querySelector('.image-container').insertBefore(btnRedibujar, canvas.wrapperEl);
            
            const editingPolygon = new fabric.Polygon(data.area, {
                id: data.buttonId,
                fill: hexToRgba(data.color, 0.2),
                stroke: data.color,
                strokeWidth: 2,
                selectable: false
            });
            
            canvas.add(editingPolygon);
            
            if (data.isBlinking) {
                startBlinking(editingPolygon, data.buttonId);
            }
            
            canvas.renderAll();
        });
    });
    
    // Inicializar tooltips
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush
</div>