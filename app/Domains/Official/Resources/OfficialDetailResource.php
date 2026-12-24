<?php


namespace App\Domains\Official\Resources;

use App\Domains\Media\Enums\MediaCollectionEnum;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class OfficialDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'official_code' => $this->official_code,
            'father_name' => $this->father_name,
            'name' => implode(' ', [$this->first_name, $this->middle_name, $this->last_name]),
            // 'media' => $this->hasMedia(MediaCollectionEnum::PROFILE)
            'profile_photo' => $this->getMediaUrl(MediaCollectionEnum::PROFILE),
            'type' => ucfirst($this->type) ,
            'dob' => $this->dob->format('d / M / Y'),
            'age' => Carbon::parse($this->dob)->age,
            'association' => $this->organization?->name,
            'state' => $this->organization?->state?->name,
               'gender'=> ucfirst($this->gender),
               'city' => $this->city,
               'pincode'=>$this->pincode,
               'marital_status' => $this->marital_status,
               'address' => $this->address,
               'blood_group' => $this->blood_group,
               'aadhar_no' => $this->aadhar_no,
               'passport' => $this->passport_no,

               'phone' => $this->phone,
               'email'=> $this->email, 
               'emergency_contact_phone' => $this->emergency_contact_phone,
               
        ];
    }
}