<?php

namespace App\Models;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    //colocamos o que é necessário no BD
    protected $fillable = [
        'nome', 'marca', 'estoque'
    ];

    public function movimentos(){
        return $this->hasMany(Movimento::class);
    } //relacionamento um para muitos
}
