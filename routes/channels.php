<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('admin-dashboard', function () {
  return true; // You can add auth logic here to restrict to admin
});
