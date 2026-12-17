<?php

namespace App\Models;

use Database\Factories\GoodsFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Table('goods')]
#[Fillable(['name', 'color', 'weight'])]
class Goods extends Model
{
    /** @use HasFactory<GoodsFactory> */
    use HasFactory;
}
