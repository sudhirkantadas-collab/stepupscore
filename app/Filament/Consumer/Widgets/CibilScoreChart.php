<?php

namespace App\Filament\Consumer\Widgets;

use Filament\Widgets\ChartWidget;

class CibilScoreChart extends ChartWidget
{
    protected ?string $heading = 'CIBIL Score Trend';
    protected string $color = 'success'; 
    protected ?string $pollingInterval = '10s';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Your CIBIL Score',
                    'data' => [350, 270, 390, 470,510, 740], // example trend values
                    'borderColor' => '#4CAF50', // green
                    'backgroundColor' => 'rgba(76, 175, 80, 0.2)',
                    'tension' => 0.3, // smooth line
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        ];
    }

    protected function getType(): string
    {
        return 'line'; // better for trend
    }
}