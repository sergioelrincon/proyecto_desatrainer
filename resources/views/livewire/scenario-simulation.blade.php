<div>
    <!-- Header con información del escenario -->
    <div class="card mb-4">
        <div class="card-header bg-gray text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0 card-title">
                    <i class="fas fa-play-circle"></i> 
                    {{ $scenario->title }}
                </h3>
                <div class="card-tools d-flex align-items-center gap-2">
                    <a href="{{ route('scenarios.play-list', ['category_id' => $scenario->category_id]) }}">
                        <x-button><i class="fas fa-arrow-left"></i> Volver</x-button>
                    </a>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus text-white"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Categoría:</strong> {{ $scenario->category->name }}</p>
                    <p><strong>DESA Trainer:</strong> {{ $scenario->desaTrainer->name }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Total instrucciones:</strong> {{ $scenario->instructions->count() }}</p>
                    <p>{!! $scenario->description !!}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Panel izquierdo: DESA Trainer -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body p-0">
                    <div class="position-relative d-flex justify-content-center" wire:ignore>
                        <div id="desaContainer" class="w-60 position-relative">
                            <img 
                            src="{{ Storage::url($scenario->desaTrainer->image) }}" 
                            class="w-100"
                            alt="{{ $scenario->desaTrainer->name }}"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Panel derecho: Controles e instrucción actual -->
        <div class="col-md-4">
            <!-- Show error -->
            @if($errorState)
            <div class="alert alert-danger">
                {{ $errorState }}
            </div>
            @endif
            
            @if($this->hasTransitions())
            <div class="card mb-3">
                <div class="card-body">
                    @if(!$isPlaying)
                    <button 
                    wire:click="startSimulation"
                    class="btn btn-success btn-md mb-3 w-100"
                    >
                    <i class="fas fa-play"></i> Iniciar Simulación
                </button>
                @else
                <button 
                wire:click="stopSimulation"
                class="btn btn-danger btn-md mb-3 w-100"
                >
                <i class="fas fa-stop"></i> Detener Simulación
            </button>
            @endif
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        Este escenario no tiene transiciones configuradas. Por favor, configure las transiciones antes de iniciar la simulación.
    </div>
    @endif
    
    
    @if($isPlaying && $currentInstructionId)
    <div class="card">
        <div class="card-header bg-gray text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Instrucción Actual</h5>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus text-white"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="current-instruction">
                <div class="instruction-title mb-3">
                    <h4 class="mb-0">{{ $scenario->instructions->find($currentInstructionId)->title }}</h4>
                    @if($audioPlaying)
                    <div class="audio-indicator mt-2">
                        <i class="fas fa-volume-up"></i>
                        <div class="audio-wave">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="instruction-content">
                    {!! $scenario->instructions->find($currentInstructionId)->content !!}
                </div>
            </div>
        </div>
    </div>
    @endif
</div>


<!-- Audio player oculto -->
<audio id="instructionAudio" controls style="display: none;">
    <source src="" type="audio/mpeg">
        Tu navegador no soporta el elemento de audio.
    </audio>
</div>


@push('js')
<script>
    // Inicializar el canvas y los botones del DESA
    document.addEventListener('livewire:initialized', () => {
        // Obtener datos del DESA y sus botones
        const desaTrainer = @json($scenario->desaTrainer);
        const buttons = @json($scenario->desaTrainer->buttons);
        
        // Variable global para los botones
        globalButtons = buttons;
        
        // Inicializar todos los componentes
        initializeDesaButtons(buttons);
        setupResizeHandler();
        setupDesaButtons();
        setupTransitionTimers();
        setupAudioHandling();
    });
    
    // Función para inicializar los botones del DESA
    function initializeDesaButtons(buttons) {
        const container = document.getElementById('desaContainer');
        const img = container.querySelector('img');
        
        // Asegurarnos que la imagen está cargada
        if (img.complete) {
            createButtons();
        } else {
            img.onload = createButtons;
        }
        
        function createButtons() {
            container.querySelectorAll('.desa-button').forEach(el => el.remove());
            
            buttons.forEach(button => {
                console.log('Creando botón:', button.id);
                
                const buttonElement = createButtonElement(button, img);
                container.appendChild(buttonElement);
                
                // Cambiar el event listener al polígono
                const polygon = buttonElement.querySelector('polygon');
                polygon.addEventListener('click', (event) => {
                    const buttonId = parseInt(buttonElement.getAttribute('data-button-id'));
                    console.log('Click en botón:', buttonId, 'Activo:', polygon.classList.contains('active'));
                    
                    if (polygon.classList.contains('active')) {
                        console.log('Enviando evento buttonPressed para botón:', buttonId);
                        Livewire.dispatch('buttonPressed', { 
                            id: buttonId
                        });
                    }
                });
            });
        }
        
    }
    
    // Función para crear un botón individual
    function createButtonElement(buttonData, img) {
        const button = document.createElement('div');
        button.id = `desa-button-${buttonData.id}`;
        button.className = 'desa-button';
        button.setAttribute('data-button-id', buttonData.id);
        
        // Crear SVG
        const svgNS = "http://www.w3.org/2000/svg";
        const svg = document.createElementNS(svgNS, "svg");
        
        // Usar las dimensiones naturales de la imagen
        const imgNaturalWidth = img.naturalWidth;
        const imgNaturalHeight = img.naturalHeight;
        
        svg.setAttribute("width", "100%");
        svg.setAttribute("height", "100%");
        svg.setAttribute("viewBox", `0 0 ${imgNaturalWidth} ${imgNaturalHeight}`);
        svg.style.position = "absolute";
        
        // Crear el polígono con las coordenadas originales
        const polygon = document.createElementNS(svgNS, "polygon");
        const points = buttonData.area.map(p => `${p.x},${p.y}`).join(' ');
        polygon.setAttribute("points", points);
        polygon.setAttribute("fill", `${buttonData.color}40`);
        polygon.setAttribute("stroke", buttonData.color);
        polygon.setAttribute("stroke-width", "2");
        
        svg.appendChild(polygon);
        button.appendChild(svg);
        
        return button;
    }
    
    // Maneja el redimensionamiento de la ventana
    function setupResizeHandler() {
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                const container = document.getElementById('desaContainer');
                const img = container.querySelector('img');
                const buttons = container.querySelectorAll('.desa-button');
                
                buttons.forEach(button => {
                    const buttonId = button.getAttribute('data-button-id');
                    const buttonData = globalButtons.find(b => b.id === parseInt(buttonId));
                    if (buttonData) {
                        const newButton = createButtonElement(buttonData, img);
                        button.replaceWith(newButton);
                    }
                });
            }, 100);
        });
    }
    
    
    let audioPlayer = null;
    let progressBarElement = null;
    
    function stopCurrentAudio() {
        if (audioPlayer) {
            audioPlayer.pause();
            audioPlayer.removeAttribute('src');
            audioPlayer.load();
            audioPlayer = null;
        }
        removeProgressBar();
    }
    
    function removeProgressBar() {
        if (progressBarElement) {
            progressBarElement.remove();
            progressBarElement = null;
        }
    }
    
    function setupAudioHandling() {
        function updateProgressBar() {
            if (!audioPlayer || !progressBarElement) return;
            
            const bar = progressBarElement.querySelector('.progress-bar');
            if (bar && !isNaN(audioPlayer.duration) && isFinite(audioPlayer.duration)) {
                const progress = (audioPlayer.currentTime / audioPlayer.duration) * 100;
                bar.style.width = `${progress}%`;
            }
        }
        
        function createProgressBar() {
            if (!audioPlayer) return;
            
            removeProgressBar(); // Eliminar barra anterior si existe
            
            progressBarElement = document.createElement('div');
            progressBarElement.className = 'audio-progress mt-2';
            progressBarElement.innerHTML = `
            <div class="progress" style="height: 10px;">
                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
            </div>`;
            
            const instructionCard = document.querySelector('.current-instruction');
            if (instructionCard) {
                instructionCard.appendChild(progressBarElement);
            }
            
            // Configurar el evento timeupdate
            audioPlayer.addEventListener('timeupdate', updateProgressBar);
        }
        
        Livewire.on('initAudioPlayback', (url) => {
            console.log('Iniciando reproducción:', url);
            
            stopCurrentAudio();
            
            audioPlayer = new Audio();
            
            audioPlayer.addEventListener('canplaythrough', () => {
                try {
                    const playPromise = audioPlayer.play();
                    if (playPromise !== undefined) {
                        playPromise
                        .then(() => {
                            console.log('Reproducción iniciada exitosamente');
                            createProgressBar();
                        })
                        .catch(error => {
                            console.error('Error iniciando reproducción:', error);
                            stopCurrentAudio();
                            Livewire.dispatch('audioEnded');
                        });
                    }
                } catch (error) {
                    console.error('Error en reproducción:', error);
                    stopCurrentAudio();
                    Livewire.dispatch('audioEnded');
                }
            }, { once: true });
            
            audioPlayer.addEventListener('error', (e) => {
                console.error('Error cargando audio:', e);
                stopCurrentAudio();
                Livewire.dispatch('audioEnded');
            });
            
            audioPlayer.addEventListener('ended', () => {
                console.log('Audio finalizado');
                // Asegurarse de que la barra llegue al 100% antes de eliminarla
                const bar = progressBarElement?.querySelector('.progress-bar');
                if (bar) {
                    bar.style.width = '100%';
                    // Pequeño retraso antes de limpiar todo
                    setTimeout(() => {
                        stopCurrentAudio();
                        Livewire.dispatch('audioEnded');
                    }, 100);
                } else {
                    stopCurrentAudio();
                    Livewire.dispatch('audioEnded');
                }
            });
            
            audioPlayer.src = url;
            audioPlayer.load();
        });
        
        Livewire.on('stopCurrentAudio', () => {
            console.log('Deteniendo audio actual');
            stopCurrentAudio();
        });
    }
    
    // Configuración de los botones del DESA
    function setupDesaButtons() {
        // Eliminar eventos de click anteriores
        document.querySelectorAll('.desa-button').forEach(button => {
            const clone = button.cloneNode(true);
            button.parentNode.replaceChild(clone, button);
        });
        
        document.getElementById('desaContainer').addEventListener('click', (event) => {
            const polygon = event.target.closest('polygon');
            if (polygon) {
                const button = polygon.closest('.desa-button');
                if (button && polygon.classList.contains('active')) {
                    const buttonId = parseInt(button.getAttribute('data-button-id'));
                    console.log('Click en botón activo:', buttonId);
                    
                    // Intentar llamar directamente al método
                    @this.handleButtonPress(buttonId).then(() => {
                        console.log('Método llamado directamente');
                    }).catch(error => {
                        console.error('Error llamando al método:', error);
                    });
                }
            }
        });
        
        Livewire.on('activateButton', (eventData) => {
            let buttonId;
            if (Array.isArray(eventData)) {
                buttonId = eventData[0]?.buttonId;
            } else if (eventData.data) {
                buttonId = eventData.data.buttonId;
            }
            
            console.log('Activando botón:', buttonId);
            const button = document.querySelector(`#desa-button-${buttonId}`);
            if (button) {
                const polygon = button.querySelector('polygon');
                if (polygon) {
                    polygon.classList.add('active');
                    console.log('Botón activado:', buttonId);
                }
            }
        });
        
        Livewire.on('deactivateAllButtons', () => {
            document.querySelectorAll('.desa-button polygon').forEach(polygon => {
                polygon.classList.remove('active');
            });
        });
    }
    
    // Configuración de temporizadores
    function setupTransitionTimers() {
        let timers = new Map();
        
        Livewire.on('startTransitionTimer', (eventData) => {
            console.log('Datos recibidos:', eventData);
            
            // Los datos están dentro de eventData.data
            const data = eventData.data;
            
            if (data && data.transitionId && data.seconds) {
                // Limpiar timer existente si existe
                if (timers.has(data.transitionId)) {
                    clearTimeout(timers.get(data.transitionId));
                }
                
                const seconds = parseInt(data.seconds);
                console.log(`Configurando timer para transición ${data.transitionId} por ${seconds} segundos`);
                
                // Agregar un contador visual
                let timeLeft = seconds;
                const countInterval = setInterval(() => {
                    timeLeft--;
                    console.log(`Tiempo restante para transición ${data.transitionId}: ${timeLeft} segundos`);
                    if (timeLeft <= 0) {
                        clearInterval(countInterval);
                    }
                }, 1000);
                
                const timer = setTimeout(() => {
                    clearInterval(countInterval);
                    console.log('Timer completado, disparando transitionTimeout para:', data.transitionId);
                    Livewire.dispatch('transitionTimeout', { transitionId: data.transitionId });
                }, seconds * 1000);
                
                timers.set(data.transitionId, timer);
            } else {
                console.error('Datos de timer incompletos:', eventData);
            }
        });
        
        Livewire.on('clearTimers', () => {
            console.log('Limpiando todos los timers activos');
            timers.forEach((timer, id) => {
                clearTimeout(timer);
            });
            timers.clear();
        });
    }
    
    Livewire.on('simulationStopped', () => {
        // Limpiar cualquier estado residual en el cliente
        stopCurrentAudio();
        
        // Ocultar la instrucción actual si está visible
        const currentInstruction = document.querySelector('.current-instruction');
        if (currentInstruction) {
            currentInstruction.style.opacity = '0';
            setTimeout(() => {
                currentInstruction.style.opacity = '1';
            }, 100);
        }
        
        // Reiniciar cualquier otro estado visual que sea necesario
        document.querySelectorAll('.desa-button polygon').forEach(polygon => {
            polygon.classList.remove('active');
        });
        
        console.log('Simulación detenida y estado limpiado');
    });
