<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class artifactImage extends Model
{
    public function artifacts() {
        return $this->balongsTo(Artifact::class);
    }
    public function Image() {
        return $this->balongsTo(Image::class);
    }
}
