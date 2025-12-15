<?php

namespace App\Enums;

use Illuminate\Support\Str;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
    case FAILED = 'failed';
    case ON_HOLD = 'on_hold';

    /**
     * Get the label for the status.
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::PROCESSING => 'Processing',
            self::SHIPPED => 'Shipped',
            self::DELIVERED => 'Delivered',
            self::COMPLETED => 'Completed',
            self::CANCELLED => 'Cancelled',
            self::REFUNDED => 'Refunded',
            self::FAILED => 'Failed',
            self::ON_HOLD => 'On Hold',
        };
    }

    /**
     * Get the badge class for the status.
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded',
            self::PROCESSING => 'bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded',
            self::SHIPPED => 'bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded',
            self::DELIVERED => 'bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded',
            self::COMPLETED => 'bg-green-600 text-white text-xs font-medium px-2.5 py-0.5 rounded',
            self::CANCELLED => 'bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded',
            self::REFUNDED => 'bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded',
            self::FAILED => 'bg-red-600 text-white text-xs font-medium px-2.5 py-0.5 rounded',
            self::ON_HOLD => 'bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded',
        };
    }

    /**
     * Get the icon for the status.
     */
    public function icon(): string
    {
        return match($this) {
            self::PENDING => 'heroicon-o-clock',
            self::PROCESSING => 'heroicon-o-arrow-path',
            self::SHIPPED => 'heroicon-o-truck',
            self::DELIVERED => 'heroicon-o-check-circle',
            self::COMPLETED => 'heroicon-o-check-badge',
            self::CANCELLED => 'heroicon-o-x-circle',
            self::REFUNDED => 'heroicon-o-arrow-path',
            self::FAILED => 'heroicon-o-exclamation-triangle',
            self::ON_HOLD => 'heroicon-o-pause-circle',
        };
    }

    /**
     * Get all statuses as an array.
     */
    public static function toArray(): array
    {
        return array_map(fn($status) => [
            'value' => $status->value,
            'label' => $status->label(),
            'badge_class' => $status->badgeClass(),
            'icon' => $status->icon(),
        ], self::cases());
    }

    /**
     * Get the next possible statuses.
     */
    public function nextStatuses(): array
    {
        return match($this) {
            self::PENDING => [
                self::PROCESSING,
                self::CANCELLED,
                self::ON_HOLD,
            ],
            self::PROCESSING => [
                self::SHIPPED,
                self::CANCELLED,
                self::ON_HOLD,
            ],
            self::SHIPPED => [
                self::DELIVERED,
                self::FAILED,
            ],
            self::DELIVERED => [
                self::COMPLETED,
                self::FAILED,
            ],
            self::ON_HOLD => [
                self::PROCESSING,
                self::CANCELLED,
            ],
            default => [],
        };
    }

    /**
     * Check if the status can be updated to the given status.
     */
    public function canTransitionTo(OrderStatus $status): bool
    {
        if ($this === $status) {
            return true; // No change
        }

        return in_array($status, $this->nextStatuses());
    }

    /**
     * Get the status from a string.
     */
    public static function fromString(string $status): ?self
    {
        $status = strtoupper($status);
        return constant("self::$status");
    }
}
