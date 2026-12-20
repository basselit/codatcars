<?php

namespace Codatsoft\CodatCars\Models\DBMapped;

use Codatsoft\Codatbase\Base\PBase;

class CUserCar implements PBase
{
    /** The widest value max_seats takes; the app's column and both requests keep to it. */
    public const int MAX_SEATS_LIMIT = 99;

    public int $id;
    public int $userId;
    public ?int $carId = null;
    public ?int $carColorId = null;
    public string $plateNo;

    /**
     * The most riders the car takes, the driver's own seat not counted. Null = not stated, or
     * the app keeps no seats (codatcars.max_seats off).
     */
    public ?int $maxSeats = null;

    /**
     * Resolved through the car / color translations for the current request locale, so
     * they are read-only output — the writable side of this DTO is carId / carColorId.
     */
    public ?string $carMake = null;
    public ?string $carModel = null;
    public ?string $carColor = null;

    /**
     * Whether this is the user's active car, as the app says through Services\PActiveCar
     * (set by CarActions, not read from user_cars). Null when the app binds nothing.
     */
    public ?bool $isActive = null;

}
