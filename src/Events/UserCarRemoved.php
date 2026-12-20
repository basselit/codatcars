<?php

namespace Codatsoft\CodatCars\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Raised by the Cars module after a user_cars row is deleted. The row is gone by then, and a
 * foreign key that pointed at it (an app's "active car") already reads NULL; an app that wants
 * another of the user's cars to take its place reacts here.
 */
class UserCarRemoved
{
    use Dispatchable;

    public function __construct(public int $userId, public int $userCarId)
    {

    }

}
