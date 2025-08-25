<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CardPerson extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $person,
        public array $languages
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card-person');
    }

    public function shouldRender(): bool
    {
        // only render the component if the person speaks more than one language

        return count($this->languages) > 1;
    }

    public function colorName(): bool
    {
        // if the person is john, change the text color
        return $this->person === 'John';
    }
}
