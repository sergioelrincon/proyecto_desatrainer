<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Scenario;
use App\Models\Instruction;
use App\Models\Transition;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Storage;


class ScenarioSimulation extends Component
{
    public Scenario $scenario; //scenario actual
    public $currentInstructionId = null; //instrucción actual
    public $currentTransitionId = null; //transición actual
    public $isPlaying = false; //estado de la simulación
    public $audioPlaying = false; //estado de reproducción de audio
    public $loopCounts = [];  
    public $errorState = null;
    public $simulationCompleted = false;

    
    
    // Método que se ejecuta al montar el componente
    public function mount(Scenario $scenario)
    {
        $this->scenario = $scenario;
        
    }
    
    protected function handleError($message) {
        $this->errorState = $message;
        $this->stopSimulation();
        $this->dispatch('simulationError', $message);
    }
    
    protected function validateTransition($transition)
    {
        if (!$transition || !$transition->from_instruction_id) {
            $this->handleError('Transición inválida');
            return false;
        }
        return true;
    }
    
    // Inicia la simulación del escenario
    public function startSimulation()
    {
        $this->isPlaying = true;
        $this->loopCounts = [];
        
        // Busca la primera transición (la que no es destino de ninguna otra)
       /* $firstTransition = Transition::whereHas('fromInstruction', function($query) {
            $query->where('scenario_id', $this->scenario->id);
        })
        ->whereNotIn('from_instruction_id', function($query) {
            $query->select('to_instruction_id')
            ->from('transitions')
            ->whereNotNull('to_instruction_id');
        })
        ->first();*/


        $firstTransition = Transition::whereHas('fromInstruction', function($query) {
            $query->where('scenario_id', $this->scenario->id);
        })
        ->where('is_initial', true)
        ->first();
        
        if (!$firstTransition) {
            $this->handleError('No se ha definido una transición inicial');
            return;
        }
        
        if (!$this->validateTransition($firstTransition)) {
            return;
        }
        
        if ($firstTransition) {
            $this->executeTransition($firstTransition);
        }
    }
    
    public function hasTransitions()
    {
        return Transition::whereHas('fromInstruction', function($query) {
            $query->where('scenario_id', $this->scenario->id);
        })->exists();
    }
    
    protected function executeTransition($transition)
    {
        // Registra la información de la transición
        \Log::info('Ejecutando transición:', [
            'id' => $transition->id,
            'from' => $transition->from_instruction_id,
            'to' => $transition->to_instruction_id,
            'trigger' => $transition->trigger,
            'time_seconds' => $transition->time_seconds ?? null
        ]);
        
        // Limpiar estado anterior
        if ($this->audioPlaying) {
            $this->dispatch('stopCurrentAudio');
            $this->audioPlaying = false;
        }
        $this->dispatch('clearTimers');
        $this->dispatch('deactivateAllButtons');
        
        // Establece la instrucción actual
        $this->currentTransitionId = $transition->id;
        $this->currentInstructionId = $transition->from_instruction_id;
        $instruction = Instruction::find($transition->from_instruction_id);
        
        // Maneja el audio si existe
        if ($instruction && $instruction->audio_file) {
            $this->audioPlaying = true;
            $audioUrl = Storage::url($instruction->audio_file);
            $this->dispatch('initAudioPlayback', $audioUrl);
        }
        
        // Procesar según el tipo de trigger
        switch ($transition->trigger) {
            case 'time':
                \Log::info('Iniciando timer:', [
                    'transitionId' => $transition->id,
                    'seconds' => $transition->time_seconds
                ]);
                
                // Inicia un timer para transiciones basadas en tiempo
                $this->dispatch('startTransitionTimer', data: [
                    'transitionId' => $transition->id,
                    'seconds' => $transition->time_seconds
                ]);
                break;
                
                case 'user_choice':
                    // Activa el botón correspondiente para interacción del usuario
                    if ($transition->desa_button_id) {
                        \Log::info('Activando botón:', ['button_id' => $transition->desa_button_id]);
                        $this->dispatch('activateButton', [
                            'buttonId' => (int)$transition->desa_button_id
                        ]);
                    }
                    break;
                    
                    case 'loop':
                        // Maneja las transiciones de tipo bucle
                        if (!isset($this->loopCounts[$transition->id])) {
                            $this->loopCounts[$transition->id] = 0;
                        }
                        
                        \Log::info('Procesando loop:', [
                            'current_count' => $this->loopCounts[$transition->id],
                            'max_count' => $transition->loop_count
                        ]);
                        
                        if ($this->loopCounts[$transition->id] < $transition->loop_count) {
                            // Si aún no hemos completado el bucle
                            $this->loopCounts[$transition->id]++;
                            
                            // Encontrar la primera transición que parte desde la instrucción destino del loop
                            $nextTransition = Transition::where('from_instruction_id', $transition->to_instruction_id)
                            ->first();
                            
                            if ($nextTransition) {
                                $this->executeTransition($nextTransition);
                            }
                        } else {
                            // El bucle ha terminado, buscar la siguiente transición desde la instrucción actual
                            \Log::info('Bucle completado, buscando siguiente transición');
                            // Si el bucle está completo, busca la siguiente transición
                            $nextTransition = Transition::where('from_instruction_id', $transition->from_instruction_id)
                            ->where('trigger', '!=', 'loop')
                            ->first();
                            
                            if ($nextTransition) {
                                \Log::info('Ejecutando transición después del bucle:', [
                                    'from' => $nextTransition->from_instruction_id,
                                    'to' => $nextTransition->to_instruction_id
                                ]);
                                $this->executeTransition($nextTransition);
                            }
                        }
                        break;
                    }
                    
                } 
                
