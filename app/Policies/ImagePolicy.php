<?php

// app/Policies/ImagePolicy.php
namespace App\Policies;

use App\Models\User;
use App\Models\Image;

class ImagePolicy
{
    public function delete(User $user, Image $image)
    {
        return $user->id === $image->user_id;
    }
}
