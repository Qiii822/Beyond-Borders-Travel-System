<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

class AdminController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // must be logged in
        $this->Authentication->addUnauthenticatedActions([]);
    }

    public function dashboard()
    {
        $user = $this->request->getAttribute('identity');

        if (!$user) {
            throw new ForbiddenException('You are not authorised.');
        }

        if ($user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }
    }

        public function content()
    {
        $user = $this->request->getAttribute('identity');

        if (!$user) {
            throw new ForbiddenException('You are not authorised.');
        }

        if ($user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }
    }
}
