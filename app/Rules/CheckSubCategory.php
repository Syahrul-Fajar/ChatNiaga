<?php

namespace App\Rules;

use App\Models\Subcategory;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use function PHPUnit\Framework\isEmpty;

class CheckSubCategory implements ValidationRule
{
    protected $name;
    protected $category_id;

    public function __construct($name,$category_id){
        $this->name = $name;
        $this->category_id = $category_id;
    }
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $name =  $this->name;
        $subCategory = Subcategory::with('details')->where('category_id',$this->category_id)
            ->whereHas('details',function($query)use($name){
                $query->where('name',$name);
            })->get();

        if (count($subCategory) != 0) {
            $fail('Your subcategory is already exist');
        }
    }
}
