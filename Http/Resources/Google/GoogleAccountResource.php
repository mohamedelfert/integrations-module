<?php

namespace Modules\Integrations\Http\Resources\Google;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserMinimalResource;

class GoogleAccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'google_id' => $this->google_id,
            'name' => $this->name,
            'token' => $this->token,
            // 'creator' => $this->creator ? new UserMinimalResource($this->creator) : null,
            // 'editor' => $this->editor ? new UserMinimalResource($this->editor) : null,
            // 'destroyer' => $this->destroyer ? new UserMinimalResource($this->destroyer) : null,
            'created_at' => $this->created_at ? (auth()->user() ? $this->created_at->timezone(auth()->user()->timezone)->toDateTimeString() : $this->created_at->toDateTimeString()) : null,
            // 'updated_at' => $this->updated_at ? (auth()->user() ? $this->updated_at->timezone(auth()->user()->timezone)->toDateTimeString() : $this->updated_at->toDateTimeString()) : null,
            'created_since' => $this->created_at ? (auth()->user() ? $this->created_at->timezone(auth()->user()->timezone)->diffForHumans() : $this->created_at->toDateTimeString()) : null,
            // 'updated_since' => $this->updated_at ? (auth()->user() ? $this->updated_at->timezone(auth()->user()->timezone)->diffForHumans() : $this->updated_at->toDateTimeString()) : null
        ];
    }
}
