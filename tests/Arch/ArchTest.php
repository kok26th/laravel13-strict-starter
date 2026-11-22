<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

arch()->preset()->php();
arch()->preset()->security();
arch()->preset()->laravel();

arch('strict types are declared in all application files')
    ->expect('App')
    ->toUseStrictTypes();

arch('no debugging helpers remain in application code')
    ->expect(['dd', 'dump', 'ray', 'var_dump', 'print_r', 'die', 'exit'])
    ->not->toBeUsed();

arch('env() is not called outside config files')
    ->expect('env')
    ->not->toBeUsedIn('App');

arch('actions are final readonly classes')
    ->expect('App\Actions')
    ->toBeClasses()
    ->toBeFinal()
    ->toBeReadonly();

arch('application actions expose a handle method')
    ->expect('App\Actions')
    ->toHaveMethod('handle')
    ->ignoring('App\Actions\Fortify');

arch('DTOs are final readonly classes')
    ->expect('App\Data')
    ->toBeClasses()
    ->toBeFinal()
    ->toBeReadonly();

arch('enums live in App\\Enums and are PHP enums')
    ->expect('App\Enums')
    ->toBeEnums();

arch('controllers are final')
    ->expect('App\Http\Controllers')
    ->toBeFinal()
    ->ignoring('App\Http\Controllers\Controller');

arch('controllers have Controller suffix')
    ->expect('App\Http\Controllers')
    ->toHaveSuffix('Controller');

arch('controllers do not query DB facade directly')
    ->expect('App\Http\Controllers')
    ->not->toUse(DB::class);

arch('form requests extend FormRequest and are final')
    ->expect('App\Http\Requests')
    ->toBeFinal()
    ->toExtend(FormRequest::class)
    ->toHaveSuffix('Request');

arch('models extend Eloquent Model')
    ->expect('App\Models')
    ->toExtend(Model::class);

arch('policies are final readonly classes with Policy suffix')
    ->expect('App\Policies')
    ->toBeClasses()
    ->toBeFinal()
    ->toBeReadonly()
    ->toHaveSuffix('Policy');
