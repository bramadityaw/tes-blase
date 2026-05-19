<?php

namespace App\View\Components;

use App\View\Components\StatusInfo\StatusLevel;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;
use ValueError;

class StatusInfo extends Component
{
    public StatusLevel $level;
    /**
     * Create a new component instance.
     */
    public function __construct(
        $level,
    ) {
        try {
            $this->level = StatusLevel::from($level);
        } catch (ValueError $e) {
            throw new InvalidArgumentException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function computeStyle(): string
    {
        $bg = match ($this->level) {
            StatusLevel::Error =>
            'bg-red-500',
            StatusLevel::Info =>
            'bg-blue-500',
            StatusLevel::Okay =>
            'bg-green-500',
            StatusLevel::Warn =>
            'bg-yellow-500',
        };
        return implode(" ", [$bg, 'text-white']);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.status-info', [
            'style' => $this->computeStyle(),
        ]);
    }
}

namespace App\View\Components\StatusInfo;

enum StatusLevel: string
{
    case Okay = 'okay';
    case Info = 'info';
    case Error = 'error';
    case Warn = 'warn';
}
