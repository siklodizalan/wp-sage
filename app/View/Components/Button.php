<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public string $type;

    public string $type_class;

    public array $types = [
        'primary' => 'bg-primary text-white text-sm inline-flex py-3 px-7 rounded-full',
        'outline' => 'border border-primary text-[#444] text-sm py-3 px-7 rounded-full',
    ];

    /**
     * Create a new component instance.
     */
    public function __construct($type = 'primary')
    {
        $this->type = $type;
        $this->type_class = $this->types[$type];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.button');
    }
}