                // Maneja cuando se presiona un botón
                #[On('buttonPressed')]
                public function handleButtonPress($buttonId)
                {
                    \Log::info('Button pressed recibido:', ['buttonId' => $buttonId]);
                    
                    // Verifica si la simulación está activa
                    if (!$this->isPlaying) {
                        \Log::info('Simulación no activa');
                        return;
                    }
                    
                    // Busca la transición correspondiente al botón
                    $currentTransition = Transition::where('from_instruction_id', $this->currentInstructionId)
                    ->where('trigger', 'user_choice')
                    ->where('desa_button_id', $buttonId)
                    ->first();
                    
                    \Log::info('Buscando transición:', [
                        'currentInstructionId' => $this->currentInstructionId,
                        'buttonId' => $buttonId,
                        'transitionFound' => $currentTransition ? 'yes' : 'no'
                    ]);
                    
                    if (!$currentTransition) {
                        \Log::info('No se encontró la transición');
                        return;
                    }
                    
                    // Limpiar estado actual
                    $this->dispatch('clearTimers');
                    $this->dispatch('deactivateAllButtons');
                    if ($this->audioPlaying) {
                        $this->dispatch('stopAudio');
                    }
                    
                    \Log::info('Ejecutando transición:', [
                        'from' => $currentTransition->from_instruction_id,
                        'to' => $currentTransition->to_instruction_id
                    ]);
                    
                    // Cambiar a la instrucción destino
                    $this->currentInstructionId = $currentTransition->to_instruction_id;
                    $toInstruction = Instruction::find($currentTransition->to_instruction_id);
                    
                    // Manejar el audio de la nueva instrucción
                    $this->audioPlaying = !empty($toInstruction->audio_file);
                    if ($toInstruction && $toInstruction->audio_file) {
                        $this->dispatch('playAudio', Storage::url($toInstruction->audio_file));
                    }
                    
                    // Buscar y ejecutar la siguiente transición
                    $nextTransition = Transition::where('from_instruction_id', $currentTransition->to_instruction_id)
                    ->first();
                    
                    if ($nextTransition) {
                        \Log::info('Ejecutando siguiente transición:', ['id' => $nextTransition->id]);
                        $this->executeTransition($nextTransition);
                    }
                }
                
                // Maneja cuando termina un timer
                #[On('transitionTimeout')]
                public function handleTransitionTimeout(int $transitionId)
                {
                    // Verificar si la simulación está activa
                    if (!$this->isPlaying) return;
                    // Buscar la transición actual
                    $currentTransition = Transition::find($transitionId);
                    if (!$currentTransition) return;
                    
                    // Establecer la nueva instrucción
                    $this->currentInstructionId = $currentTransition->to_instruction_id;
                    $instruction = Instruction::find($currentTransition->to_instruction_id);
                    
                    if ($instruction) {
                        // Reproducir audio si existe
                        $this->audioPlaying = !empty($instruction->audio_file);
                        if ($instruction->audio_file) {
                            $this->dispatch('playAudio', Storage::url($instruction->audio_file));
                        }
                        
                        // Buscar y ejecutar la siguiente transición
                        $nextTransition = Transition::where('from_instruction_id', $currentTransition->to_instruction_id)
                        ->first();
                        
                        if ($nextTransition) {
                            $this->executeTransition($nextTransition);
                        }
                    }
                }
                
                // Maneja cuando termina un audio
                #[On('audioEnded')]
                public function handleAudioEnd()
                {
                    $this->audioPlaying = false;
                }
                
                // Detiene la simulación                
                public function stopSimulation()
                {
                    //Recargar la página ya que el resto no
                    //  $this->redirect(request()->header('Referer'));
                    \Log::info('Deteniendo simulación...');
                    
                    // Detener audio y otros elementos
                    $this->dispatch('stopCurrentAudio');
                    $this->dispatch('deactivateAllButtons');
                    $this->dispatch('clearTimers');
                    
                    // Asegurarnos que todos los estados se limpian correctamente
                    $this->reset([
                        'isPlaying',
                        'currentInstructionId', 
                        'currentTransitionId',
                        'loopCounts',
                        'audioPlaying'
                    ]);
                    
                    // Actualizar la vista para reflejar el estado inicial
                    $this->dispatch('simulationStopped');
                    
                    \Log::info('Simulación detenida completamente');
                }
                
                // Renderiza la vista
                public function render()
                {
                    return view('livewire.scenario-simulation');
                }
            }