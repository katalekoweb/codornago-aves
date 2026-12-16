<?php

namespace App\Notifications;

use App\Models\FeedStock;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class LowFeedStockNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly FeedStock $stock,
        public readonly bool $isOutOfStock = false,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $feedName = $this->stock->feed?->name ?? "Ração #{$this->stock->feed_id}";
        $farmName = $this->stock->farm?->name ?? "Exploração #{$this->stock->farm_id}";

        $title = $this->isOutOfStock
            ? "Stock esgotado: {$feedName}"
            : "Stock de ração abaixo do mínimo: {$feedName}";

        $body = sprintf(
            'Na exploração %s, o stock atual de %s é de %s kg (mínimo: %s kg).',
            $farmName,
            $feedName,
            number_format((float) $this->stock->quantity_kg, 2, ',', '.'),
            number_format((float) $this->stock->minimum_quantity_kg, 2, ',', '.'),
        );

        return FilamentNotification::make()
            ->title($title)
            ->body($body)
            ->icon($this->isOutOfStock ? 'heroicon-o-exclamation-triangle' : 'heroicon-o-bell-alert')
            ->color($this->isOutOfStock ? 'danger' : 'warning')
            ->getDatabaseMessage();
    }
}
