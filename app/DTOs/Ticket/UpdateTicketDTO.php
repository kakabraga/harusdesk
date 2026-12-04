<?php

namespace App\DTOs\Ticket;

class UpdateTicketDTO
{
    public function __construct(
        public readonly ?int $sectorId = null,
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?string $priority = null,
        public readonly ?string $status = null,
        public readonly ?int $attendantId = null,
        public readonly bool $hasAttendantId = false,
    ) {}

    public function toArray(): array
    {
        $data = array_filter([
            'sector_id' => $this->sectorId,
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority,
            'status' => $this->status,
        ], fn ($value) => ! is_null($value));

        if ($this->hasAttendantId) {
            $data['attendant_id'] = $this->attendantId;
        }

        return $data;
    }
}
