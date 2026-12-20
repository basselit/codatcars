<?php

namespace Codatsoft\CodatCars\Services;

/**
 * Which of a user's cars is the active one. Cars keeps no such state: the app does (Rafik and
 * Mawfie on user_settings.active_car_id), and an app that wants its users' cars flagged binds
 * this to a class of its own. With nothing bound, CUserCar::$isActive stays null and
 * user/activate-car is not registered.
 */
interface PActiveCar
{
    /** The id of the user's active car (user_cars.id), or null when they have none. */
    public function activeUserCarId(int $userId): ?int;

    /**
     * Makes one of the user's cars the active one (since 1.5.0, for POST user/activate-car).
     * Cars has already checked that the car is the user's.
     */
    public function activateUserCar(int $userId, int $userCarId): void;

}
