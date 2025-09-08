<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function index()
    {
        // Data tentang band The Smiths
        $bandInfo = [
            'name'         => 'The Smiths',
            'origin'       => 'Manchester, England',
            'years_active' => '1982–1987',
            'members'      => [
                'Morrissey (vocals)',
                'Johnny Marr (guitar)',
                'Andy Rourke (bass)',
                'Mike Joyce (drums)',
            ],
            'albums'       => [
                'The Smiths (1984)',
                'Meat Is Murder (1985)',
                'The Queen Is Dead (1986)',
                'Strangeways, Here We Come (1987)',
            ],
            'achievements' => [
                'Widely regarded as one of the most influential bands of the 1980s',
                'Critically acclaimed album "The Queen Is Dead"',
                'Shaped the sound of British indie music',
            ],
        ];

        return view('home', compact('bandInfo'));
    }
}
