<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true);
    }

    public function view(User $user, Post $post): bool
    {
        return $user->role === User::ROLE_ADMIN
            || ($user->role === User::ROLE_EDITOR && $this->isEditorialPost($post));
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_ADMIN, User::ROLE_EDITOR], true);
    }

    public function update(User $user, Post $post): bool
    {
        return $this->view($user, $post);
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->view($user, $post);
    }

    private function isEditorialPost(Post $post): bool
    {
        return in_array($post->type, [Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT], true);
    }
}
