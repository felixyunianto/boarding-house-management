<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Snackbar extends Component
{
    public string $variant;
    public string $message;

    /**
     * Create a new component instance.
     */
    public function __construct(
        string $variant = 'success',
        string $message = ''
    )
    {
        $this->variant = $variant;
        $this->message = $message;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.snackbar');
    }
}
