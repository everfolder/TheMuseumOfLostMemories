<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class artifactCategory extends Model
{
    public function artifacts() {
        return $this->balongsTo(Artifact::class);
    }
    public function category() {
        return $this->balongsTo(Categories::class);
    }
}
