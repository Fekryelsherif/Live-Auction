<?php

namespace App\Contracts\Services;

interface LeaderboardServiceInterface
{
 public function topWinners();
 public function topBidders();
 public function topSpenders();
}
