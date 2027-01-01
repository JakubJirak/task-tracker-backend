<?php

declare(strict_types=1);

arch()->preset()->php();
arch()->preset()->security();

// Strict preset bez zákazu protected metod, které Eloquent a FormRequest potřebují.
arch('strict')
    ->expect('App')
    ->toUseStrictTypes()
    ->toUseStrictEquality()
    ->classes()->not->toBeAbstract()
    ->classes()->toBeFinal();

arch('no sleeping')
    ->expect(['sleep', 'usleep'])
    ->not->toBeUsed();

arch('controllers')
    ->expect('App\Http\Controllers')
    ->not->toBeUsed();

//
