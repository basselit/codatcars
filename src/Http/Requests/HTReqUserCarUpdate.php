<?php

namespace Codatsoft\CodatCars\Http\Requests;

use Codatsoft\CodatCars\Models\DBMapped\CUserCar;
use Illuminate\Foundation\Http\FormRequest;

/**
 * POST user/update-car: sets what can change on a car the user already has. Today that is its
 * seats alone.
 *   userCarId   the car's own id, the `id` get-cars lists (remove-car calls the same id `carId`,
 *               which add-car uses for the catalogue car; this one is named for what it is)
 *   maxSeats    the most riders the car takes, the driver's own seat not counted
 */
class HTReqUserCarUpdate extends FormRequest
{
    public int $userCarId;
    public int $maxSeats;

    public function rules(): array
    {
        return [
            'userCarId' => ['required', 'integer', 'min:1'],
            'maxSeats' => ['required', 'integer', 'min:1', 'max:' . CUserCar::MAX_SEATS_LIMIT],
        ];
    }

    protected function passedValidation(): void
    {
        $v = $this->validated();
        $this->userCarId = (int) $v['userCarId'];
        $this->maxSeats = (int) $v['maxSeats'];

    }

}
