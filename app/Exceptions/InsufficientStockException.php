<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\MessageBag;

class InsufficientStockException extends Exception
{
    public function redirectBackWithErrors(): \Illuminate\Http\RedirectResponse
    {
        $errors = new MessageBag([
            'stock' => $this->getMessage(),
        ]);

        return Redirect::back()->withErrors($errors)->withInput();
    }
}