</script>
@endpush

@push('css')
<style>
    .audio-indicator {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #17a2b8;
    }
    
    .audio-wave {
        display: flex;
        align-items: center;
        gap: 3px;
    }
    
    .audio-wave span {
        display: inline-block;
        width: 3px;
        height: 15px;
        background-color: currentColor;
        animation: audio-wave 1.2s infinite ease-in-out;
    }
    
    .audio-wave span:nth-child(2) { animation-delay: 0.2s; }
    .audio-wave span:nth-child(3) { animation-delay: 0.4s; }
    
    @keyframes audio-wave {
        0%, 100% { transform: scaleY(0.5); }
        50% { transform: scaleY(1); }
    }
    
    .instruction-content {
        font-size: 1.1rem;
        line-height: 1.6;
    }
    
    .audio-progress {
        margin-top: 1rem;
    }
    
    .audio-progress .progress {
        background-color: #e9ecef;
        border-radius: 0.25rem;
    }
    
    .audio-progress .progress-bar {
        background-color: #007bff;
        transition: width 0.1s ease;
    }
    .w-60 {
        width: 60% !important;
    }
    #desaContainer {
        position: relative;
        display: block;
        width: 100%;
    }
    
    #desaContainer img {
        display: block;
        max-width: 100%;
        height: auto;
    }
    
    .desa-button {
        position: absolute;
        pointer-events: none;
        inset: 0;
    }
    
    .desa-button polygon {
        pointer-events: all;
        cursor: pointer;
        transition: opacity 0.3s;
    }
    
    .desa-button polygon.active {
        animation: blink 2s infinite;
    }
    .desa-button:hover polygon {
        opacity: 0.8;
    }
    
    .desa-button.active polygon {
        animation: pulse 1s infinite;
    }
    
    .desa-button.blinking polygon {
        animation: blink 2s infinite;
    }
    
    /* El botón solo parpadeará cuando esté activo */
    .desa-button polygon.active {
        animation: blink 2s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 0.25; }
        50% { opacity: 0.6; }
        100% { opacity: 0.25; }
    }
    
    @keyframes blink {
        0% { opacity: 0.25; }
        50% { opacity: 0.7; }
        100% { opacity: 0.25; }
    }
    
    .desa-button {
        cursor: pointer;
        transition: opacity 0.3s;
    }
    
    .desa-button:hover {
        opacity: 0.8;
    }
    
    .desa-button.active {
        animation: pulse 1s infinite;
    }
    
    .desa-button.blinking {
        animation: blink 2s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.6; }
        100% { opacity: 1; }
    }
    
    @keyframes blink {
        0% { opacity: 1; }
        50% { opacity: 0.3; }
        100% { opacity: 1; }
    }
    
    .button-area {
        width: 100%;
        height: 100%;
    }
</style>
@endpush