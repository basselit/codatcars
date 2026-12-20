<?php

namespace Codatsoft\CodatCars\Services;

/**
 * Which of a user's cars is the active one. Cars keeps no such state: the app does (Rafik and
 * Mawfie on user_settings.active_car_id), and an app that wants its users' cars flagged binds
 * this to a class of its own. With nothing bound, CUserCar::$isActive stays null.
 */
interface PActiveCar
{
    /** The id of the user's active car (user_cars.id), or null when they have none. */
    public function activeUserCarId(int $userId): ?int;

}
