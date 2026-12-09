<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NotePolicy
{
    public function update(User $user, Note $note): Response
    {
        return $this->checkOwnership($user, $note);
    }

    public function delete(User $user, Note $note): Response
    {
        return $this->checkOwnership($user, $note);
    }

    private function checkOwnership(User $user, Note $note): Response
    {
        return $user->id === $note->user_id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
