<?php

use Illuminate\Support\Facades\Broadcast;

// Authorize users to listen on their own private notification channel.
// Ensures that a user can only receive notifications intended for their specific ID.
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
