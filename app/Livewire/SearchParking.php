<?php

namespace App\Livewire;

use App\Services\SearchService;
use Livewire\Attributes\Url;
use Livewire\Component;

class SearchParking extends Component
{
    #[Url]
    public string $q = 'Gulshan 1, Dhaka';

    #[Url]
    public float $lat = 23.7925;

    #[Url]
    public float $lng = 90.4078;

    #[Url]
    public int $radius = 1000; // in meters (500, 1000, 2500, etc.)

    #[Url]
    public string $date = '';

    #[Url]
    public string $start_time = '';

    #[Url]
    public string $end_time = '';

    #[Url]
    public string $vehicle_type = 'all';

    #[Url]
    public ?float $min_price = null;

    #[Url]
    public ?float $max_price = null;

    #[Url]
    public string $area = '';

    public ?int $selectedSpaceId = null;
    public bool $showFiltersModal = false;

    protected $listeners = [
        'space-selected' => 'onSpaceSelected',
    ];

    public function mount(): void
    {
        if (empty($this->date)) {
            $this->date = date('Y-m-d');
        }
        if (empty($this->start_time)) {
            $this->start_time = '10:00';
        }
        if (empty($this->end_time)) {
            $this->end_time = '18:00';
        }
    }

    public function setRadius(int $val): void
    {
        $this->radius = $val;
    }

    public function onSpaceSelected(int $spaceId): void
    {
        $this->selectedSpaceId = $spaceId;
    }

    public function render(SearchService $searchService)
    {
        $spaces = $searchService->search([
            'lat' => $this->lat,
            'lng' => $this->lng,
            'radius' => $this->radius,
            'date' => $this->date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'vehicle_type' => $this->vehicle_type,
            'min_price' => $this->min_price,
            'max_price' => $this->max_price,
            'area' => $this->area,
        ]);

        return view('livewire.search-parking', [
            'spaces' => $spaces,
        ])->layout('components.layouts.app', [
            'title' => 'Search Parking – ' . $this->q . ' | Nikote'
        ]);
    }
}
