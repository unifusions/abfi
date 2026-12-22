<?php 

namespace App\Domains\Tournament\Roster\Events;

 use App\Domains\Tournament\Roster\Models\Roster;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RosterApproved  
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Roster $roster
    ) {
      
    }
}