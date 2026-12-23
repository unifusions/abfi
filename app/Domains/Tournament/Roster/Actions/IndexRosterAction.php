<?php

namespace App\Domains\Tournament\Roster\Actions;

use App\Domains\Tournament\Roster\Enums\RosterStatusEnum;
use App\Domains\Tournament\Roster\Models\Roster;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class IndexRosterAction
{

    protected function getYearOverStats(Builder $query)
    {
       
        $currentYearQuery = clone $query;
        $lastYearQuery = clone $query;
        // if ($filter) {
        //   $filter($currentYearQuery);
        //     $filter($lastYearQuery);

          
        // }
 
      
        
        $currentYearCount = $currentYearQuery->whereYear('submitted_at', Carbon::now()->year)->count();
        $lastYearCount = $lastYearQuery->whereYear('submitted_at', Carbon::now()->subYear()->year)->count();
        
        // $currentYearCount = (clone $query)
        // ->whereYear('submitted_at', now()->year)
        // ->count();

        
        if ($lastYearCount > 0) {
            $percentageChange = (($currentYearCount - $lastYearCount) / $lastYearCount) * 100;
        } else {
            
            $percentageChange = $currentYearCount > 0 ? 100 : 0;
        }

        // 5. Structure and return the payload
        return [
            // 'current_year_count' => $currentYearCount,
            // 'last_year_count'    => $lastYearCount,
            // 'percentage_change'  => round($percentageChange, 2),
            'count' => $query->count(),
            'changeValue' => number_format($percentageChange, 1) . '%',
            'changeType'=> $percentageChange >= 0 ? 'Increase' : 'Decrease',
        ];
    }
    public function handle() {

         return [
            'totalRosters' => $this->getYearOverStats(Roster::query()),
            'draftRosters' => $this->getYearOverStats(Roster::query()->where('status', '=' , RosterStatusEnum::DRAFT->value)),
            'submittedRosters' => $this->getYearOverStats(Roster::query()->where('status', '!=' , RosterStatusEnum::DRAFT->value)), 
            'approvedRosters' => $this->getYearOverStats(Roster::query()->where('status', '=' , RosterStatusEnum::APPROVED->value)) 
        ];
    }
}
