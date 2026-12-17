<?php

namespace App\Http\Resources\Portfolio;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'slug'         => $this->slug,
            'description'  => $this->description,
            'tech'         => $this->tech,
            'link'         => $this->link,
            'created_at'   => $this->created_at,
            'updated_at'   => $this->updated_at,
            'deleted_at'   => $this->deleted_at,
            'status'       => $this->status,
            'project_date' => $this->project_date,
            'thumbnail'    => $this->thumbnail,
            'category_id'  => $this->category_id,
            'tech_id'      => $this->tech_id,

            'category' => $this->whenLoaded('category', function () {
                return [
                    'id'         => $this->category->id,
                    'name'       => $this->category->name,
                    'slug'       => $this->category->slug,
                    'created_at' => $this->category->created_at,
                    'updated_at' => $this->category->updated_at,
                ];
            }),

            'technology' => $this->whenLoaded('technology', function () {
                return [
                    'id'         => $this->technology->id,
                    'name'       => $this->technology->name,
                    'color'      => $this->technology->color,
                    'created_at' => $this->technology->created_at,
                    'updated_at' => $this->technology->updated_at,
                ];
            }),
        ];
    }
}