<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;

class ManageMenu extends Model
{
    use HasFactory;

    protected $fillable = ['menu_section', 'menu_items'];

    protected $casts = ['menu_items' => 'array'];

    public function removeValueFromMenuItems($value)
    {
        $menuItems = $this->menu_items;
        $this->removeValue($menuItems, $value);
        $this->menu_items = $menuItems;
        $this->save();
    }

    private function removeValue(&$array, $value)
    {
        foreach ($array as $key => &$subArray) {
            if (is_array($subArray)) {
                $this->removeValue($subArray, $value);
            } else {
                if ($subArray === $value) {
                    unset($array[$key]);
                }
            }
        }
    }

    protected static function boot()
    {
        parent::boot();
        static::saved(function () {
            Artisan::call('optimize:clear');
        });
    }

}
