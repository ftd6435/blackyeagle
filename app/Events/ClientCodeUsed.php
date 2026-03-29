<?php

namespace App\Events;

use App\Models\ClientCodeModel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ClientCodeUsed implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $code;
    public string $clientName;
    public string $usedBy;
    public int $codeId;
    public string $usedAt;

    /**
     * Create a new event instance.
     */
    public function __construct(ClientCodeModel $clientCode, string $clientName, string $usedBy)
    {
        $this->code = $clientCode->code;
        $this->codeId = $clientCode->id;
        $this->clientName = $clientName;
        $this->usedBy = $usedBy;
        $this->usedAt = now()->format('H:i:s');
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('client-codes'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'code.used';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'code_id' => $this->codeId,
            'code' => $this->code,
            'client_name' => $this->clientName,
            'used_by' => $this->usedBy,
            'used_at' => $this->usedAt,
        ];
    }
}
