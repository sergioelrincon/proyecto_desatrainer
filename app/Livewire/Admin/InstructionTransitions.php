<?php

namespace App\Livewire\Admin;

use App\Models\Transition;
use App\Models\Instruction;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DesaButton;

class InstructionTransitions extends Component
{
    use WithPagination;
    
    public $scenario;
    public $transitions;
    public $showModal = false;
    public $editingTransition = null;
    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $availableDesaButtons = [];


    protected $queryString = [
        'search' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc']
    ];
    
    // Form fields
    public $fromInstructionId;
    public $toInstructionId;
    public $trigger = '';
    public $timeSeconds = null;
    public $desaButtonId = null;
    public $loopCount = null;
    
    protected $rules = [
        'fromInstructionId' => 'required|exists:instructions,id',
        'toInstructionId' => 'required|exists:instructions,id',
        'trigger' => 'required|in:time,user_choice,loop',
        'timeSeconds' => 'required_if:trigger,time|nullable|integer|min:1',
        'desaButtonId' => 'required_if:trigger,user_choice|nullable|exists:desa_buttons,id',
        'loopCount' => 'required_if:trigger,loop|nullable|integer|min:1',
    ];

    protected $messages = [
        'fromInstructionId.required' => 'La instrucción de origen es obligatoria.',
        'fromInstructionId.exists' => 'La instrucción de origen seleccionada no es válida.',
        'toInstructionId.required' => 'La instrucción de destino es obligatoria.',
        'toInstructionId.exists' => 'La instrucción de destino seleccionada no es válida.',
        'trigger.required' => 'El disparador es obligatorio.',
        'trigger.in' => 'El disparador debe ser uno de los valores permitidos: tiempo, elección del usuario o bucle.',
        'timeSeconds.required_if' => 'El tiempo en segundos es obligatorio cuando el disparador es "tiempo".',
        'timeSeconds.integer' => 'El tiempo en segundos debe ser un número entero.',
        'timeSeconds.min' => 'El tiempo en segundos debe ser al menos 1.',
        'desaButtonId.required_if' => 'El botón del DESA es obligatorio cuando el disparador es "elección del usuario".',
        'desaButtonId.exists' => 'El botón del DESA seleccionado no es válido.',
        'loopCount.required_if' => 'El número de bucles es obligatorio cuando el disparador es "bucle".',
        'loopCount.integer' => 'El número de bucles debe ser un número entero.',
        'loopCount.min' => 'El número de bucles debe ser al menos 1.',
    ];

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->loadTransitions();
    }

    public function updatedSearch()
    {
        $this->loadTransitions();
    }
    
    
    public function updatedTrigger()
    {
        $this->timeSeconds = null;
        $this->desaButtonId = null;
        $this->loopCount = null;
    }
    
    public function mount($scenario)
    {
        $this->scenario = $scenario;
        $this->loadTransitions();
        $this->loadDesaButtons();
    }

    private function loadDesaButtons()
    {
        if ($this->scenario->desa_trainer_id) {
            $this->availableDesaButtons = DesaButton::where('desa_trainer_id', $this->scenario->desa_trainer_id)
                ->get();
        }
    }
    
    /*public function loadTransitions()
    {
        $this->transitions = Transition::with(['fromInstruction', 'toInstruction'])
        ->whereHas('fromInstruction', function ($query) {
            $query->where('scenario_id', $this->scenario->id);
        })
        ->get();
    }*/

    public function loadTransitions()
    {
        $this->transitions = Transition::query()
            ->with(['fromInstruction', 'toInstruction'])
            ->whereHas('fromInstruction', function($q) {
                $q->where('scenario_id', $this->scenario->id);
            })
            ->when($this->sortField === 'id', function($q) {
                $q->orderBy('transitions.id', $this->sortDirection);
            })
            ->when($this->search, function($query) {
                $query->whereHas('fromInstruction', function($q) {
                    $q->where('title', 'like', '%' . $this->search . '%');
                })->orWhereHas('toInstruction', function($q) {
                    $q->where('title', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->sortField === 'fromInstruction.title', function($q) {
                $q->orderBy(Instruction::select('title')
                    ->whereColumn('instructions.id', 'transitions.from_instruction_id')
                    ->limit(1),
                    $this->sortDirection
                );
            })
            ->when($this->sortField === 'toInstruction.title', function($q) {
                $q->orderBy(Instruction::select('title')
                    ->whereColumn('instructions.id', 'transitions.to_instruction_id')
                    ->limit(1),
                    $this->sortDirection
                );
            })
            ->when($this->sortField !== 'fromInstruction.title' && $this->sortField !== 'toInstruction.title', function($q) {
                $q->orderBy($this->sortField, $this->sortDirection);
            })
            //add sort by id
            
            ->get();
    }
    
    public function createTransition()
    {
        $this->resetForm();
        $this->showModal = true;
    }
    
    public function editTransition(Transition $transition)
    {
        $this->editingTransition = $transition;
        $this->fromInstructionId = $transition->from_instruction_id;
        $this->toInstructionId = $transition->to_instruction_id;
        $this->trigger = $transition->trigger;
        $this->timeSeconds = $transition->time_seconds;
        $this->desaButtonId = $transition->desa_button_id;
        $this->loopCount = $transition->loop_count;
        $this->showModal = true;
    }
    
    public function save()
    {
        $this->validate();
        
        $data = [
            'from_instruction_id' => $this->fromInstructionId,
            'to_instruction_id' => $this->toInstructionId,
            'trigger' => $this->trigger,
        ];
        
        switch ($this->trigger) {
            case 'time':
                $data['time_seconds'] = $this->timeSeconds;
                break;
                case 'user_choice':
                    $data['desa_button_id'] = $this->desaButtonId;
                    break;
                    case 'loop':
                        $data['loop_count'] = $this->loopCount;
                        break;
                    }
                    
                    if ($this->editingTransition) {
                        $this->editingTransition->update($data);
                        $this->dispatch('swal:success', [
                            'title' => '¡Éxito!',
                            'text' => 'La transición se ha actualizado correctamente',
                        ]);
                    } else {
                        Transition::create($data);
                        $this->dispatch('swal:success', [
                            'title' => '¡Éxito!',
                            'text' => 'La transición se ha creado correctamente',
                        ]);
                    }
                    
                    $this->showModal = false;
                    $this->loadTransitions();
                    $this->resetForm();
                }
                
                public function deleteTransition(Transition $transition)
                {
                    $this->dispatch('transition:confirm', [
                        'title' => '¿Estás seguro?',
                        'text' => '¡No podrás revertir esto!',
                        'id' => $transition->id
                    ]);
                }
                
                public function confirmedDelete($id)
                {
                    $transition = Transition::find($id);
                    $transition->delete();
                    $this->loadTransitions();
                    
                    $this->dispatch('swal:success', [
                        'title' => '¡Eliminado!',
                        'text' => 'La transición ha sido eliminada.'
                    ]);
                }
                
                private function resetForm()
                {
                    $this->editingTransition = null;
                    $this->fromInstructionId = '';
                    $this->toInstructionId = '';
                    $this->trigger = '';
                    $this->timeSeconds = null;
                    $this->desaButtonId = null;
                    $this->loopCount = null;
                    $this->resetValidation(); // Añade esta línea para limpiar los errores de validación
                }
                
                public function render()
                {
                    return view('livewire.admin.instruction-transitions', [
                        'availableInstructions' => $this->scenario->instructions,
                        'modalId' => 'transitionModal',
                        'availableDesaButtons' => $this->availableDesaButtons
                    ]);
                }
            }