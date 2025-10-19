<?php

namespace App\Livewire\Wedding;

use App\Models\Wedding;
use Livewire\Component;

class WeddingShow extends Component
{
    public Wedding $wedding;

    public function mount(string $slug): void
    {
        $this->wedding = Wedding::query()
            ->with([
                'partners.parents',
                'events.venue',
                'stories' => fn ($query) => $query
                    ->orderBy('happened_at')
                    ->orderBy('display_order'),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        // Ensure relationships are sorted as expected.
        $this->wedding->setRelation(
            'partners',
            $this->wedding->partners->sortBy('display_order')->values(),
        );

        $this->wedding->setRelation(
            'events',
            $this->wedding->events->sortBy('display_order')->values(),
        );

        $this->wedding->setRelation(
            'stories',
            $this->wedding->stories->values(),
        );
    }

    public function render()
    {
        $events = $this->wedding->events;
        $primaryEvent = $events->firstWhere('is_primary') ?? $events->first();

        return view('livewire.wedding.wedding-show', [
            'primaryEvent' => $primaryEvent,
        ])->layout('layouts.guest', [
            'title' => $this->wedding->title,
            'metaDescription' => $this->wedding->tagline,
        ]);
    }
}
